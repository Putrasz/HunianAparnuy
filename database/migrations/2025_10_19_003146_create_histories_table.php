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
        Schema::create('histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyewa_id')->constrained('penyewas')->onDelete('cascade');
            $table->foreignId('kamar_id')->nullable()->constrained('kamars')->nullOnDelete();

            $table->string('nama');
            $table->string('telfon');
            $table->string('no_ktp');
            $table->date('tanggal');
            $table->text('alasan_keluar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('histories');
    }
};
