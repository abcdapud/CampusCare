<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("assignments", function (Blueprint $table) {
            $table->id();
            $table->foreignId("report_id")->constrained("reports")->restrictOnDelete();
            $table->foreignId("staff_id")->constrained("staff")->restrictOnDelete();
            $table->foreignId("coordinator_id")->constrained("users")->restrictOnDelete();
            $table->date("tanggal_penugasan");
            $table->text("catatan_penugasan")->nullable();
            $table->string("status_penugasan", 20)->default("Aktif"); // Aktif | Selesai | Dibatalkan
            $table->text("catatan_perbaikan")->nullable();
            $table->string("foto_perbaikan")->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("assignments");
    }
};
