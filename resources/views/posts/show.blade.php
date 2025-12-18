@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-8">
        <div class="flex justify-between items-start mb-4">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white">{{ $post->title }}</h1>
            @if(!$post->published)
                <span class="px-3 py-1 text-sm rounded bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200">
                    Draft
                </span>
            @endif
        </div>

        <div class="mb-6 text-sm text-gray-500 dark:text-gray-400">
            By <span class="font-semibold">{{ $post->user->name }}</span>
            on {{ $post->created_at->format('F d, Y') }}
            @if($post->updated_at->ne($post->created_at))
                (Updated {{ $post->updated_at->format('F d, Y') }})
            @endif
        </div>

        <div class="prose dark:prose-invert max-w-none mb-6">
            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $post->content }}</p>
        </div>

        @auth
            @if(auth()->user()->id === $post->user_id || auth()->user()->role === 'admin')
                <div class="flex gap-4 mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('posts.edit', $post) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Edit Post
                    </a>
                    <form method="POST" action="{{ route('posts.destroy', $post) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this post?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Delete Post
                        </button>
                    </form>
                </div>
            @endif
        @endauth

        <div class="mt-6">
            <a href="{{ route('posts.index') }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                ← Back to all posts
            </a>
        </div>
    </div>
</div>
@endsection

