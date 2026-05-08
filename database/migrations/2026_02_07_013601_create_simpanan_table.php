<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('simpanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('anggota_id')
                  ->constrained('anggota')
                  ->cascadeOnDelete();

            $table->enum('jenis', ['pokok', 'wajib', 'sukarela']);

            $table->decimal('saldo', 15, 2)->default(0);

            $table->timestamps();

            // 1 anggota hanya boleh punya 1 simpanan per jenis
            $table->unique(['anggota_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simpanan');
    }
};

