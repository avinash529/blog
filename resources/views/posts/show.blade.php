<x-app-layout>
    <article>
        <header class="relative overflow-hidden bg-[#111315] text-white">
            <div class="absolute inset-0">
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover opacity-[0.42]">
                @else
                    <img src="{{ asset('images/blog-hero.png') }}" alt="" class="h-full w-full object-cover opacity-[0.42]">
                @endif
                <div class="absolute inset-0 bg-gradient-to-r from-[#111315] via-[#111315]/78 to-[#111315]/18"></div>
            </div>

            <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
                <div class="max-w-4xl">
                    <p class="eyebrow mb-6" data-reveal>{{ $post->category?->name ?? 'Story' }}</p>
                    <h1 class="text-5xl font-black leading-none sm:text-6xl lg:text-7xl" data-reveal style="--delay: .08s">
                        {{ $post->title }}
                    </h1>
                    <div class="mt-7 flex flex-wrap items-center gap-3 text-sm font-bold text-white/70" data-reveal style="--delay: .16s">
                        <span>{{ $post->user?->name ?? 'Editorial' }}</span>
                        <span class="h-1 w-1 rounded-full bg-white/40"></span>
                        <span>{{ $post->created_at?->format('M d, Y') }}</span>
                        <span class="h-1 w-1 rounded-full bg-white/40"></span>
                        <span>{{ ceil(str_word_count(strip_tags($post->body)) / 220) }} min read</span>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3" data-reveal style="--delay: .24s">
                        @auth
                            <form action="{{ route('posts.like', $post) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-coral" data-ripple>
                                    {{ $post->likes_count }} likes
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-coral" data-ripple>{{ $post->likes_count }} likes</a>
                        @endauth

                        @auth
                            @if(auth()->id() === $post->user_id || auth()->user()->isAdmin())
                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-secondary" data-ripple>Edit post</a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <section class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-[minmax(0,1fr)_340px] lg:px-8">
            <div class="surface-panel p-6 sm:p-9" data-reveal>
                <div class="article-body whitespace-pre-line">
                    {{ $post->body }}
                </div>

                @if($post->tags->count())
                    <div class="mt-10 flex flex-wrap gap-2 border-t border-black/10 pt-6">
                        @foreach($post->tags as $tag)
                            <span class="chip">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="space-y-5">
                <div class="surface-panel p-5" data-reveal style="--delay: .08s">
                    <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Author</p>
                    <h2 class="mt-3 text-2xl font-black text-black">{{ $post->user?->name ?? 'Editorial' }}</h2>
                    <p class="mt-3 text-sm leading-6 text-black/58">
                        Writing from the pulse of the community, one carefully shaped post at a time.
                    </p>
                </div>

                <div class="surface-panel p-5" data-reveal style="--delay: .14s">
                    <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Signals</p>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="metric-card">
                            <p class="text-3xl font-black">{{ $post->comments_count }}</p>
                            <p class="mt-1 text-xs font-bold uppercase tracking-wide text-black/45">Comments</p>
                        </div>
                        <div class="metric-card">
                            <p class="text-3xl font-black">{{ $post->likes_count }}</p>
                            <p class="mt-1 text-xs font-bold uppercase tracking-wide text-black/45">Likes</p>
                        </div>
                    </div>
                </div>
            </aside>
        </section>

        <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_340px]">
                <div class="surface-panel p-6 sm:p-8" data-reveal>
                    <div class="mb-6 flex items-end justify-between gap-4">
                        <div>
                            <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Conversation</p>
                            <h2 class="mt-2 text-3xl font-black text-black">Reader notes</h2>
                        </div>
                        <span class="status-pill status-pill-muted">{{ $post->comments_count }}</span>
                    </div>

                    <x-alert />

                    @auth
                        <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-8">
                            @csrf
                            <label for="body" class="field-label">Add a comment</label>
                            <textarea id="body" name="body" rows="4" class="field-control" placeholder="Share a thoughtful response">{{ old('body') }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-2" />
                            <button type="submit" class="btn btn-primary mt-4" data-ripple>Post comment</button>
                        </form>
                    @else
                        <div class="empty-state mb-8">
                            <p class="font-bold text-black/62">Log in to add your voice to this discussion.</p>
                            <a href="{{ route('login') }}" class="btn btn-primary mt-5" data-ripple>Log in</a>
                        </div>
                    @endauth

                    <div class="space-y-4">
                        @forelse($post->comments->sortByDesc('created_at') as $comment)
                            <div class="rounded-2xl border border-black/10 bg-white/60 p-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-black text-black">{{ $comment->user?->name ?? 'Reader' }}</p>
                                        <p class="mt-1 text-xs font-bold uppercase tracking-wide text-black/42">{{ $comment->created_at?->diffForHumans() }}</p>
                                    </div>

                                    @auth
                                        @if(auth()->id() === $comment->user_id || auth()->user()->isAdmin() || auth()->id() === $post->user_id)
                                            <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-ghost min-h-0 px-3 py-2 text-xs" data-ripple>Delete</button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                                <p class="mt-3 leading-7 text-black/66">{{ $comment->body }}</p>
                            </div>
                        @empty
                            <p class="rounded-2xl border border-dashed border-black/15 p-6 text-center font-semibold text-black/52">
                                No comments yet. The first note gets the best seat.
                            </p>
                        @endforelse
                    </div>
                </div>

                <aside class="surface-panel h-fit p-5" data-reveal style="--delay: .1s">
                    <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Related</p>
                    <div class="mt-4 space-y-4">
                        @forelse($relatedPosts as $related)
                            <a href="{{ route('posts.show', ['post' => $related->slug]) }}" class="block rounded-2xl border border-black/10 bg-white/60 p-4 transition hover:-translate-y-1 hover:bg-white">
                                <span class="text-xs font-bold uppercase tracking-wide text-orange-600">{{ $related->category?->name ?? 'General' }}</span>
                                <span class="mt-1 block font-black leading-tight text-black">{{ $related->title }}</span>
                                <span class="mt-2 block text-xs font-semibold text-black/45">{{ $related->comments_count }} comments · {{ $related->likes_count }} likes</span>
                            </a>
                        @empty
                            <p class="text-sm leading-6 text-black/56">Related stories will appear here once more posts are published.</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        </section>
    </article>
</x-app-layout>
