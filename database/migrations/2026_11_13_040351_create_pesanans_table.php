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
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignid('kasir_id')->constrained('users')->cascadeOnDelete()->nullable();
            $table->foreignid('pelanggan_id')->constrained('users')->cascadeOnDelete()->nullable();
            $table->integer('nomor_meja');
            $table->string('kode_pesanan')->unique();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('service_charge', 12, 2);
            $table->decimal('pajak', 12, 2);
            $table->decimal('total', 12, 2);
            $table->enum('metode_bayar', ['Tunai', 'QRIS']);
            $table->enum('status', ['Baru', 'Diproses', 'Selesai', 'Batal'])->default('Baru');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
