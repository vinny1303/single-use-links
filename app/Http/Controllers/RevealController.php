<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RevealController extends Controller
{
    public function show() {
        return view("reveal.show");
    }
}
