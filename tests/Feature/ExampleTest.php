<?php

test('the application redirects to the Solo1 landing page', function () {
    $response = $this->get('/');

    $response->assertRedirect('/lp/solo1');
});
