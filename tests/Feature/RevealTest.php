<?php

use App\Models\Link;
use App\Models\User;

test('a link can only be opened once', function () {
    
    $link = Link::create([
        "content" => "flowerpower",
        "expires_at" => now()->addHour(),
    ]);

    $this->post(route("reveal.open", $link->token))
        ->assertOk()
        ->assertSee("flowerpower");
        $response = $this->post(route('reveal.open', $link->token));

    $this->post(route("reveal.open", $link->token))
        ->assertStatus(410)
        ->assertDontSee("flowerpower")
        ->assertSee("⚠️ Seems like this secret has already been viewed, or it has expired");
});
