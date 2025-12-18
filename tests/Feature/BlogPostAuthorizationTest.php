<?php

use App\Models\BlogPost;
use App\Models\User;

test('authors cannot update other authors posts', function () {
    $author1 = User::factory()->create(['role' => 'author']);
    $author2 = User::factory()->create(['role' => 'author']);
    $post = BlogPost::factory()->create(['user_id' => $author2->id]);

    $response = $this->actingAs($author1)->put(route('posts.update', $post), [
        'title' => 'Hacked Title',
        'content' => 'Hacked content',
    ]);

    $response->assertForbidden();
});

test('authors cannot delete other authors posts', function () {
    $author1 = User::factory()->create(['role' => 'author']);
    $author2 = User::factory()->create(['role' => 'author']);
    $post = BlogPost::factory()->create(['user_id' => $author2->id]);

    $response = $this->actingAs($author1)->delete(route('posts.destroy', $post));

    $response->assertForbidden();
});

test('admins can update any post', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $author = User::factory()->create(['role' => 'author']);
    $post = BlogPost::factory()->create(['user_id' => $author->id]);

    $response = $this->actingAs($admin)->put(route('posts.update', $post), [
        'title' => 'Admin Updated Title',
        'content' => 'Admin updated content',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('blog_posts', [
        'id' => $post->id,
        'title' => 'Admin Updated Title',
    ]);
});

test('admins can delete any post', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $author = User::factory()->create(['role' => 'author']);
    $post = BlogPost::factory()->create(['user_id' => $author->id]);

    $response = $this->actingAs($admin)->delete(route('posts.destroy', $post));

    $response->assertRedirect();
    $this->assertDatabaseMissing('blog_posts', ['id' => $post->id]);
});

test('guests cannot view unpublished posts', function () {
    $post = BlogPost::factory()->unpublished()->create();

    $response = $this->get(route('posts.show', $post));

    $response->assertForbidden();
});

test('authors can view their own unpublished posts', function () {
    $author = User::factory()->create(['role' => 'author']);
    $post = BlogPost::factory()->unpublished()->create(['user_id' => $author->id]);

    $response = $this->actingAs($author)->get(route('posts.show', $post));

    $response->assertSuccessful();
});

test('admins can view any unpublished post', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $author = User::factory()->create(['role' => 'author']);
    $post = BlogPost::factory()->unpublished()->create(['user_id' => $author->id]);

    $response = $this->actingAs($admin)->get(route('posts.show', $post));

    $response->assertSuccessful();
});

test('guests cannot create posts', function () {
    $response = $this->get(route('posts.create'));

    $response->assertRedirect('/login');
});

test('guests cannot edit posts', function () {
    $post = BlogPost::factory()->create();

    $response = $this->get(route('posts.edit', $post));

    $response->assertRedirect('/login');
});

test('only admins and authors can create posts', function () {
    $regularUser = User::factory()->create(['role' => 'user']);

    $response = $this->actingAs($regularUser)->get(route('posts.create'));

    $response->assertForbidden();
});
