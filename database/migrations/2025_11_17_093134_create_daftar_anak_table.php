<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDaftarAnakTable extends Migration
{
    public function up()
    {
        Schema::create('daftar_anak', function (Blueprint $table) {
            $table->id(); // BIGINT Auto Increment
            $table->string('nama');
            $table->date('tanggal_lahir');
            $table->text('alamat')->nullable();
            $table->timestamps(); // created_at dan updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('daftar_anak');
    }
}
