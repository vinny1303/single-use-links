<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
Use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view("auth.register");
    }


    public function store(Request $request)
    {
        // validate request
        $created = $request->validate([
            "name" => ["required", "string", "max:255"],
            "email" => ["required", "email", "max:255", "unique:users"],
            "password"=> ["required", Password::default()],
        ]);

        if (Auth::attempt($created)) {
            back()->withErrors([
                "email" => "Account with given email already exists",
            ]);
        }
        
        // create user in db
        $user = User::create([
            "name" => $request->name,
            "email"=> $request->email,
            "password" => Hash::make($request->password),
        ]);
     
        // log them in
        Auth::login($user);

        // redirect to home page
        return redirect("/");
    }
}
