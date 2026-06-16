<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Admin taxonomy</p>
                <h1 class="mt-1 text-3xl font-black text-black">Edit category</h1>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary" data-ripple>Back</a>
        </div>
    </x-slot>

    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="surface-panel space-y-6 p-6 sm:p-8" data-reveal>
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="field-label">Category name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" class="field-control" placeholder="Category name">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <label for="description" class="field-label">Description</label>
                <textarea id="description" name="description" rows="4" class="field-control" placeholder="A short editorial note for this category">{{ old('description', $category->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <button type="submit" class="btn btn-primary" data-ripple>Update category</button>
        </form>
    </section>
</x-app-layout>
