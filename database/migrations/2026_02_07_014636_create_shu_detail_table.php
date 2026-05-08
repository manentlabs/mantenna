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
        Schema::create('shu_detail', function (Blueprint $table) {
			$table->id();
			$table->foreignId('shu_id')
				  ->constrained('shu')
				  ->cascadeOnDelete();
			$table->foreignId('anggota_id')
				  ->constrained('anggota');
			$table->decimal('jumlah', 15, 2);
			$table->timestamps();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shu_detail');
    }
};
