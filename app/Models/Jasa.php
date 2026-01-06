<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jasa extends Model
{
    protected $table = 'jasa';

    protected $fillable = [
        'nama_jasa',
        'nama_paket',
        'deskripsi_jasa',
        'meta_description',
        'detail_paket',
        'fitur',
        'bonus',
        'image_jasa',
        'harga_jasa',
    ];
}
