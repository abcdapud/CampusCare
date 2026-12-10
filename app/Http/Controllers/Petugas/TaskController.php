<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Services\ReportStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/** Tahap 4: petugas hanya dapat mengakses penugasan miliknya sendiri. */
class TaskController extends Controller
{
    public function __construct(private ReportStatusService $status) {}

    private function staff()
    {
        $staff = auth()->user()->staff;
        abort_if(! $staff, 403, 'Akun ini belum terhubung ke data petugas.');

        return $staff;
    }

    private function own(Assignment $assignment): Assignment
    {
        abort_unless($assignment->staff_id === $this->staff()->id, 403);

        return $assignment;
    }

    public function index(Request $request)
    {
        $items = Assignment::with('report.facility.room.building')
            ->where('staff_id', $this->staff()->id)
            ->when($request->status, fn ($q, $s) => $q->where('status_penugasan', $s))
            ->orderByRaw("FIELD(status_penugasan, 'Aktif', 'Selesai', 'Dibatalkan')")
            ->latest()->paginate(10)->withQueryString();

        return view('petugas.tasks.index', compact('items'));
    }

    public function show(Assignment $assignment)
    {
        $this->own($assignment)->load('report.facility.room.building', 'report.mahasiswa', 'report.histories.user', 'coordinator');

        return view('petugas.tasks.show', ['assignment' => $assignment, 'report' => $assignment->report]);
    }

    public function start(Assignment $assignment)
    {
        $this->own($assignment);
        abort_unless($assignment->status_penugasan === 'Aktif', 403);

        try {
            DB::transaction(function () use ($assignment) {
                $this->status->transition($assignment->report, 'Diproses', auth()->id(), 'Petugas mulai mengerjakan perbaikan.');
                $assignment->report->facility->update(['kondisi' => 'Dalam Perbaikan']);
            });
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pengerjaan dimulai.');
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $this->own($assignment);
        abort_unless($assignment->status_penugasan === 'Aktif', 403);

        $data = $request->validate([
            'catatan_perbaikan' => ['required', 'string', 'min:5'],
            'foto_perbaikan' => ['nullable', 'image', 'max:2048'],
        ]);

        try {
            DB::transaction(function () use ($request, $assignment, $data) {
                $assignment->update([
                    'catatan_perbaikan' => $data['catatan_perbaikan'],
                    'foto_perbaikan' => $request->file('foto_perbaikan')?->store('perbaikan', 'public') ?? $assignment->foto_perbaikan,
                ]);
                $this->status->transition($assignment->report, 'Menunggu Pemeriksaan', auth()->id(), $data['catatan_perbaikan']);
            });
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Hasil pengerjaan dikirim ke Admin untuk diperiksa.');
    }
}
