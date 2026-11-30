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
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // pemilik pesanan
        $table->string('order_code')->unique();         // contoh: CF-1001
        $table->string('customer_name');                // nama pemesan
        $table->string('order_items');                  // contoh: Nasi Box Nusantara - 50 porsi
        $table->string('address');                      // alamat acara
        $table->date('event_date');                     // tanggal acara
        $table->string('event_time');                   // jam acara (contoh: 11:00 WIB)
        $table->bigInteger('total_price');              // total harga
        $table->bigInteger('shipping_cost')->default(0);// ongkir
        $table->enum('status', ['Pending', 'DP', 'Lunas', 'Selesai'])->default('Pending');
        $table->string('payment_proof')->nullable();    // file bukti bayar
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
