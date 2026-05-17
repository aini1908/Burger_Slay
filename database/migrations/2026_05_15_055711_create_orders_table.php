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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Menghubungkan pesanan dengan ID akun user yang sedang login
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('nama_menu');
            $table->string('toppings')->nullable();
            $table->text('catatan')->nullable();
            $table->integer('quantity')->default(1); // Kolom penampung jumlah burger
            $table->integer('total_pembayaran'); // Kolom penampung total harga akhir
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
