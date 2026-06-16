<x-app-layout>
    <section class="hero-stage">
        <div class="hero-visual"></div>

        <div class="mx-auto grid max-w-7xl gap-10 px-4 pb-20 pt-24 sm:px-6 lg:grid-cols-[1fr_380px] lg:px-8 lg:pt-32">
            <div class="flex max-w-4xl flex-col items-start justify-center">
                <p class="eyebrow mb-6" data-reveal>Fresh publishing space</p>
                <h1 class="display-title" data-reveal style="--delay: .08s">Modern Blog</h1>
                <p class="lead-copy mt-7 max-w-2xl" data-reveal style="--delay: .16s">
                    Discover sharp essays, field notes, and community conversations in a reading experience built with motion, depth, and focus.
                </p>

                <div class="mt-9 flex flex-wrap gap-3" data-reveal style="--delay: .24s">
                    <a href="#latest" class="btn btn-coral" data-ripple>Start reading</a>
                    @auth
                        @if(auth()->user()->isAuthor() || auth()->user()->isAdmin())
                            <a href="{{ route('posts.create') }}" class="btn btn-secondary" data-ripple>Write a post</a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn btn-secondary" data-ripple>Join the community</a>
                    @endauth
                </div>
            </div>

            <aside class="surface-panel-dark self-end p-5 text-white" data-reveal data-tilt style="--delay: .32s">
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <p class="text-3xl font-black">{{ $posts->total() }}</p>
                        <p class="mt-1 text-xs font-bold uppercase tracking-wide text-white/55">Posts</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black">{{ $categories->count() }}</p>
                        <p class="mt-1 text-xs font-bold uppercase tracking-wide text-white/55">Topics</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black">{{ $popularPosts->sum('likes_count') }}</p>
                        <p class="mt-1 text-xs font-bold uppercase tracking-wide text-white/55">Likes</p>
                    </div>
                </div>
                @if($featured)
                    <div class="mt-5 border-t border-white/15 pt-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-cyan-200">Featured</p>
                        <a href="{{ route('posts.show', ['post' => $featured->slug]) }}" class="mt-2 block text-xl font-black leading-tight transition hover:text-cyan-100">
                            {{ $featured->title }}
                        </a>
                        <p class="mt-3 text-sm leading-6 text-white/64">
                            {{ \Illuminate\Support\Str::limit(strip_tags($featured->body), 110) }}
                        </p>
                    </div>
                @endif
            </aside>
        </div>
    </section>

    <section id="latest" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="mb-8 grid gap-6 lg:grid-cols-[1fr_380px] lg:items-end">
            <div data-reveal>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Latest dispatches</p>
                <h2 class="section-title mt-3">Read what is moving now.</h2>
            </div>

            <form method="GET" action="{{ route('home') }}" class="surface-panel p-3" data-reveal style="--delay: .08s">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div class="flex gap-2">
                    <input type="search" name="search" value="{{ request('search') }}" class="field-control" placeholder="Search stories">
                    <button type="submit" class="btn btn-primary shrink-0" data-ripple>Search</button>
                </div>
            </form>
        </div>

        <div class="mb-8 flex flex-wrap gap-2" data-reveal style="--delay: .12s">
            <a href="{{ route('home', request()->except('category', 'page')) }}" class="chip {{ request('category') ? '' : 'chip-active' }}">
                All topics
            </a>
            @foreach($categories as $category)
                <a href="{{ route('home', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
                    class="chip {{ request('category') === $category->slug ? 'chip-active' : '' }}">
                    {{ $category->name }}
                    <span class="rounded-full bg-black/5 px-2 py-0.5 text-xs">{{ $category->posts_count }}</span>
                </a>
            @endforeach
        </div>

        @if($posts->count())
            <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
                <div class="grid gap-6 sm:grid-cols-2">
                    @foreach($posts as $post)
                        <article class="post-card" data-reveal data-tilt style="--delay: {{ min($loop->index * .04, .28) }}s">
                            <a href="{{ route('posts.show', ['post' => $post->slug]) }}" class="block">
                                @if($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="h-56 w-full object-cover">
                                @else
                                    <div class="image-fallback"></div>
                                @endif
                            </a>
                            <div class="relative p-5">
                                <div class="mb-4 flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wide text-black/45">
                                    <span class="status-pill">{{ $post->category?->name ?? 'General' }}</span>
                                    <span>{{ $post->created_at?->format('M d, Y') }}</span>
                                </div>
                                <a href="{{ route('posts.show', ['post' => $post->slug]) }}" class="block text-2xl font-black leading-tight text-black transition hover:text-cyan-700">
                                    {{ $post->title }}
                                </a>
                                <p class="mt-4 text-sm leading-7 text-black/62">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($post->body), 140) }}
                                </p>
                                <div class="mt-5 flex items-center justify-between border-t border-black/10 pt-4 text-sm font-bold text-black/52">
                                    <span>{{ $post->user?->name ?? 'Editorial' }}</span>
                                    <span>{{ $post->comments_count }} comments · {{ $post->likes_count }} likes</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <aside class="space-y-4">
                    <div class="surface-panel p-5" data-reveal style="--delay: .18s">
                        <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Popular</p>
                        <div class="mt-4 space-y-4">
                            @forelse($popularPosts as $popular)
                                <a href="{{ route('posts.show', ['post' => $popular->slug]) }}" class="block rounded-2xl border border-black/10 bg-white/60 p-4 transition hover:-translate-y-1 hover:bg-white">
                                    <span class="text-xs font-bold uppercase tracking-wide text-orange-600">{{ $popular->likes_count }} likes</span>
                                    <span class="mt-1 block font-black leading-tight text-black">{{ $popular->title }}</span>
                                    <span class="mt-2 block text-xs font-semibold text-black/45">{{ $popular->category?->name ?? 'General' }}</span>
                                </a>
                            @empty
                                <p class="text-sm leading-6 text-black/56">Popular posts will appear as readers start liking stories.</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </div>

            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @else
            <div class="empty-state" data-reveal>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">No stories yet</p>
                <h3 class="mt-3 text-3xl font-black text-black">The stage is ready.</h3>
                <p class="mx-auto mt-3 max-w-xl text-black/60">Publish your first post and this page will fill with animated cards, categories, and reader activity.</p>
                @auth
                    @if(auth()->user()->isAuthor() || auth()->user()->isAdmin())
                        <a href="{{ route('posts.create') }}" class="btn btn-primary mt-6" data-ripple>Write the first post</a>
                    @endif
                @endauth
            </div>
        @endif
    </section>
</x-app-layout>
