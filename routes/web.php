<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RevealController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\LinkController;



Route::middleware("auth")->group(function () {
    // links
    Route::resource("/links", LinkController::class)
        ->only(["index", "create", "store", "show", "destroy"]);
    
    // reveal
    Route::get("/s/{link:token}", [RevealController::class, "show"])->name("reveal.show");
    Route::post("/s/{link:token}", [RevealController::class, "open"])->name("reveal.open")
        ->middleware("throttle:5,1");

    // login
    Route::delete("/logout", [SessionsController::class, "destroy"]);
});


Route::middleware("guest")->group(function () {
    Route::get("/register", [RegisteredUserController::class, "create"]);
    Route::post("/register", [RegisteredUserController::class, "store"]);
    
    Route::get("/login", [SessionsController::class, "create"])->name("login");
    Route::post("/login", [SessionsController::class, "store"]);
});

Route::get("/", function() {
    return view("welcome");
});