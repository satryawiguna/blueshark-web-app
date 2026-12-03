<?php

test('the application redirects to the solo1 landing page', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('lp.solo1'));
});
