<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("report_histories", function (Blueprint $table) {
            $table->id();
            $table->foreignId("report_id")->constrained("reports")->restrictOnDelete();
            $table->foreignId("changed_by")->nullable()->constrained("users")->nullOnDelete();
            $table->string("status_sebelumnya", 30)->nullable();
            $table->string("status_baru", 30);
            $table->text("catatan")->nullable();
            $table->timestamp("tanggal_perubahan")->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("report_histories");
    }
};
