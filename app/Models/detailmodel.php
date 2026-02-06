<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class detailmodel extends Model
{
    protected $table = 'detailpenjualan';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'penjualan_id',
        'produk',
        'jumlah_produk',
        'subtotal',
    ];

    public function penjualan()
    {
        return $this->belongsTo(penjualanmodel::class, 'penjualan_id');
    }

    public function produk()
    {
        return $this->belongsTo(produkmodel::class, 'produk');
    }
}