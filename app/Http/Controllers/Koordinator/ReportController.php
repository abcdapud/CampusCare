<?php

namespace App\Http\Controllers\Koordinator;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Building;
use App\Models\Report;
use App\Models\Staff;
use App\Services\ReportStatusService;
use App\Services\StaffRecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

/**
 * Admin & koordinator dapat melihat laporan (index/show).
 * Verifikasi, penugasan, dan pemeriksaan hanya untuk koordinator (lihat routes/web.php).
 */
class ReportController extends Controller
{
    public function __construct(private ReportStatusService $status) {}

    public function index(Request $request)
    {
        $items = Report::with('facility.room.building', 'mahasiswa', 'activeAssignment.staff')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->prioritas, fn ($q, $p) => $q->where('prioritas', $p))
            ->when($request->building_id, fn ($q, $b) => $q->whereHas('facility.room', fn ($r) => $r->where('building_id', $b)))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('judul_laporan', 'like', "%$s%")
                ->orWhereHas('mahasiswa', fn ($m) => $m->where('nama', 'like', "%$s%")->orWhere('nim', 'like', "%$s%"))))
            ->latest()->paginate(10)->withQueryString();

        return view('reports.index', ['items' => $items, 'buildings' => Building::orderBy('nama_gedung')->get()]);
    }

    public function show(Report $report)
    {
        $report->load('facility.room.building', 'mahasiswa', 'histories.user', 'assignments.staff', 'assignments.coordinator', 'activeAssignment.staff');

        $rekomendasi = null;
        if (auth()->user()->hasRole('admin') && in_array($report->status, ['Diverifikasi', 'Ditugaskan', 'Diproses'])) {
            $rekomendasi = app(StaffRecommendationService::class)->recommend($report);
        }

        return view('reports.show', [
            'report' => $report,
            'backRoute' => route('laporan.index'),
            'rekomendasi' => $rekomendasi,
        ]);
    }

    /** Tahap 2: verifikasi + prioritas. */
    public function verify(Request $request, Report $report)
    {
        $data = $request->validate([
            'prioritas' => ['required', Rule::in(Report::PRIORITAS)],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        return $this->run($report, fn () => DB::transaction(function () use ($report, $data) {
            $this->status->transition($report, 'Diverifikasi', auth()->id(), $data['catatan'] ?? 'Laporan diverifikasi.', ['prioritas' => $data['prioritas']]);
            $report->facility->update(['kondisi' => 'Rusak']);
        }), 'Laporan diverifikasi.');
    }

    public function reject(Request $request, Report $report)
    {
        $data = $request->validate(['alasan_penolakan' => ['required', 'string', 'max:500']]);

        return $this->run($report, fn () => $this->status->transition(
            $report, 'Ditolak', auth()->id(), $data['alasan_penolakan'], ['alasan_penolakan' => $data['alasan_penolakan']]
        ), 'Laporan ditolak.');
    }

    /** Tahap 3: penugasan & penugasan ulang. */
    public function assign(Request $request, Report $report)
    {
        $data = $request->validate([
            'staff_id' => ['required', 'exists:staff,id'],
            'catatan_penugasan' => ['nullable', 'string', 'max:500'],
        ]);

        $staff = Staff::findOrFail($data['staff_id']);
        if (! $staff->status_aktif) {
            return back()->with('error', 'Petugas tidak aktif dan tidak bisa ditugaskan.');
        }

        return $this->run($report, function () use ($report, $staff, $data) {
            DB::transaction(function () use ($report, $staff, $data) {
                $lama = $report->activeAssignment;
                $lama?->update(['status_penugasan' => 'Dibatalkan']);

                Assignment::create([
                    'report_id' => $report->id,
                    'staff_id' => $staff->id,
                    'coordinator_id' => auth()->id(),
                    'tanggal_penugasan' => now()->toDateString(),
                    'catatan_penugasan' => $data['catatan_penugasan'] ?? null,
                    'status_penugasan' => 'Aktif',
                ]);

                $this->status->transition(
                    $report, 'Ditugaskan', auth()->id(),
                    ($lama ? 'Penugasan ulang ke ' : 'Ditugaskan kepada ').$staff->nama_petugas
                );
            });
        }, 'Petugas berhasil ditugaskan.');
    }

    /** Tahap 5: Admin memeriksa hasil. */
    public function approve(Request $request, Report $report)
    {
        $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);

        return $this->run($report, fn () => DB::transaction(function () use ($report, $request) {
            $this->status->transition($report, 'Selesai', auth()->id(), $request->input('catatan') ?: 'Hasil perbaikan disetujui.');
            $report->activeAssignment?->update(['status_penugasan' => 'Selesai']);
            $report->facility->update(['kondisi' => 'Baik']);
        }), 'Laporan dinyatakan selesai.');
    }

    public function sendBack(Request $request, Report $report)
    {
        $data = $request->validate(['catatan' => ['required', 'string', 'max:500']]);

        return $this->run($report, fn () => $this->status->transition(
            $report, 'Diproses', auth()->id(), 'Dikembalikan untuk diperbaiki: '.$data['catatan']
        ), 'Laporan dikembalikan ke petugas.');
    }

    private function run(Report $report, \Closure $action, string $success)
    {
        try {
            $action();
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $success);
    }
}
