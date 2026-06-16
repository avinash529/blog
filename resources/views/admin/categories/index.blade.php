<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Admin taxonomy</p>
                <h1 class="mt-1 text-3xl font-black text-black">Categories</h1>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary" data-ripple>Add category</a>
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
                            <th>Description</th>
                            <th>Posts</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="font-bold text-black/50">{{ $loop->iteration }}</td>
                                <td class="font-black text-black">{{ $category->name }}</td>
                                <td class="font-semibold text-black/52">{{ $category->slug }}</td>
                                <td class="max-w-md text-black/58">{{ $category->description ?? '-' }}</td>
                                <td><span class="status-pill status-pill-muted">{{ $category->posts_count }}</span></td>
                                <td>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-secondary min-h-0 px-3 py-2 text-xs" data-ripple>Edit</a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger min-h-0 px-3 py-2 text-xs" data-ripple>Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <p class="font-black text-black">No categories yet.</p>
                                        <p class="mt-2 text-black/58">Create a category to organize published posts.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $categories->links() }}
            </div>
        </div>
    </section>
</x-app-layout>
