<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Control room</p>
                <h1 class="mt-1 text-3xl font-black text-black">Welcome, {{ auth()->user()->name }}</h1>
            </div>
            <a href="{{ route('home') }}" class="btn btn-secondary" data-ripple>Browse blog</a>
        </div>
    </x-slot>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <x-alert />

        @if(auth()->user()->isAdmin())
            <div class="grid gap-5 md:grid-cols-3">
                <div class="metric-card" data-reveal>
                    <p class="text-5xl font-black">{{ $stats['total_users'] ?? 0 }}</p>
                    <p class="mt-2 text-sm font-black uppercase tracking-[0.18em] text-black/45">Total users</p>
                </div>
                <div class="metric-card" data-reveal style="--delay: .06s">
                    <p class="text-5xl font-black">{{ $stats['total_posts'] ?? 0 }}</p>
                    <p class="mt-2 text-sm font-black uppercase tracking-[0.18em] text-black/45">Total posts</p>
                </div>
                <div class="metric-card" data-reveal style="--delay: .12s">
                    <p class="text-5xl font-black">{{ $stats['total_comments'] ?? 0 }}</p>
                    <p class="mt-2 text-sm font-black uppercase tracking-[0.18em] text-black/45">Comments</p>
                </div>
            </div>

            <div class="mt-8 grid gap-5 lg:grid-cols-3">
                <a href="{{ route('admin.users.index') }}" class="post-card p-6" data-reveal data-tilt>
                    <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">People</p>
                    <h2 class="mt-4 text-3xl font-black text-black">Manage users</h2>
                    <p class="mt-3 leading-7 text-black/58">Review readers, authors, and account activity.</p>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="post-card p-6" data-reveal data-tilt style="--delay: .06s">
                    <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Topics</p>
                    <h2 class="mt-4 text-3xl font-black text-black">Categories</h2>
                    <p class="mt-3 leading-7 text-black/58">Shape the editorial map for every post.</p>
                </a>
                <a href="{{ route('admin.tags.index') }}" class="post-card p-6" data-reveal data-tilt style="--delay: .12s">
                    <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Signals</p>
                    <h2 class="mt-4 text-3xl font-black text-black">Tags</h2>
                    <p class="mt-3 leading-7 text-black/58">Keep stories discoverable and connected.</p>
                </a>
            </div>
        @elseif(auth()->user()->isAuthor())
            <div class="grid gap-5 md:grid-cols-2">
                <div class="metric-card" data-reveal>
                    <p class="text-5xl font-black">{{ auth()->user()->posts()->where('status', 'published')->count() }}</p>
                    <p class="mt-2 text-sm font-black uppercase tracking-[0.18em] text-black/45">Published</p>
                </div>
                <div class="metric-card" data-reveal style="--delay: .06s">
                    <p class="text-5xl font-black">{{ auth()->user()->posts()->where('status', 'draft')->count() }}</p>
                    <p class="mt-2 text-sm font-black uppercase tracking-[0.18em] text-black/45">Drafts</p>
                </div>
            </div>

            <div class="surface-panel mt-8 grid gap-6 p-6 lg:grid-cols-[1fr_280px]" data-reveal style="--delay: .12s">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Next piece</p>
                    <h2 class="mt-3 text-4xl font-black leading-tight text-black">Turn the blank page into a published story.</h2>
                    <p class="mt-4 max-w-2xl leading-7 text-black/58">Open the editor, choose a category, tag the idea, and ship it with the same visual system readers see on the public side.</p>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('posts.create') }}" class="btn btn-primary w-full" data-ripple>Write new post</a>
                </div>
            </div>
        @else
            <div class="grid gap-5 md:grid-cols-2">
                <div class="metric-card" data-reveal>
                    <p class="text-5xl font-black">{{ auth()->user()->comments()->count() }}</p>
                    <p class="mt-2 text-sm font-black uppercase tracking-[0.18em] text-black/45">My comments</p>
                </div>
                <div class="metric-card" data-reveal style="--delay: .06s">
                    <p class="text-5xl font-black">{{ auth()->user()->likes()->count() }}</p>
                    <p class="mt-2 text-sm font-black uppercase tracking-[0.18em] text-black/45">Liked posts</p>
                </div>
            </div>

            <div class="surface-panel mt-8 p-6" data-reveal style="--delay: .12s">
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Reading room</p>
                <h2 class="mt-3 text-4xl font-black leading-tight text-black">Pick up the latest conversations.</h2>
                <p class="mt-4 max-w-2xl leading-7 text-black/58">Follow new posts, like the pieces that land, and add thoughtful notes for authors.</p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-6" data-ripple>Browse posts</a>
            </div>
        @endif
    </section>
</x-app-layout>
