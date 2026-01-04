<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfilBidanTable extends Migration
{
    public function up()
    {
        Schema::create('bidans', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->string('nip')->nullable();
    $table->string('nomor_telepon')->nullable();
    $table->string('email')->nullable();
    $table->string('nomor_str')->nullable();
    $table->json('pendidikan')->nullable();
    $table->json('pengalaman_kerja')->nullable();
    $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('profil_bidan');
    }
}
