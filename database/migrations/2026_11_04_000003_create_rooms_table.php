<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("rooms", function (Blueprint $table) {
            $table->id();
            $table->foreignId("building_id")->constrained("buildings")->restrictOnDelete();
            $table->string("nama_ruangan");
            $table->string("kode_ruangan", 30)->unique();
            $table->unsignedTinyInteger("lantai")->default(1);
            $table->text("keterangan")->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("rooms");
    }
};
