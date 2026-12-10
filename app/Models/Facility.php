<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facility extends Model
{
    public const KATEGORI = ['Listrik', 'AC', 'Furnitur', 'Jaringan', 'Plumbing', 'Elektronik', 'Lainnya'];

    public const KONDISI = ['Baik', 'Rusak', 'Dalam Perbaikan'];

    protected $fillable = ['room_id', 'nama_fasilitas', 'kategori', 'kondisi', 'keterangan'];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
