<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogPostTranslation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = BlogPost::with(['author', 'translations']);

        if ($search = $request->input('search')) {
            $query->whereHas('translations', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $posts = $query->latest()->paginate(20)->withQueryString();

        $categories = BlogPost::distinct()->pluck('category')->filter()->sort()->values();

        return view('admin.blog.index', compact('posts', 'categories'));
    }

    public function create(): View
    {
        return view('admin.blog.form', ['post' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'slug'                        => ['required', 'string', 'max:255', 'unique:blog_posts,slug'],
            'category'                    => ['nullable', 'string', 'max:100'],
            'status'                      => ['required', 'in:draft,published'],
            'published_at'               => ['nullable', 'date'],
            'translations'               => ['required', 'array'],
            'translations.*.title'        => ['nullable', 'string', 'max:255'],
            'translations.*.excerpt'      => ['nullable', 'string'],
            'translations.*.content'      => ['nullable', 'string'],
            'translations.*.meta_title'   => ['nullable', 'string', 'max:255'],
            'translations.*.meta_description' => ['nullable', 'string', 'max:500'],
        ]);

        $post = BlogPost::create([
            'slug'         => $data['slug'],
            'author_id'    => auth()->id(),
            'category'     => $data['category'] ?? null,
            'status'       => $data['status'],
            'published_at' => $data['status'] === 'published'
                ? ($data['published_at'] ?? now())
                : null,
        ]);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('blog', 'public');
            $post->update(['thumbnail' => $path]);
        }

        $this->saveTranslations($post, $data['translations']);

        return redirect()->route('admin.blog.edit', $post)
            ->with('success', 'Статья успешно создана.');
    }

    public function edit(BlogPost $blog): View
    {
        $blog->load('translations');

        return view('admin.blog.form', ['post' => $blog]);
    }

    public function update(Request $request, BlogPost $blog): RedirectResponse
    {
        $data = $request->validate([
            'slug'                        => ['required', 'string', 'max:255', 'unique:blog_posts,slug,' . $blog->id],
            'category'                    => ['nullable', 'string', 'max:100'],
            'status'                      => ['required', 'in:draft,published'],
            'published_at'               => ['nullable', 'date'],
            'translations'               => ['required', 'array'],
            'translations.*.title'        => ['nullable', 'string', 'max:255'],
            'translations.*.excerpt'      => ['nullable', 'string'],
            'translations.*.content'      => ['nullable', 'string'],
            'translations.*.meta_title'   => ['nullable', 'string', 'max:255'],
            'translations.*.meta_description' => ['nullable', 'string', 'max:500'],
        ]);

        $blog->update([
            'slug'         => $data['slug'],
            'category'     => $data['category'] ?? null,
            'status'       => $data['status'],
            'published_at' => $data['status'] === 'published'
                ? ($data['published_at'] ?? $blog->published_at ?? now())
                : null,
        ]);

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('blog', 'public');
            $blog->update(['thumbnail' => $path]);
        }

        $this->saveTranslations($blog, $data['translations']);

        return redirect()->route('admin.blog.edit', $blog)
            ->with('success', 'Статья успешно обновлена.');
    }

    public function destroy(BlogPost $blog): RedirectResponse
    {
        $blog->delete();

        return redirect()->route('admin.blog.index')
            ->with('success', 'Статья удалена.');
    }

    private function saveTranslations(BlogPost $post, array $translations): void
    {
        foreach ($translations as $locale => $fields) {
            if (empty($fields['title'])) {
                $post->translations()->where('locale', $locale)->delete();
                continue;
            }

            $post->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'title'            => $fields['title'],
                    'excerpt'          => $fields['excerpt'] ?? '',
                    'content'          => $fields['content'] ?? '',
                    'meta_title'       => $fields['meta_title'] ?? null,
                    'meta_description' => $fields['meta_description'] ?? null,
                ]
            );
        }
    }
}
