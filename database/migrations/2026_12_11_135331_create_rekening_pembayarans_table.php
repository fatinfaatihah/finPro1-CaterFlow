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
    Schema::create('rekening_pembayarans', function (Blueprint $table) {
        $table->id();
        $table->string('nama_bank');      // Contoh: BCA, Mandiri, BRI, DANA
        $table->string('nomor_rekening'); // Contoh: 1280 8890 123
        $table->string('atas_nama');      // Contoh: PT CaterFlow Indonesia
        $table->boolean('aktif')->default(true);
        $table->timestamps();
    });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekening_pembayarans');
    }
};
