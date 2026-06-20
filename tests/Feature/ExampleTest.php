<?php

test('the public home page is accessible to guests', function () {
    $response = $this->get('/');

    $response->assertOk();
});
