<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MedLine') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles & Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @fluxAppearance
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-900 font-sans antialiased flex flex-col justify-center items-center px-4 py-8 dark:bg-zinc-900 dark:text-zinc-100">
        <a href="{{ route('login') }}" class="flex items-center gap-2 mb-6" wire:navigate>
            <div class="flex items-center justify-center size-9 rounded-lg bg-zinc-900 text-white dark:bg-white dark:text-zinc-900">
                <flux:icon name="heart" variant="mini" class="size-5" />
            </div>
            <span class="text-xl font-semibold tracking-tight">MedLine</span>
        </a>

        <flux:card class="w-full max-w-md p-6">
            {{ $slot }}
        </flux:card>

        @fluxScripts
    </body>
</html>
