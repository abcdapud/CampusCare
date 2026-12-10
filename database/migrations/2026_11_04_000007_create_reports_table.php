<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("reports", function (Blueprint $table) {
            $table->id();
            $table->foreignId("mahasiswa_id")->constrained("mahasiswa")->restrictOnDelete();
            $table->foreignId("facility_id")->constrained("facilities")->restrictOnDelete();
            $table->string("judul_laporan");
            $table->text("deskripsi");
            $table->string("foto_kerusakan")->nullable();
            $table->date("tanggal_laporan");
            $table->string("prioritas", 20)->nullable();   // Rendah | Sedang | Tinggi
            $table->string("status", 30)->default("Menunggu")->index();
            $table->text("alasan_penolakan")->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("reports");
    }
};
