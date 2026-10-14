<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Link extends Model
{
    protected $guarded = [];
    protected $fillable = ["content", "label"];

    protected static function booted(): void {

        static::creating(function (Link $link) {
            $link->token = Str::random(32);
        });
    }

    public function isGone() {
        return $this->viewed_at !== null;
    }
}
