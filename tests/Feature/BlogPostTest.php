<?php

use App\Models\BlogPost;
use App\Models\User;

test('anyone can view published posts', function () {
    $post = BlogPost::factory()->published()->create();

    $response = $this->get(route('posts.index'));

    $response->assertSuccessful();
    $response->assertSee($post->title);
});

test('guests cannot view unpublished posts', function () {
    $post = BlogPost::factory()->unpublished()->create();

    $response = $this->get(route('posts.index'));

    $response->assertSuccessful();
    $response->assertDontSee($post->title);
});

test('authenticated authors can view their own unpublished posts', function () {
    $user = User::factory()->create(['role' => 'author']);
    $post = BlogPost::factory()->unpublished()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->get(route('posts.index'));

    $response->assertSuccessful();
    $response->assertSee($post->title);
});

test('admins can view all posts including unpublished', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $post = BlogPost::factory()->unpublished()->create();

    $response = $this->actingAs($admin)->get(route('posts.index'));

    $response->assertSuccessful();
    $response->assertSee($post->title);
});

test('authors can create posts', function () {
    $user = User::factory()->create(['role' => 'author']);

    $response = $this->actingAs($user)->get(route('posts.create'));

    $response->assertSuccessful();
});

test('authors can store posts', function () {
    $user = User::factory()->create(['role' => 'author']);

    $response = $this->actingAs($user)->post(route('posts.store'), [
        'title' => 'Test Post',
        'content' => 'This is test content',
        'published' => true,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('blog_posts', [
        'title' => 'Test Post',
        'user_id' => $user->id,
    ]);
});

test('authors can update their own posts', function () {
    $user = User::factory()->create(['role' => 'author']);
    $post = BlogPost::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->put(route('posts.update', $post), [
        'title' => 'Updated Title',
        'content' => 'Updated content',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('blog_posts', [
        'id' => $post->id,
        'title' => 'Updated Title',
    ]);
});

test('authors can delete their own posts', function () {
    $user = User::factory()->create(['role' => 'author']);
    $post = BlogPost::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->delete(route('posts.destroy', $post));

    $response->assertRedirect();
    $this->assertDatabaseMissing('blog_posts', ['id' => $post->id]);
});

test('guests cannot create posts', function () {
    $response = $this->get(route('posts.create'));

    $response->assertRedirect('/login');
});

test('guests cannot store posts', function () {
    $response = $this->post(route('posts.store'), [
        'title' => 'Test Post',
        'content' => 'This is test content',
    ]);

    $response->assertRedirect('/login');
});
