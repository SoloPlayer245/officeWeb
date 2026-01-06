<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelatihan extends Model
{
    protected $table = 'Pelatihan';

    protected $fillable = [
        'pelatihan',
        'deskripsi_pelatihan',
        'meta_description',
        'harga',
        'fitur',
        'image_pelatihan',
    ];


}
