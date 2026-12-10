<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Facility;
use App\Models\Report;
use App\Models\ReportHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Alur Tahap 1 (Pelaporan): mahasiswa hanya mengakses laporan miliknya sendiri. */
class ReportController extends Controller
{
    private function mahasiswa()
    {
        $mhs = auth()->user()->mahasiswa;
        abort_if(! $mhs, 403, 'Akun ini belum terhubung ke data mahasiswa.');

        return $mhs;
    }

    public function index(Request $request)
    {
        $items = $this->mahasiswa()->reports()->with('facility.room.building')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->where('judul_laporan', 'like', "%$s%"))
            ->latest()->paginate(10)->withQueryString();

        return view('mahasiswa.reports.index', compact('items'));
    }

    public function create()
    {
        // Gedung dan ruangan dimuat untuk pilihan lokasi laporan. Nama fasilitas diisi langsung oleh mahasiswa.
        $buildings = Building::with(['rooms' => fn ($q) => $q->orderBy('kode_ruangan')])
            ->orderBy('nama_gedung')->get();

        return view('mahasiswa.reports.create', compact('buildings'));
    }

    public function store(Request $request)
    {
        $mhs = $this->mahasiswa();

        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'nama_fasilitas' => ['required', 'string', 'max:255'],
            'kategori' => ['required', \Illuminate\Validation\Rule::in(Facility::KATEGORI)],
            'judul_laporan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'foto_kerusakan' => ['nullable', 'image', 'max:2048'],
        ], [
            'room_id.required' => 'Pilih gedung dan ruangan terlebih dahulu.',
        ]);

        DB::transaction(function () use ($request, $data, $mhs) {
            $foto = $request->file('foto_kerusakan')?->store('kerusakan', 'public');

            $facility = Facility::create([
                'room_id' => $data['room_id'],
                'nama_fasilitas' => $data['nama_fasilitas'],
                'kategori' => $data['kategori'],
                'kondisi' => 'Rusak',
                'keterangan' => 'Ditambahkan otomatis dari laporan mahasiswa.',
            ]);

            $report = Report::create([
                'mahasiswa_id' => $mhs->id,
                'facility_id' => $facility->id,
                'judul_laporan' => $data['judul_laporan'],
                'deskripsi' => $data['deskripsi'],
                'foto_kerusakan' => $foto,
                'tanggal_laporan' => now()->toDateString(),
                'status' => 'Menunggu',
            ]);

            ReportHistory::create([
                'report_id' => $report->id,
                'changed_by' => auth()->id(),
                'status_sebelumnya' => null,
                'status_baru' => 'Menunggu',
                'catatan' => 'Laporan dibuat oleh mahasiswa.',
                'tanggal_perubahan' => now(),
            ]);
        });

        return redirect()->route('mhs.laporan.index')->with('success', 'Laporan berhasil dikirim dan menunggu verifikasi.');
    }

    public function show(Report $report)
    {
        abort_unless($report->mahasiswa_id === $this->mahasiswa()->id, 403);

        $report->load('facility.room.building', 'mahasiswa', 'histories.user', 'assignments.staff');

        return view('reports.show', ['report' => $report, 'backRoute' => route('mhs.laporan.index')]);
    }
}
