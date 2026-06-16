<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Admin taxonomy</p>
                <h1 class="mt-1 text-3xl font-black text-black">Edit tag</h1>
            </div>
            <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary" data-ripple>Back</a>
        </div>
    </x-slot>

    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <form action="{{ route('admin.tags.update', $tag) }}" method="POST" class="surface-panel space-y-6 p-6 sm:p-8" data-reveal>
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="field-label">Tag name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $tag->name) }}" class="field-control" placeholder="Tag name">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <button type="submit" class="btn btn-primary" data-ripple>Update tag</button>
        </form>
    </section>
</x-app-layout>
