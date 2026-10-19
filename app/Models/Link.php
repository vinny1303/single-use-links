<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Link extends Model
{
    protected $guarded = [];
    protected $casts = [
        "viewed_at" => "datetime",
        "expires_at" => "datetime",
        "password" => "hashed",
        "content" => "encrypted",
    ];
    
    protected $fillable = ["content", "label", "expires_at", "password"];

    protected static function booted(): void {

        static::creating(function (Link $link) {
            $link->token = Str::random(config("links.token_length"));
        });
    }

    public function status(): string {
        return match (true) {
            $this->viewed_at !== null => "Viewed",
            $this->isExpired() => "Expired",
            default => "Open",
        };
    }

    public function isExpired(): bool {
        return $this->expires_at->isPast();
    }

    public function isGone(): bool {
        return $this->viewed_at !== null || $this->isExpired();
    }

    public function requiresPassword(): bool {
        return $this->password !== null;
    }
}
