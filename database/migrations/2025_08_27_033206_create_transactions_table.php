<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->onDelete('cascade'); // relasi ke item
            $table->enum('type', ['in', 'out']); // jenis transaksi: masuk / keluar
            $table->integer('quantity'); // jumlah barang
            $table->date('date'); // tanggal transaksi
            $table->text('description')->nullable(); // keterangan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
