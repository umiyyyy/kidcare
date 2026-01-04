<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pertumbuhans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anak_id')->constrained('balitas')->onDelete('cascade');
            $table->float('berat_badan'); // kg
            $table->float('tinggi_badan'); // cm
            $table->date('tanggal_ukur');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('pertumbuhans');
    }
};
