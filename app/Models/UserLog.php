<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'route',
        'model_type',
        'model_id',
        'metadata',
        'ip',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    // existing migrations provide created_at; we keep timestamps disabled
    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
