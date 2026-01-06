<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    

    protected $fillable = [
        'image_project',
        'nama_project',
        'deskripsi',
        'tipe_project',
        'link_project',
        'view',
        'tech',
    ];
    
}
