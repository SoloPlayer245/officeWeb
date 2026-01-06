<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'deskripsi',
        'pesan',
        'status',
        'ip_address',
        'user_agent',
    ];
    
}
