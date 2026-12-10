<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("staff", function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->unique()->constrained("users")->cascadeOnDelete();
            $table->string("nip", 30)->unique();
            $table->string("nama_petugas");
            $table->string("keahlian", 30);
            $table->string("nomor_telepon", 20)->nullable();
            $table->boolean("status_aktif")->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("staff");
    }
};
