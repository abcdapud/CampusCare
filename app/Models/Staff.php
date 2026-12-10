<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    protected $table = 'staff';

    public const KEAHLIAN = ['Listrik', 'AC', 'Furnitur', 'Jaringan', 'Plumbing', 'Elektronik', 'Lainnya'];

    protected $fillable = ['user_id', 'nip', 'nama_petugas', 'keahlian', 'nomor_telepon', 'status_aktif'];

    protected function casts(): array
    {
        return ['status_aktif' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    /** Penugasan yang masih berjalan (belum selesai / dibatalkan). */
    public function activeAssignments(): HasMany
    {
        return $this->assignments()->where('status_penugasan', 'Aktif');
    }
}
