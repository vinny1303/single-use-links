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
            $link->token = Str::random(32);
        });
    }

    public function isGone() {
        return $this->viewed_at !== null ||
            $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function requiresPassword() {
        return $this->password !== null;
    }
}
