<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stuntings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_anak');
            $table->integer('usia_bulan');
            $table->float('tinggi_badan');
            $table->float('berat_badan');
            $table->string('hasil')->nullable(); // misal: "Normal", "Berisiko", "Stunting"
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stuntings');
    }
};
