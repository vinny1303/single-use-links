<?php

test('returns a successful response', function () {
    $response = $this->get(route('links.index'));

    $response->assertOk();
});
