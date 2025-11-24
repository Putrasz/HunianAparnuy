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
        Schema::create('checkouts', function (Blueprint $table) {
            $table->id(); // ID untuk tabel checkout
            $table->unsignedBigInteger('penyewa_id'); // Foreign key ke penyewa
            $table->text('reason'); // Alasan checkout
            $table->enum('status', ['pending', 'approved', 'rejected', 'in_progress'])->default('pending'); // Status checkout
            $table->timestamps(); // Untuk created_at dan updated_at
        });

        // Menambahkan foreign key constraint untuk penyewa_id
        Schema::table('checkouts', function (Blueprint $table) {
            $table->foreign('penyewa_id')->references('id')->on('penyewas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checkouts');
    }
};
