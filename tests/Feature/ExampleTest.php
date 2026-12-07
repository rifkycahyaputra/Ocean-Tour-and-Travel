<?php

test('the root redirects to the localized storefront', function () {
    $response = $this->get('/');

    $response->assertRedirect('/id');
});
