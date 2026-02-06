<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produkmodel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'nama_produk',
        'harga',
        'stok',
    ];

}