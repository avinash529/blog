<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Author studio</p>
                <h1 class="mt-1 text-3xl font-black text-black">Edit post</h1>
            </div>
            <a href="{{ route('posts.show', ['post' => $post->slug]) }}" class="btn btn-secondary" data-ripple>View story</a>
        </div>
    </x-slot>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <x-alert />

        <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('posts._form', [
                'buttonText' => 'Update post',
            ])
        </form>
    </section>
</x-app-layout>
