<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-black/45">Admin directory</p>
                <h1 class="mt-1 text-3xl font-black text-black">Users</h1>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary" data-ripple>Dashboard</a>
        </div>
    </x-slot>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <x-alert />

        <div class="surface-panel p-4 sm:p-6" data-reveal>
            <div class="table-wrap overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Posts</th>
                            <th>Comments</th>
                            <th>Likes</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <div class="font-black text-black">{{ $user->name }}</div>
                                    <div class="text-sm font-semibold text-black/45">{{ $user->email }}</div>
                                </td>
                                <td><span class="status-pill {{ $user->isAdmin() ? '' : 'status-pill-muted' }}">{{ ucfirst($user->role) }}</span></td>
                                <td class="font-bold text-black/60">{{ $user->posts_count }}</td>
                                <td class="font-bold text-black/60">{{ $user->comments_count }}</td>
                                <td class="font-bold text-black/60">{{ $user->likes_count }}</td>
                                <td class="font-semibold text-black/52">{{ $user->created_at?->format('M d, Y') }}</td>
                                <td>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-secondary min-h-0 px-3 py-2 text-xs" data-ripple>View</a>
                                        @unless($user->isAdmin())
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger min-h-0 px-3 py-2 text-xs" data-ripple>Delete</button>
                                            </form>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <p class="font-black text-black">No users found.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $users->links() }}
            </div>
        </div>
    </section>
</x-app-layout>
