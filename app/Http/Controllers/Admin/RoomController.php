<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $items = Room::with('building')->withCount('facilities')
            ->when($request->building_id, fn ($q, $id) => $q->where('building_id', $id))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('nama_ruangan', 'like', "%$s%")->orWhere('kode_ruangan', 'like', "%$s%")))
            ->orderBy('building_id')->orderBy('kode_ruangan')->paginate(10)->withQueryString();

        return view('admin.rooms.index', ['items' => $items, 'buildings' => Building::orderBy('nama_gedung')->get()]);
    }

    public function create()
    {
        return view('admin.rooms.form', ['item' => null, 'buildings' => Building::orderBy('nama_gedung')->get()]);
    }

    public function store(Request $request)
    {
        Room::create($this->rules($request));

        return redirect()->route('admin.rooms.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.form', ['item' => $room, 'buildings' => Building::orderBy('nama_gedung')->get()]);
    }

    public function update(Request $request, Room $room)
    {
        $room->update($this->rules($request, $room));

        return redirect()->route('admin.rooms.index')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->facilities()->exists()) {
            return back()->with('error', 'Ruangan tidak bisa dihapus karena masih memiliki fasilitas.');
        }
        $room->delete();

        return back()->with('success', 'Ruangan berhasil dihapus.');
    }

    private function rules(Request $request, ?Room $room = null): array
    {
        return $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'nama_ruangan' => ['required', 'string', 'max:255'],
            'kode_ruangan' => ['required', 'string', 'max:30', Rule::unique('rooms', 'kode_ruangan')->ignore($room)],
            'lantai' => ['required', 'integer', 'min:1', 'max:50'],
            'keterangan' => ['nullable', 'string'],
        ]);
    }
}
