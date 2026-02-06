<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class penjualanmodel extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'pelanggan_id',
        'TanggalPenjualan',
        'TotalHarga',
    ];
    public $timestamps = false;

    public function detailpenjualan()
    {
        return $this->hasMany(detailmodel::class, 'penjualan_id', 'id');
    }

    public function pelanggan()
    {
        return $this->belongsTo(pelangganmodel::class, 'pelanggan_id', 'id');
    }

    public function produk()
    {
        return $this->hasOneThrough(
            produkmodel::class,
            detailmodel::class,
            'penjualan_id',
            'id',
            'id',
            'produk'
        );
    }
}