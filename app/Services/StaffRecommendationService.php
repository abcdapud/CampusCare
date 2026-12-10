<?php

namespace App\Services;

use App\Models\Report;
use App\Models\Staff;
use Illuminate\Support\Collection;

/**
 * Rekomendasi petugas (Admin tetap memilih sendiri).
 *
 * Skor (maks 100):
 *   + 60 jika keahlian petugas = kategori fasilitas yang rusak
 *   + 40 - (10 x jumlah tugas aktif), minimal 0  -> beban kerja lebih ringan = skor lebih tinggi
 * Petugas non-aktif tidak ikut dinilai.
 */
class StaffRecommendationService
{
    public function recommend(Report $report): Collection
    {
        $kategori = $report->facility->kategori;

        return Staff::query()
            ->where('status_aktif', true)
            ->withCount(['assignments as tugas_aktif' => fn ($q) => $q->where('status_penugasan', 'Aktif')])
            ->get()
            ->map(function (Staff $s) use ($kategori) {
                $cocok = $s->keahlian === $kategori;
                $s->cocok = $cocok;
                $s->skor = ($cocok ? 60 : 0) + max(0, 40 - $s->tugas_aktif * 10);

                return $s;
            })
            ->sortByDesc('skor')
            ->values();
    }
}
