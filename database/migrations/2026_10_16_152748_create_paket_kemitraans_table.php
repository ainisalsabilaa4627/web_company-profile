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
        Schema::create('paket_kemitraan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('brand_id')
                ->constrained('brands')
                ->cascadeOnDelete();

            $table->string('jenis_paket');
            $table->string('label_hemat')->nullable();
            $table->unsignedBigInteger('harga_normal');
            $table->unsignedBigInteger('harga_promo');
            $table->text('deskripsi_paket');
            $table->string('foto');
            $table->json('benefit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_kemitraans');
    }
};
