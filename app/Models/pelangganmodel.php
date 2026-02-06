<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pelangganmodel extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'nama_pelanggan',
        'alamat',
        'nomor_telepon',
    ];
}