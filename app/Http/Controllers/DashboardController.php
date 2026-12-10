<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Building;
use App\Models\Facility;
use App\Models\Mahasiswa;
use App\Models\Report;
use App\Models\Room;
use App\Models\Staff;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return match ($user->role) {
            'admin' => view('dashboard.admin', $this->adminData()),
            'mahasiswa' => view('dashboard.mahasiswa', $this->mahasiswaData()),
            'petugas' => view('dashboard.petugas', $this->petugasData()),
            default => abort(403),
        };
    }

    private function statusCounts()
    {
        return Report::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status');
    }

    private function perBuilding()
    {
        return DB::table('reports')
            ->join('facilities', 'reports.facility_id', '=', 'facilities.id')
            ->join('rooms', 'facilities.room_id', '=', 'rooms.id')
            ->join('buildings', 'rooms.building_id', '=', 'buildings.id')
            ->select('buildings.nama_gedung', DB::raw('count(*) as total'))
            ->groupBy('buildings.id', 'buildings.nama_gedung')
            ->orderByDesc('total')
            ->get();
    }

    private function perStaff()
    {
        return Staff::withCount([
            'assignments as aktif' => fn ($q) => $q->where('status_penugasan', 'Aktif'),
            'assignments as selesai' => fn ($q) => $q->where('status_penugasan', 'Selesai'),
        ])->orderBy('nama_petugas')->get();
    }

    private function monitorData(): array
    {
        $status = $this->statusCounts();

        return [
            'status' => $status,
            'totalLaporan' => $status->sum(),
            'selesai' => $status['Selesai'] ?? 0,
            'belumSelesai' => $status->except(['Selesai', 'Ditolak'])->sum(),
            'perGedung' => $this->perBuilding(),
            'perPetugas' => $this->perStaff(),
            'terbaru' => Report::with('facility.room.building', 'mahasiswa')->latest()->limit(5)->get(),
        ];
    }

    private function adminData(): array
    {
        return $this->monitorData() + [
            'jumlah' => [
                'Mahasiswa' => Mahasiswa::count(),
                'Petugas' => Staff::count(),
                'Gedung' => Building::count(),
                'Ruangan' => Room::count(),
                'Fasilitas' => Facility::count(),
            ],
        ];
    }

    private function mahasiswaData(): array
    {
        $mhs = auth()->user()->mahasiswa;
        abort_if(! $mhs, 403, 'Akun ini belum terhubung ke data mahasiswa.');

        $laporan = $mhs->reports();

        return [
            'mahasiswa' => $mhs,
            'total' => (clone $laporan)->count(),
            'selesai' => (clone $laporan)->where('status', 'Selesai')->count(),
            'ditolak' => (clone $laporan)->where('status', 'Ditolak')->count(),
            'berjalan' => (clone $laporan)->whereNotIn('status', ['Selesai', 'Ditolak'])->count(),
            'terbaru' => $mhs->reports()->with('facility.room.building')->latest()->limit(5)->get(),
        ];
    }

    private function petugasData(): array
    {
        $staff = auth()->user()->staff;
        abort_if(! $staff, 403, 'Akun ini belum terhubung ke data petugas.');

        return [
            'staff' => $staff,
            'aktif' => $staff->assignments()->where('status_penugasan', 'Aktif')->count(),
            'selesai' => $staff->assignments()->where('status_penugasan', 'Selesai')->count(),
            'tugas' => Assignment::with('report.facility.room.building')
                ->where('staff_id', $staff->id)->where('status_penugasan', 'Aktif')->latest()->limit(5)->get(),
        ];
    }
}
