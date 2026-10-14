<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;

class RevealController extends Controller
{
    public function show(Link $link) 
    {
        if ($link->isGone()) {
            return response()->view("reveal.gone", [], 401);
        }

        return view("reveal.show", compact("link"));
    }

    public function open(Link $link) 
    {
        $content = $link->content;
        $updated = Link::whereKey($link->id)        // returns 0 if no rows where changed
            ->whereNull('viewed_at')                // so viewed_at was already set, content was already deleted
            ->update(['viewed_at' => now(), 'content' => null]);

        if ($updated === 0) {                       // if $updated is 0 then content is gone
            return response()->view("reveal.gone", [], 401);
        }
        
        return view("reveal.open", compact("content"));
    }
}
