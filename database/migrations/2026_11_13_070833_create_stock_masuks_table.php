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
        Schema::create('stock_masuks', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('bahan_id')->constrained('bahan_bakus')->onDelete('cascade');
            $table->decimal('jumlah', 10, 2);
            $table->timestamp('tanggal');
            $table->integer('harga');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_masuks');
    }
};
