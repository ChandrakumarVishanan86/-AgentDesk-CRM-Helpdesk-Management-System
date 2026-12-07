<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $guarded = [];

    protected $casts = [
        'trace' => 'array',
        'sources' => 'array',
        'confidence' => 'float',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }
}
