<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BuildingController extends Controller
{
    public function index(Request $request)
    {
        $items = Building::withCount('rooms')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('nama_gedung', 'like', "%$s%")->orWhere('kode_gedung', 'like', "%$s%")))
            ->orderBy('nama_gedung')->paginate(10)->withQueryString();

        return view('admin.buildings.index', compact('items'));
    }

    public function create()
    {
        return view('admin.buildings.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        Building::create($this->rules($request));

        return redirect()->route('admin.buildings.index')->with('success', 'Gedung berhasil ditambahkan.');
    }

    public function edit(Building $building)
    {
        return view('admin.buildings.form', ['item' => $building]);
    }

    public function update(Request $request, Building $building)
    {
        $building->update($this->rules($request, $building));

        return redirect()->route('admin.buildings.index')->with('success', 'Gedung berhasil diperbarui.');
    }

    public function destroy(Building $building)
    {
        if ($building->rooms()->exists()) {
            return back()->with('error', 'Gedung tidak bisa dihapus karena masih memiliki ruangan.');
        }
        $building->delete();

        return back()->with('success', 'Gedung berhasil dihapus.');
    }

    private function rules(Request $request, ?Building $building = null): array
    {
        return $request->validate([
            'nama_gedung' => ['required', 'string', 'max:255'],
            'kode_gedung' => ['required', 'string', 'max:20', Rule::unique('buildings', 'kode_gedung')->ignore($building)],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);
    }
}
