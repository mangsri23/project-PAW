<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    protected $fillable = [
        'barang_id',
        'kode_booking',
        'nama_penyewa',
        'no_hp',
        'jaminan',
        'kartu_jaminan',
        'catatan',
        'tanggal_pinjam',
        'tanggal_kembali',
        'jumlah_hari',
        'metode_pembayaran',
        'total_harga',
        'status',
    ];
}
