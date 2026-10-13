<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\Request;

class SessionsController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("auth.login");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate
        $validated = $request->validate([
            "email" => ["required", "string", "email", "max:255"],
            "password"=> ["required", "string", Password::default()],
        ]);

        // attempt login
        if (Auth::attempt($validated)) {
            $request->session()->regenerate();
            // redirect
            return redirect("/");
        }

        return back()->withErrors([
            "email" => "The provided credentials do not match our records"
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        Auth::logout();

        return redirect("/");
    }
}
