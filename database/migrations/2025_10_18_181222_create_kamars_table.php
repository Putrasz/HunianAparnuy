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
        Schema::create('kamars', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tower_id');  // Kolom foreign key tower_id
            $table->string('nomer_kamar');
            $table->string('type_kamar');
            $table->bigInteger('harga'); 
            $table->string('status')->default('kosong');
            $table->timestamps();
        
            // Foreign key constraint
            $table->foreign('tower_id')->references('id')->on('towers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
