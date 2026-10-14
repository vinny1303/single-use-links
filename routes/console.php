<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Link;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function() {
    // query db for all expired links
    $links = Link::where("expires_at", "<=", now())->get();
    // delete all expired links
    $links->delete();
})->everyFiveMinutes();