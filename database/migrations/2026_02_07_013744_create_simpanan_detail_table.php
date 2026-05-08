<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('simpanan_detail', function (Blueprint $table) {
            $table->id();

            $table->foreignId('simpanan_id')
                  ->constrained('simpanan')
                  ->cascadeOnDelete();

            $table->date('tanggal');

            $table->decimal('jumlah', 15, 2);

            $table->foreignId('transaksi_id')
                  ->constrained('transaksi')
                  ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simpanan_detail');
    }
};

