<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengadaan extends Model
{

    protected $fillable = [
        'barang_id',
        'nama_supplier',
        'jenis_kendaraan',
        'nopol',           
        'jumlah',
        'jumlah_biji',
        'harga_satuan',
        'total_biaya',
        'tanggal_pemesanan',
        'status'
    ];


    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
