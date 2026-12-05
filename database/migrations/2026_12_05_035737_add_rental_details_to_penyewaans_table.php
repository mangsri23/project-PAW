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
        Schema::table('penyewaans', function (Blueprint $table) {
            if (!Schema::hasColumn('penyewaans', 'kode_booking')) {
                $table->string('kode_booking')->unique()->after('id');
            }
            if (!Schema::hasColumn('penyewaans', 'nama_penyewa')) {
                $table->string('nama_penyewa')->after('kode_booking');
            }
            if (!Schema::hasColumn('penyewaans', 'no_hp')) {
                $table->string('no_hp')->after('nama_penyewa');
            }
            if (!Schema::hasColumn('penyewaans', 'kartu_jaminan')) {
                $table->string('kartu_jaminan')->nullable()->after('no_hp');
            }
            if (!Schema::hasColumn('penyewaans', 'catatan')) {
                $table->text('catatan')->nullable()->after('kartu_jaminan');
            }
            if (!Schema::hasColumn('penyewaans', 'tanggal_pinjam')) {
                $table->date('tanggal_pinjam')->nullable()->after('catatan');
            }
            if (!Schema::hasColumn('penyewaans', 'tanggal_kembali')) {
                $table->date('tanggal_kembali')->nullable()->after('tanggal_pinjam');
            }
            if (!Schema::hasColumn('penyewaans', 'metode_pembayaran')) {
                $table->string('metode_pembayaran')->nullable()->after('tanggal_kembali');
            }
            if (!Schema::hasColumn('penyewaans', 'total_harga')) {
                $table->unsignedBigInteger('total_harga')->default(0)->after('metode_pembayaran');
            }
            if (!Schema::hasColumn('penyewaans', 'status')) {
                $table->string('status')->default('menunggu_pembayaran')->after('total_harga');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {
            $columns = [
                'kode_booking',
                'nama_penyewa',
                'no_hp',
                'kartu_jaminan',
                'catatan',
                'tanggal_pinjam',
                'tanggal_kembali',
                'metode_pembayaran',
                'total_harga',
                'status',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('penyewaans', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
