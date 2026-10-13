<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;

class RevealController extends Controller
{
    public function show(Link $link) {
        return view("reveal.show", compact("link"));
    }

    public function open(Link $link) {
        return view("reveal.open", compact("link"));
    }
}
