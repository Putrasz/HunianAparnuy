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
        Schema::create('penyewas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Relasi ke tabel users
            $table->unsignedBigInteger('kamar_id'); // Menyimpan ID kamar
            $table->string('nama');
            $table->string('no_ktp')->unique();
            $table->string('email')->nullable(); // Menambahkan kolom email
            $table->date('tanggal_lahir')->nullable();
            $table->string('alamat')->nullable(); // Jika alamat opsional
            $table->string('telepon')->nullable(); // Jika telepon opsional
            $table->timestamps();
        
            // Menambahkan foreign key dengan cascade on delete
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade'); // Jika user dihapus, penyewa terkait juga akan terhapus
                
            $table->foreign('kamar_id')
                ->references('id')
                ->on('kamars')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewas');
    }
};
