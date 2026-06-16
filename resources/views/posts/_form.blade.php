@php
    $selectedTags = collect(old('tags', isset($post) ? $post->tags->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
@endphp

<div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
    <div class="surface-panel space-y-6 p-6 sm:p-8" data-reveal>
        <div>
            <label for="title" class="field-label">Title</label>
            <input id="title" type="text" name="title" value="{{ old('title', $post->title ?? '') }}" class="field-control text-lg font-bold" placeholder="Give the story a headline">
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        <div>
            <label for="body" class="field-label">Body</label>
            <textarea id="body" name="body" rows="15" class="field-control font-medium leading-8" placeholder="Write the piece...">{{ old('body', $post->body ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('body')" class="mt-2" />
        </div>

        <div>
            <label for="image" class="field-label">Cover image</label>
            <input id="image" type="file" name="image" accept="image/*" class="field-control">
            <x-input-error :messages="$errors->get('image')" class="mt-2" />

            @if(! empty($post?->image))
                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="mt-4 h-52 w-full rounded-2xl object-cover">
            @endif
        </div>
    </div>

    <aside class="space-y-5">
        <div class="surface-panel p-5" data-reveal style="--delay: .08s">
            <label for="category_id" class="field-label">Category</label>
            <select id="category_id" name="category_id" class="field-control">
                <option value="">Choose a topic</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $post->category_id ?? 0) === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
        </div>

        <div class="surface-panel p-5" data-reveal style="--delay: .12s">
            <p class="field-label">Tags</p>
            <div class="flex flex-wrap gap-2">
                @forelse($tags as $tag)
                    <label class="chip cursor-pointer">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="sr-only peer" @checked(in_array($tag->id, $selectedTags, true))>
                        <span class="peer-checked:text-cyan-700">{{ $tag->name }}</span>
                    </label>
                @empty
                    <p class="text-sm leading-6 text-black/56">Create tags from the admin area to organize stories.</p>
                @endforelse
            </div>
            <x-input-error :messages="$errors->get('tags')" class="mt-2" />
        </div>

        <div class="surface-panel p-5" data-reveal style="--delay: .16s">
            <label for="status" class="field-label">Status</label>
            <select id="status" name="status" class="field-control">
                <option value="draft" @selected(old('status', $post->status ?? 'draft') === 'draft')>Draft</option>
                <option value="published" @selected(old('status', $post->status ?? 'draft') === 'published')>Published</option>
            </select>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />

            <div class="mt-5 flex flex-col gap-3">
                <button type="submit" class="btn btn-primary w-full" data-ripple>{{ $buttonText }}</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary w-full" data-ripple>Cancel</a>
            </div>
        </div>
    </aside>
</div>
