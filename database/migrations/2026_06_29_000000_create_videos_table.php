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
        Schema::create('videos', function (Blueprint $table) {
            $table->string('idVideo')->primary();
            $table->string('namaVideo');
            $table->string('namaKreator');
            $table->text('deskripsi')->nullable();
            $table->string('fileVideo')->nullable();
            $table->integer('rating')->default(0);
            $table->integer('jumlahViewer')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
