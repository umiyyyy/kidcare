<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_konsultasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->text('deskripsi')->nullable();
            $table->integer('durasi'); // menit
            $table->integer('harga');  // dalam rupiah
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_konsultasis');
    }
};
