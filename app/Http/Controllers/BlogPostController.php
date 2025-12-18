<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlogPostRequest;
use App\Http\Requests\UpdateBlogPostRequest;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::query()->with('user');

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            $sortField = $request->get('sort');
            $sortDirection = $request->get('direction', 'asc');

            if (in_array($sortField, ['title', 'created_at', 'updated_at'])) {
                $query->orderBy($sortField, $sortDirection);
            }
        } else {
            $query->latest();
        }

        if (!auth()->check()) {
            $query->where('published', true);
        } elseif (auth()->user()->role === 'author') {
            $query->where(function ($q) {
                $q->where('published', true)
                    ->orWhere('user_id', auth()->id());
            });
        }

        $posts = $query->paginate(10)->withQueryString();

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        Gate::authorize('create', BlogPost::class);

        return view('posts.create');
    }

    public function store(StoreBlogPostRequest $request)
    {
        Gate::authorize('create', BlogPost::class);

        $post = BlogPost::create([
            'title' => $request->title,
            'content' => $request->content,
            'published' => $request->boolean('published', false),
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('posts.show', $post)->with('success', 'Post created successfully!');
    }

    public function show(BlogPost $post)
    {
        Gate::authorize('view', $post);

        $post->load('user');

        return view('posts.show', compact('post'));
    }

    public function edit(BlogPost $post)
    {
        Gate::authorize('update', $post);

        return view('posts.edit', compact('post'));
    }

    public function update(UpdateBlogPostRequest $request, BlogPost $post)
    {
        Gate::authorize('update', $post);

        $post->update($request->validated());

        return redirect()->route('posts.show', $post)->with('success', 'Post updated successfully!');
    }

    public function destroy(BlogPost $post)
    {
        Gate::authorize('delete', $post);

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }
}
