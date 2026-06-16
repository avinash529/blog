<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="auth-shell grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
            <a href="{{ route('home') }}" class="absolute left-5 top-5 z-20 inline-flex items-center gap-3 text-white">
                <span class="brand-mark">
                    <span class="text-sm font-black">B</span>
                </span>
                <span class="text-sm font-extrabold tracking-wide">{{ config('app.name', 'Blog') }}</span>
            </a>

            <section class="auth-visual hidden min-h-screen items-end p-10 lg:flex">
                <div class="max-w-xl pb-10 text-white" data-reveal>
                    <p class="eyebrow mb-5">Writer Access</p>
                    <h1 class="text-5xl font-black leading-none lg:text-7xl">Step back into the newsroom.</h1>
                    <p class="mt-6 max-w-md text-lg leading-8 text-white/72">
                        Draft, publish, comment, and manage your reading world from one focused space.
                    </p>
                </div>
            </section>

            <section class="flex min-h-screen items-center justify-center px-4 py-24 sm:px-8">
                <div class="auth-card w-full max-w-md px-6 py-7 sm:px-8" data-reveal style="--delay: .08s">
                    {{ $slot }}
                </div>
            </section>
        </div>
    </body>
</html>
