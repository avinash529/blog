<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $postsQuery = Post::published()
            ->with(['user', 'category', 'tags'])
            ->withCount(['comments', 'likes'])
            ->latest();

        if ($request->filled('search')) {
            $search = (string) $request->string('search');

            $postsQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $categorySlug = (string) $request->string('category');

            $postsQuery->whereHas('category', function ($query) use ($categorySlug) {
                $query->where('slug', $categorySlug);
            });
        }

        $featured = Post::published()
            ->with(['user', 'category'])
            ->withCount(['comments', 'likes'])
            ->latest()
            ->first();

        $posts = $postsQuery->paginate(9)->withQueryString();

        $categories = Category::withCount([
            'posts' => fn ($query) => $query->published(),
        ])
            ->orderBy('name')
            ->get();

        $popularPosts = Post::published()
            ->popular()
            ->with(['category', 'user'])
            ->withCount('comments')
            ->take(4)
            ->get();

        return view('posts.index', compact('posts', 'featured', 'categories', 'popularPosts'));
    }

    public function create()
    {
        return view('posts.create', [
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();
        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        $data['user_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['title']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post = Post::create($data);
        $post->tags()->sync($tagIds);

        return redirect()
            ->route($post->status === 'published' ? 'posts.show' : 'dashboard', $post->status === 'published' ? ['post' => $post->slug] : [])
            ->with('success', $post->status === 'published' ? 'Post published successfully.' : 'Draft saved successfully.');
    }

    public function show(Post $post)
    {
        $canPreview = auth()->check()
            && (auth()->id() === $post->user_id || auth()->user()->isAdmin());

        abort_unless($post->status === 'published' || $canPreview, 404);

        $post->load(['user', 'category', 'tags', 'comments.user'])
            ->loadCount(['comments', 'likes']);

        $relatedPosts = Post::published()
            ->whereKeyNot($post->id)
            ->when($post->category_id, fn ($query) => $query->where('category_id', $post->category_id))
            ->with(['category', 'user'])
            ->withCount(['comments', 'likes'])
            ->latest()
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }

    public function edit(Post $post)
    {
        $this->authorizePostOwner($post);

        $post->load('tags');

        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function update(PostRequest $request, Post $post)
    {
        $this->authorizePostOwner($post);

        $data = $request->validated();
        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        $data['slug'] = $this->uniqueSlug($data['title'], $post);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }

            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);
        $post->tags()->sync($tagIds);

        return redirect()
            ->route($post->status === 'published' ? 'posts.show' : 'dashboard', $post->status === 'published' ? ['post' => $post->slug] : [])
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        $this->authorizePostOwner($post);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('dashboard')->with('success', 'Post deleted successfully.');
    }

    private function uniqueSlug(string $title, ?Post $ignore = null): string
    {
        $slug = Str::slug($title);
        $baseSlug = $slug;
        $counter = 2;

        while (Post::where('slug', $slug)
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->id))
            ->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function authorizePostOwner(Post $post): void
    {
        abort_unless(
            auth()->check() && (auth()->id() === $post->user_id || auth()->user()->isAdmin()),
            403
        );
    }
}
