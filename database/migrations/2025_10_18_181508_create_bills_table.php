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
        Schema::create('bills', function (Blueprint $table) {
            $table->id();

            // Relasi ke penyewa
            $table->foreignId('penyewa_id')->constrained('penyewas')->onDelete('cascade'); 

            // Relasi ke kamar
            $table->foreignId('kamar_id')->constrained('kamars')->onDelete('cascade');

            $table->decimal('listrik', 15, 2)->default(0);
            $table->decimal('air', 15, 2)->default(0);
            $table->decimal('denda', 15, 2)->nullable();
            $table->decimal('amount_due', 15, 2)->nullable();

            $table->integer('stan_awal_listrik')->nullable();
            $table->integer('stan_akhir_listrik')->nullable();
            $table->integer('stan_awal_air')->nullable();
            $table->integer('stan_akhir_air')->nullable();

            $table->date('due_date');
            $table->date('paid_date')->nullable();
            $table->enum('status', ['unpaid', 'paid', 'overdue'])->default('unpaid');
            $table->string('payment_method')->nullable();
            $table->string('receipt')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
