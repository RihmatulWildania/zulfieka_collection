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

            $table->string('order_code')->unique();

            // Data Pembeli
            $table->string('nama_pembeli');
            $table->string('email')->nullable();
            $table->string('phone');

            // Alamat Pengiriman
            $table->text('alamat');

            $table->string('provinsi')->nullable();
            $table->string('kota')->nullable();
            $table->string('kode_pos')->nullable();

            // Catatan Pembeli
            $table->text('catatan')->nullable();

            // Ongkir
            $table->string('kurir')->nullable();
            $table->string('layanan_kurir')->nullable();

            // Tracking
            $table->string('nomor_resi')->nullable();

            // Nominal
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('ongkir', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);

            // Midtrans
            $table->string('midtrans_order_id')->nullable();

            // Pembayaran
            $table->enum('payment_status', [
                'pending',
                'paid',
                'failed'
            ])->default('pending');

            // Status Pesanan
            $table->enum('status', [
                'pending',
                'processing',
                'shipped',
                'completed',
                'cancelled'
            ])->default('pending');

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