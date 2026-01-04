<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexToAnaksTable extends Migration
{
    public function up()
    {
        Schema::table('anaks', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('nama_anak');
        });
    }

    public function down()
    {
        Schema::table('anaks', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['nama_anak']);
        });
    }
}
