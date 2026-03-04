<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogPublicController extends Controller
{
    public function index(Request $request): View
    {
        $query = BlogPost::published()
            ->with(['author', 'translations']);

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($search = $request->input('search')) {
            $query->whereHas('translations', fn ($q) =>
                $q->where('title', 'like', "%{$search}%")
            );
        }

        $posts = $query->latest('published_at')->paginate(9)->withQueryString();

        $categories = BlogPost::published()->distinct()->pluck('category')->filter()->sort()->values();

        // Featured post (most viewed or latest)
        $featured = BlogPost::published()->with(['author', 'translations'])
            ->orderByDesc('views')->first();

        return view('blog.index', compact('posts', 'categories', 'featured'));
    }

    public function show(string $slug): View
    {
        $post = BlogPost::published()
            ->where('slug', $slug)
            ->with(['author', 'translations'])
            ->firstOrFail();

        $post->increment('views');

        $related = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->where('category', $post->category)
            ->with(['author', 'translations'])
            ->latest('published_at')
            ->limit(3)->get();

        return view('blog.show', compact('post', 'related'));
    }
}
