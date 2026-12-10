<?php

namespace App\Services;

use App\Models\Report;
use App\Models\ReportHistory;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Satu-satunya tempat status laporan boleh berubah.
 * Setiap perubahan divalidasi terhadap peta alur lalu dicatat ke report_histories.
 */
class ReportStatusService
{
    /** Status saat ini => status berikutnya yang diperbolehkan. */
    public const FLOW = [
        'Menunggu'             => ['Diverifikasi', 'Ditolak'],
        'Diverifikasi'         => ['Ditugaskan'],
        'Ditugaskan'           => ['Diproses', 'Ditugaskan'],        // Ditugaskan -> Ditugaskan = penugasan ulang
        'Diproses'             => ['Menunggu Pemeriksaan', 'Ditugaskan'],
        'Menunggu Pemeriksaan' => ['Selesai', 'Diproses'],           // Diproses = dikembalikan untuk diperbaiki
        'Ditolak'              => [],
        'Selesai'              => [],
    ];

    public function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::FLOW[$from] ?? [], true);
    }

    public function transition(Report $report, string $to, ?int $userId, ?string $catatan = null, array $extra = []): Report
    {
        $from = $report->status;

        if (! $this->canTransition($from, $to)) {
            throw new InvalidArgumentException("Perubahan status dari \"$from\" ke \"$to\" tidak diperbolehkan.");
        }

        return DB::transaction(function () use ($report, $from, $to, $userId, $catatan, $extra) {
            $report->update(array_merge($extra, ['status' => $to]));

            ReportHistory::create([
                'report_id'         => $report->id,
                'changed_by'        => $userId,
                'status_sebelumnya' => $from,
                'status_baru'       => $to,
                'catatan'           => $catatan,
                'tanggal_perubahan' => now(),
            ]);

            return $report;
        });
    }
}
