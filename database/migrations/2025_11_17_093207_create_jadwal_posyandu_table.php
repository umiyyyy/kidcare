<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJadwalPosyanduTable extends Migration
{
    public function up()
{
    Schema::create('jadwal_posyandu', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal_kegiatan');
        $table->string('waktu')->default('08.00 – 11.00 WIB');
        $table->string('lokasi')->default('Posyandu Belimbing');
        $table->string('kegiatan_1')->nullable();
        $table->string('kegiatan_2')->nullable();
        $table->string('kegiatan_3')->nullable();
        $table->string('kegiatan_4')->nullable();
        $table->timestamps();
    });
}

}
