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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('kode')->nullable()->unique();
            $table->string('nama');
            $table->enum('kategori',['makanan','minuman']);
            $table->enum('status', ['habis','tersedia']);
            $table->decimal('harga_jual',10,2);
            $table->boolean('is_aktif')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
