<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;
use Illuminate\Support\Facades\Hash;

class RevealController extends Controller
{
    public function show(Link $link) 
    {
        if ($link->isGone()) {
            return response()->view("reveal.gone", [], 401);
        }

        return view("reveal.show", compact("link"));
    }

    public function open(Link $link, Request $request)
    {
        // if link is gone
        if ($link->isGone()) {
            return response()->view('reveal.gone', [], 410);
        }

        // if needs password AND wrong password return errors
        if ($link->requiresPassword()
            && ! Hash::check((string) $request->input('password'), $link->password)) {
            return back()->withErrors(['password' => 'Wrong password.']);
        }

        $content = $link->content;

        $updated = Link::whereKey($link->id)
            ->whereNull('viewed_at')                  // not opened yet
            ->where('expires_at', '>', now())         // not expired yet
            ->update(['viewed_at' => now(), 'content' => null]);

        // updated is 0 if nothing was changed eg. was already expired or already opened
        if ($updated === 0) {                         // someone else was faster, or it just expired
            return response()->view('reveal.gone', [], 410);
        }

        return response()->view("reveal.open", compact("content"))
            ->header("Cache-Control", "no-store");
    }
}
