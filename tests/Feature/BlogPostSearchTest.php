<?php

use App\Models\BlogPost;

test('users can search posts by title', function () {
    BlogPost::factory()->published()->create(['title' => 'Laravel Tutorial']);
    BlogPost::factory()->published()->create(['title' => 'PHP Basics']);
    BlogPost::factory()->published()->create(['title' => 'JavaScript Guide']);

    $response = $this->get(route('posts.index', ['search' => 'Laravel']));

    $response->assertSuccessful();
    $response->assertSee('Laravel Tutorial');
    $response->assertDontSee('PHP Basics');
    $response->assertDontSee('JavaScript Guide');
});

test('users can search posts by content', function () {
    BlogPost::factory()->published()->create([
        'title' => 'Post 1',
        'content' => 'This post is about Laravel framework',
    ]);
    BlogPost::factory()->published()->create([
        'title' => 'Post 2',
        'content' => 'This post is about PHP programming',
    ]);

    $response = $this->get(route('posts.index', ['search' => 'Laravel']));

    $response->assertSuccessful();
    $response->assertSee('Post 1');
    $response->assertDontSee('Post 2');
});

test('search is case insensitive', function () {
    BlogPost::factory()->published()->create(['title' => 'Laravel Tutorial']);

    $response = $this->get(route('posts.index', ['search' => 'laravel']));

    $response->assertSuccessful();
    $response->assertSee('Laravel Tutorial');
});

test('empty search shows all posts', function () {
    BlogPost::factory()->published()->count(3)->create();

    $response = $this->get(route('posts.index', ['search' => '']));

    $response->assertSuccessful();
    expect($response->viewData('posts')->count())->toBe(3);
});

test('posts can be sorted by title ascending', function () {
    BlogPost::factory()->published()->create(['title' => 'Zebra Post']);
    BlogPost::factory()->published()->create(['title' => 'Alpha Post']);
    BlogPost::factory()->published()->create(['title' => 'Beta Post']);

    $response = $this->get(route('posts.index', ['sort' => 'title', 'direction' => 'asc']));

    $response->assertSuccessful();
    $posts = $response->viewData('posts');
    expect($posts->first()->title)->toBe('Alpha Post');
});

test('posts can be sorted by title descending', function () {
    BlogPost::factory()->published()->create(['title' => 'Zebra Post']);
    BlogPost::factory()->published()->create(['title' => 'Alpha Post']);
    BlogPost::factory()->published()->create(['title' => 'Beta Post']);

    $response = $this->get(route('posts.index', ['sort' => 'title', 'direction' => 'desc']));

    $response->assertSuccessful();
    $posts = $response->viewData('posts');
    expect($posts->first()->title)->toBe('Zebra Post');
});

test('posts can be sorted by created date', function () {
    $oldPost = BlogPost::factory()->published()->create(['created_at' => now()->subDays(5)]);
    $newPost = BlogPost::factory()->published()->create(['created_at' => now()]);

    $response = $this->get(route('posts.index', ['sort' => 'created_at', 'direction' => 'desc']));

    $response->assertSuccessful();
    $posts = $response->viewData('posts');
    expect($posts->first()->id)->toBe($newPost->id);
});

test('default sort is by created date descending', function () {
    $oldPost = BlogPost::factory()->published()->create(['created_at' => now()->subDays(5)]);
    $newPost = BlogPost::factory()->published()->create(['created_at' => now()]);

    $response = $this->get(route('posts.index'));

    $response->assertSuccessful();
    $posts = $response->viewData('posts');
    expect($posts->first()->id)->toBe($newPost->id);
});

test('search and sort can be combined', function () {
    BlogPost::factory()->published()->create(['title' => 'Laravel Advanced']);
    BlogPost::factory()->published()->create(['title' => 'Laravel Basics']);
    BlogPost::factory()->published()->create(['title' => 'PHP Tutorial']);

    $response = $this->get(route('posts.index', [
        'search' => 'Laravel',
        'sort' => 'title',
        'direction' => 'asc',
    ]));

    $response->assertSuccessful();
    $posts = $response->viewData('posts');
    expect($posts->count())->toBe(2);
    expect($posts->first()->title)->toBe('Laravel Advanced');
});
