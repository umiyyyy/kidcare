<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexToJadwalPosyanduTable extends Migration
{
    public function up()
    {
        Schema::table('jadwal_posyandu', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('tanggal_kegiatan');
        });
    }

    public function down()
    {
        Schema::table('jadwal_posyandu', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['tanggal_kegiatan']);
        });
    }
}
