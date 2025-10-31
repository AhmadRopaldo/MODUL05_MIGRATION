<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama (opsional)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('detail_pesanan')->truncate();
        DB::table('pesanan')->truncate();
        DB::table('produk')->truncate();
        DB::table('pelanggan')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ===== INSERT DATA PELANGGAN =====
        DB::statement("
            INSERT INTO pelanggan (nama, alamat, email, no_telepon) VALUES
            ('Ahmad Ropaldo', 'Jl. Merdeka No. 1', 'ahmad@example.com', '081234567890'),
            ('Budi Santoso', 'Jl. Sudirman No. 2', 'budi@example.com', '081298765432'),
            ('Citra Dewi', 'Jl. Melati No. 3', 'citra@example.com', '081355544433');
        ");

        // ===== INSERT DATA PRODUK =====
        DB::statement("
            INSERT INTO produk (nama, harga,stok) VALUES
            ('Meja Kayu', 500000, 1),
            ('Kursi Rotan', 250000, 1),
            ('Lemari Minimalis', 1200000, 1),
            ('Rak Buku', 300000, 1);
        ");

        // ===== INSERT DATA PESANAN =====
        DB::statement("
            INSERT INTO pesanan (pelanggan_id, tanggal_pesanan, total_harga) VALUES
            (1, '2025-10-31', 1000000),
            (2, '2025-10-30', 250000);
        ");

        // ===== INSERT DATA DETAIL PESANAN =====
        DB::statement("
            INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah,harga_satuan, subtotal) VALUES
            (1, 1, 2,10000, 1000000),
            (2, 2, 1,10000, 250000);
        ");
    }
}
