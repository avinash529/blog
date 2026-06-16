<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Tag</p>
                <h1 class="mt-1 text-3xl font-black text-black">{{ $tag->name }}</h1>
            </div>
            <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary" data-ripple>Back</a>
        </div>
    </x-slot>

    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="surface-panel p-6" data-reveal>
            <span class="status-pill status-pill-muted">{{ $tag->posts_count }} posts</span>
            <p class="mt-5 text-lg leading-8 text-black/62">Stories connected with this signal.</p>

            <div class="mt-8 space-y-3">
                @forelse($tag->posts as $post)
                    <a href="{{ $post->status === 'published' ? route('posts.show', ['post' => $post->slug]) : route('posts.edit', $post) }}" class="block rounded-2xl border border-black/10 bg-white/60 p-4 transition hover:-translate-y-1 hover:bg-white">
                        <span class="status-pill {{ $post->status === 'published' ? '' : 'status-pill-muted' }}">{{ ucfirst($post->status) }}</span>
                        <h2 class="mt-3 text-xl font-black text-black">{{ $post->title }}</h2>
                    </a>
                @empty
                    <div class="empty-state">
                        <p class="font-black text-black">No posts use this tag yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-app-layout>
