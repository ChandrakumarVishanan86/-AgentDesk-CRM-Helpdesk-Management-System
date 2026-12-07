<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Business extends Model
{
    protected $guarded = [];

    protected $casts = [
        'starter_prompts' => 'array',
        'public_enabled' => 'boolean',
    ];

    public static function makeSlug(string $name): string
    {
        return Str::slug($name) . '-' . Str::lower(Str::random(4));
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function knowledgeItems()
    {
        return $this->hasMany(KnowledgeItem::class);
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function getChatUrlAttribute(): string
    {
        return url('/a/' . $this->slug);
    }
}
