<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClickLog extends Model
{
    protected $table = 'click_logs';

    protected $fillable = [
        'button_key',
        'page',
        'user_id',
        'session_id',
        'ip_address',
        'user_agent',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public $timestamps = false; // karena created_at already useCurrent tanpa updated_at
}
