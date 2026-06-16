<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Admin taxonomy</p>
                <h1 class="mt-1 text-3xl font-black text-black">Tags</h1>
            </div>
            <a href="{{ route('admin.tags.create') }}" class="btn btn-primary" data-ripple>Add tag</a>
        </div>
    </x-slot>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <x-alert />

        <div class="surface-panel p-4 sm:p-6" data-reveal>
            <div class="table-wrap overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Posts</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tags as $tag)
                            <tr>
                                <td class="font-bold text-black/50">{{ $loop->iteration }}</td>
                                <td class="font-black text-black">{{ $tag->name }}</td>
                                <td class="font-semibold text-black/52">{{ $tag->slug }}</td>
                                <td><span class="status-pill status-pill-muted">{{ $tag->posts_count }}</span></td>
                                <td>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.tags.edit', $tag) }}" class="btn btn-secondary min-h-0 px-3 py-2 text-xs" data-ripple>Edit</a>
                                        <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" onsubmit="return confirm('Delete this tag?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger min-h-0 px-3 py-2 text-xs" data-ripple>Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <p class="font-black text-black">No tags yet.</p>
                                        <p class="mt-2 text-black/58">Create tags to connect related stories.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $tags->links() }}
            </div>
        </div>
    </section>
</x-app-layout>
