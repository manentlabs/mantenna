<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pendapatan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('anggota_id')
                  ->nullable()
                  ->constrained('anggota')
                  ->nullOnDelete();

            $table->foreignId('akun_id')
                  ->constrained('akun')
                  ->cascadeOnDelete();

            $table->date('tanggal');
            $table->decimal('jumlah', 15, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendapatan');
    }
};
