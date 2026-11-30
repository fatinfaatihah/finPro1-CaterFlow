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
    Schema::create('cashflows', function (Blueprint $table) {
        $table->id();
        $table->enum('type', ['pemasukan', 'pengeluaran']); // jenis transaksi
        $table->string('title');                            // contoh: Pendapatan konsultasi acara / Belanja bahan baku
        $table->string('description')->nullable();          // contoh: Pemasukan manual / Bima Santoso
        $table->bigInteger('amount');                       // nominal rupiah
        $table->date('transaction_date');                   // tanggal transaksi
        $table->timestamps();
      });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cashflows');
    }
};
