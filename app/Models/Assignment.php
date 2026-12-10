<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    protected $fillable = [
        'report_id', 'staff_id', 'coordinator_id', 'tanggal_penugasan',
        'catatan_penugasan', 'status_penugasan', 'catatan_perbaikan', 'foto_perbaikan',
    ];

    protected function casts(): array
    {
        return ['tanggal_penugasan' => 'date'];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function coordinator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coordinator_id');
    }
}
