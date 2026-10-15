<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LinkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $links = Link::all();
        return view("links.index", compact("links"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("links.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "label" => ["nullable", "string", "max:255"],
            "content" => ["required", "string"],
            "expires_in" => ["required", "in:1,24,168"],
            "password" => ["nullable", "string", "min:8"],
        ]);
        
        $expires_at = now()->addHours((int)$validated["expires_in"]);

        $link = Link::create([
            "label"=> $validated["label"],
            "content"=> $validated["content"],
            "expires_at" => $expires_at,
            "password" => $validated["password"],
        ]);

        return redirect()->route("links.show", $link);
    }

    /**
     * Display the specified resource.
     */
    public function show(Link $link)
    {
        return view("links.show", compact("link"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Link $link)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Link $link)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Link $link)
    {
        //
    }
}
