<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Report extends Model
{
    public const STATUSES = [
        'Menunggu', 'Diverifikasi', 'Ditolak', 'Ditugaskan',
        'Diproses', 'Menunggu Pemeriksaan', 'Selesai',
    ];

    public const PRIORITAS = ['Rendah', 'Sedang', 'Tinggi'];

    protected $fillable = [
        'mahasiswa_id', 'facility_id', 'judul_laporan', 'deskripsi', 'foto_kerusakan',
        'tanggal_laporan', 'prioritas', 'status', 'alasan_penolakan',
    ];

    protected function casts(): array
    {
        return ['tanggal_laporan' => 'date'];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class)->latest('id');
    }

    /** Penugasan yang sedang berlaku (hanya satu pada satu waktu). */
    public function activeAssignment(): HasOne
    {
        return $this->hasOne(Assignment::class)->where('status_penugasan', 'Aktif')->latestOfMany();
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ReportHistory::class)->orderBy('id');
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'Menunggu' => 'secondary',
            'Diverifikasi' => 'info',
            'Ditolak' => 'danger',
            'Ditugaskan' => 'primary',
            'Diproses' => 'warning',
            'Menunggu Pemeriksaan' => 'dark',
            'Selesai' => 'success',
            default => 'secondary',
        };
    }

    public function prioritasColor(): string
    {
        return match ($this->prioritas) {
            'Tinggi' => 'danger',
            'Sedang' => 'warning',
            'Rendah' => 'success',
            default => 'secondary',
        };
    }
}
