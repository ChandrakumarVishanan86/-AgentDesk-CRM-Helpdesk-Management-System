<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $guarded = [];

    protected $casts = [
        'unresolved' => 'boolean',
        'last_message_at' => 'datetime',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function getLabelAttribute(): string
    {
        return $this->visitor_name
            ?: ($this->visitor_email ?: 'Visitor ' . strtoupper(substr($this->public_id, 0, 4)));
    }

    public function firstVisitorMessage(): ?string
    {
        return $this->messages()->where('role', 'visitor')->orderBy('id')->value('body');
    }
}
