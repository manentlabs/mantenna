<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pinjaman', function (Blueprint $table) {
            $table->id();

            $table->foreignId('anggota_id')
                  ->constrained('anggota')
                  ->restrictOnDelete();

            $table->date('tanggal_pinjaman');

            $table->decimal('jumlah_pinjaman', 15, 2);

            $table->integer('jangka_waktu'); // bulan

            $table->decimal('bunga', 5, 2); // persen

            $table->decimal('saldo', 15, 2);

            $table->enum('status', ['aktif', 'lunas'])
                  ->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjaman');
    }
};

