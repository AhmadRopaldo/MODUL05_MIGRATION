<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->unsignedBigInteger('pelanggan_id');
            $table->date('tanggal_pesanan');
            $table->decimal('total_harga', 10, 2);
            $table->enum('status', ['diproses', 'selesai']);
            $table->timestamps();

            $table->foreign('pelanggan_id')
                ->references('id_p')
                ->on('pelanggan')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
