<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("facilities", function (Blueprint $table) {
            $table->id();
            $table->foreignId("room_id")->constrained("rooms")->restrictOnDelete();
            $table->string("nama_fasilitas");
            $table->string("kategori", 30);                 // sama dengan daftar keahlian petugas
            $table->string("kondisi", 30)->default("Baik"); // Baik | Rusak | Dalam Perbaikan
            $table->text("keterangan")->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("facilities");
    }
};
