<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Pendekatan aman untuk MySQL:
        // 1. Ubah kolom ke VARCHAR terlebih dahulu
        // 2. Update data
        // 3. Ubah kembali ke ENUM dengan nilai baru
        
        // Langkah 1: Ubah kolom ke VARCHAR sementara
        DB::statement("ALTER TABLE transaksi MODIFY COLUMN metode_pembayaran VARCHAR(50)");
        
        // Langkah 2: Update data
        DB::statement("UPDATE transaksi SET metode_pembayaran = 'transfer_bank' WHERE metode_pembayaran = 'kartu_kredit'");
        
        // Langkah 3: Ubah kembali ke ENUM dengan nilai baru
        DB::statement("ALTER TABLE transaksi MODIFY COLUMN metode_pembayaran ENUM('tunai', 'debit', 'qris', 'transfer_bank') NOT NULL DEFAULT 'tunai'");
    }

    public function down(): void
    {
        // Rollback dengan pendekatan yang sama
        DB::statement("ALTER TABLE transaksi MODIFY COLUMN metode_pembayaran VARCHAR(50)");
        DB::statement("UPDATE transaksi SET metode_pembayaran = 'kartu_kredit' WHERE metode_pembayaran = 'transfer_bank'");
        DB::statement("ALTER TABLE transaksi MODIFY COLUMN metode_pembayaran ENUM('tunai', 'debit', 'qris', 'kartu_kredit') NOT NULL DEFAULT 'tunai'");
    }
};
