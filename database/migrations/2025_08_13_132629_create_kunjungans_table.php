<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id('id');
            $table->date('tgl_kunjungan');
            $table->foreignId('id_balita')->constrained('balitas', 'id')->onDelete('cascade');
            $table->foreignId('id_kader')->constrained('kaders', 'id')->onDelete('cascade');
            $table->decimal('berat_badan', 5, 2);
            $table->decimal('tinggi_badan', 5, 2);
            $table->decimal('bmi', 5, 2);
            $table->string('status_gizi', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};
