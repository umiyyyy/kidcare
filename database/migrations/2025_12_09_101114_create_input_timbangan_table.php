<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInputTimbanganTable extends Migration
{
    public function up()
    {
        Schema::create('input_timbangan', function (Blueprint $table) {
            $table->id();

            // IDENTITAS ANAK (dikirim dari hidden input)
            $table->string('nama_anak');
            $table->string('jenis_kelamin');
            $table->string('usia')->nullable();
            $table->date('tanggal_lahir')->nullable();

            // DATA TIMBANGAN
            $table->date('tanggal_timbang');
            $table->decimal('berat_badan', 5, 1);
            $table->decimal('tinggi_badan', 5, 1);
            $table->integer('lingkar_lengan')->nullable();
            $table->integer('lingkar_kepala')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('input_timbangan');
    }
}