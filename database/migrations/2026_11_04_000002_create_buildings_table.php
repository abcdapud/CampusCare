<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("buildings", function (Blueprint $table) {
            $table->id();
            $table->string("nama_gedung");
            $table->string("kode_gedung", 20)->unique();
            $table->string("lokasi")->nullable();
            $table->text("deskripsi")->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("buildings");
    }
};
