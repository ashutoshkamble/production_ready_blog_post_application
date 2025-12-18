<?php

test('the application redirects to posts', function () {
    $response = $this->get('/');

    $response->assertRedirect('/posts');
});
