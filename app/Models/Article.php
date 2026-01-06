<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'article';

    protected $fillable = [
        'judul',
        'konten',
        'tipe_artikel',
        'image',
        'meta_description',
    ];

    
}
