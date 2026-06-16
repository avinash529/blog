<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Admin directory</p>
                <h1 class="mt-1 text-3xl font-black text-black">{{ $user->name }}</h1>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" data-ripple>Back to users</a>
        </div>
    </x-slot>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[340px_1fr]">
            <aside class="surface-panel p-6" data-reveal>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Profile</p>
                <h2 class="mt-3 text-3xl font-black text-black">{{ $user->name }}</h2>
                <p class="mt-2 font-semibold text-black/52">{{ $user->email }}</p>
                <span class="status-pill mt-5 {{ $user->isAdmin() ? '' : 'status-pill-muted' }}">{{ ucfirst($user->role) }}</span>

                <div class="mt-6 grid grid-cols-3 gap-3">
                    <div class="metric-card p-4">
                        <p class="text-2xl font-black">{{ $user->posts_count }}</p>
                        <p class="mt-1 text-[10px] font-black uppercase tracking-wide text-black/45">Posts</p>
                    </div>
                    <div class="metric-card p-4">
                        <p class="text-2xl font-black">{{ $user->comments_count }}</p>
                        <p class="mt-1 text-[10px] font-black uppercase tracking-wide text-black/45">Notes</p>
                    </div>
                    <div class="metric-card p-4">
                        <p class="text-2xl font-black">{{ $user->likes_count }}</p>
                        <p class="mt-1 text-[10px] font-black uppercase tracking-wide text-black/45">Likes</p>
                    </div>
                </div>
            </aside>

            <div class="surface-panel p-6" data-reveal style="--delay: .08s">
                <div class="mb-5 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Recent posts</p>
                        <h2 class="mt-2 text-3xl font-black text-black">Activity</h2>
                    </div>
                </div>

                <div class="space-y-3">
                    @forelse($user->posts as $post)
                        <a href="{{ $post->status === 'published' ? route('posts.show', ['post' => $post->slug]) : route('posts.edit', $post) }}"
                            class="block rounded-2xl border border-black/10 bg-white/60 p-4 transition hover:-translate-y-1 hover:bg-white">
                            <span class="status-pill {{ $post->status === 'published' ? '' : 'status-pill-muted' }}">{{ ucfirst($post->status) }}</span>
                            <h3 class="mt-3 text-xl font-black text-black">{{ $post->title }}</h3>
                            <p class="mt-2 text-sm font-semibold text-black/45">{{ $post->created_at?->format('M d, Y') }}</p>
                        </a>
                    @empty
                        <div class="empty-state">
                            <p class="font-black text-black">No posts from this user yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
