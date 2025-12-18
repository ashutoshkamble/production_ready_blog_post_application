<?php

namespace App\Policies;

use App\Models\BlogPost;
use App\Models\User;

class BlogPostPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, BlogPost $blogPost): bool
    {
        if ($blogPost->published) {
            return true;
        }

        return $user->id === $blogPost->user_id || $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'author']);
    }

    public function update(User $user, BlogPost $blogPost): bool
    {
        return $user->role === 'admin' || $user->id === $blogPost->user_id;
    }

    public function delete(User $user, BlogPost $blogPost): bool
    {
        return $user->role === 'admin' || $user->id === $blogPost->user_id;
    }
}
