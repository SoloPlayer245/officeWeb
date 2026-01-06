<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'galleries';

    protected $fillable = [
        'gambar',
        'tipe',
        'status',
    ];

    // LOCAL SCOPE
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}

