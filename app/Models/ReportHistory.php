<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportHistory extends Model
{
    protected $fillable = ['report_id', 'changed_by', 'status_sebelumnya', 'status_baru', 'catatan', 'tanggal_perubahan'];

    protected function casts(): array
    {
        return ['tanggal_perubahan' => 'datetime'];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
