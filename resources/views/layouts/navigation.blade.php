<nav x-data="{ open: false }" class="nav-shell content-layer">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="brand-mark">
                    <span class="text-sm font-black">B</span>
                </span>
                <span class="leading-tight">
                    <span class="block text-sm font-black uppercase tracking-[0.18em] text-black/55">Modern</span>
                    <span class="block text-xl font-black text-black">{{ config('app.name', 'Blog') }}</span>
                </span>
            </a>

            <div class="hidden items-center gap-4 lg:flex">
                <div class="nav-panel">
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home') || request()->routeIs('posts.show')">
                        Explore
                    </x-nav-link>

                    @auth
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            Dashboard
                        </x-nav-link>

                        @if(auth()->user()->isAuthor() || auth()->user()->isAdmin())
                            <x-nav-link :href="route('posts.create')" :active="request()->routeIs('posts.create')">
                                Write
                            </x-nav-link>
                        @endif

                        @if(auth()->user()->isAdmin())
                            <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                                Users
                            </x-nav-link>
                            <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                                Categories
                            </x-nav-link>
                            <x-nav-link :href="route('admin.tags.index')" :active="request()->routeIs('admin.tags.*')">
                                Tags
                            </x-nav-link>
                        @endif
                    @endauth
                </div>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-secondary" data-ripple>Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary" data-ripple>Join now</a>
                    @endif
                @else
                    <a href="{{ route('profile.edit') }}" class="btn btn-secondary" data-ripple>
                        {{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary" data-ripple>Log out</button>
                    </form>
                @endguest
            </div>

            <button type="button"
                class="btn btn-secondary h-11 w-11 p-0 lg:hidden"
                aria-label="Toggle navigation"
                aria-expanded="false"
                x-bind:aria-expanded="open.toString()"
                x-on:click="open = ! open"
                data-ripple>
                <span class="relative block h-4 w-5">
                    <span class="absolute left-0 top-0 h-0.5 w-5 rounded-full bg-current transition" x-bind:class="open ? 'translate-y-[7px] rotate-45' : ''"></span>
                    <span class="absolute left-0 top-[7px] h-0.5 w-5 rounded-full bg-current transition" x-bind:class="open ? 'opacity-0' : ''"></span>
                    <span class="absolute left-0 top-[14px] h-0.5 w-5 rounded-full bg-current transition" x-bind:class="open ? '-translate-y-[7px] -rotate-45' : ''"></span>
                </span>
            </button>
        </div>
    </div>

    <div class="border-t border-black/10 bg-white/80 px-4 py-4 backdrop-blur-xl lg:hidden"
        x-show="open"
        x-transition.opacity.duration.180ms>
        <div class="mx-auto flex max-w-7xl flex-col gap-2">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home') || request()->routeIs('posts.show')">
                Explore
            </x-responsive-nav-link>

            @auth
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-responsive-nav-link>

                @if(auth()->user()->isAuthor() || auth()->user()->isAdmin())
                    <x-responsive-nav-link :href="route('posts.create')" :active="request()->routeIs('posts.create')">
                        Write
                    </x-responsive-nav-link>
                @endif

                @if(auth()->user()->isAdmin())
                    <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                        Users
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                        Categories
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.tags.index')" :active="request()->routeIs('admin.tags.*')">
                        Tags
                    </x-responsive-nav-link>
                @endif

                <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="btn btn-primary w-full" data-ripple>Log out</button>
                </form>
            @else
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <a href="{{ route('login') }}" class="btn btn-secondary" data-ripple>Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary" data-ripple>Join now</a>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</nav>
