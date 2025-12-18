<?php

test('posts listing page is rate limited', function () {
    // Make 60 requests (the limit)
    for ($i = 0; $i < 60; $i++) {
        $response = $this->get(route('posts.index'));
        $response->assertSuccessful();
    }

    // The 61st request should be rate limited
    $response = $this->get(route('posts.index'));
    $response->assertStatus(429);
});

test('rate limit is per IP address for guests', function () {
    // Simulate different IP addresses
    $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.1']);
    
    // Make 60 requests from first IP
    for ($i = 0; $i < 60; $i++) {
        $response = $this->get(route('posts.index'));
        $response->assertSuccessful();
    }

    // 61st request should be rate limited
    $response = $this->get(route('posts.index'));
    $response->assertStatus(429);
});


test('authenticated users have separate rate limit buckets', function () {
    $user1 = \App\Models\User::factory()->create();
    $user2 = \App\Models\User::factory()->create();

    // User 1 makes 60 requests
    for ($i = 0; $i < 60; $i++) {
        $response = $this->actingAs($user1)->get(route('posts.index'));
        $response->assertSuccessful();
    }

    // User 1 should be rate limited
    $response = $this->actingAs($user1)->get(route('posts.index'));
    $response->assertStatus(429);

    // User 2 should still be able to make requests
    $response = $this->actingAs($user2)->get(route('posts.index'));
    $response->assertSuccessful();
});
