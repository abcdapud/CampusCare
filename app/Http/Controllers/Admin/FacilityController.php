<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Facility;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $items = Facility::with('room.building')
            ->when($request->room_id, fn ($q, $id) => $q->where('room_id', $id))
            ->when($request->kondisi, fn ($q, $k) => $q->where('kondisi', $k))
            ->when($request->q, fn ($q, $s) => $q->where('nama_fasilitas', 'like', "%$s%"))
            ->orderBy('room_id')->orderBy('nama_fasilitas')->paginate(10)->withQueryString();

        return view('admin.facilities.index', ['items' => $items, 'rooms' => $this->rooms()]);
    }

    public function create()
    {
        return view('admin.facilities.form', ['item' => null, 'rooms' => $this->rooms()]);
    }

    public function store(Request $request)
    {
        Facility::create($this->rules($request));

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility)
    {
        return view('admin.facilities.form', ['item' => $facility, 'rooms' => $this->rooms()]);
    }

    public function update(Request $request, Facility $facility)
    {
        $facility->update($this->rules($request));

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        if ($facility->reports()->exists()) {
            return back()->with('error', 'Fasilitas tidak bisa dihapus karena sudah memiliki riwayat laporan.');
        }
        $facility->delete();

        return back()->with('success', 'Fasilitas berhasil dihapus.');
    }

    private function rooms()
    {
        return Room::with('building')->orderBy('building_id')->orderBy('kode_ruangan')->get();
    }

    private function rules(Request $request): array
    {
        return $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'nama_fasilitas' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(Facility::KATEGORI)],
            'kondisi' => ['required', Rule::in(Facility::KONDISI)],
            'keterangan' => ['nullable', 'string'],
        ]);
    }
}
