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
    <body class="min-h-screen bg-zinc-50 text-zinc-900 font-sans antialiased dark:bg-zinc-900 dark:text-zinc-100">
        @auth
            <flux:header container class="border-b border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
                <flux:brand
                    :href="Auth::user()->isAdmin() ? route('admin.index') : route('dashboard')"
                    name="MedLine"
                    wire:navigate
                >
                    <x-slot name="logo" class="bg-zinc-900 text-white rounded-md p-1 dark:bg-white dark:text-zinc-900">
                        <flux:icon name="heart" variant="mini" class="size-4" />
                    </x-slot>
                </flux:brand>

                <flux:navbar scrollable class="max-sm:hidden">
                    @if (Auth::user()->isAdmin())
                        <flux:navbar.item :href="route('admin.index')" :current="request()->routeIs('admin.index')" wire:navigate>
                            Панель администратора
                        </flux:navbar.item>
                    @else
                        <flux:navbar.item :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                            Главная
                        </flux:navbar.item>
                        <flux:navbar.item :href="route('orders.create')" :current="request()->routeIs('orders.create')" wire:navigate>
                            Запись
                        </flux:navbar.item>
                    @endif
                </flux:navbar>

                <flux:spacer />

                <flux:dropdown position="bottom" align="end">
                    <flux:profile :name="Auth::user()->full_name" />

                    <flux:menu>
                        <div class="px-2 py-1.5 text-xs text-zinc-500 dark:text-zinc-400">
                            {{ Auth::user()->email }}
                        </div>

                        <flux:menu.separator />

                        <div class="sm:hidden">
                            @if (Auth::user()->isAdmin())
                                <flux:menu.item :href="route('admin.index')" wire:navigate>
                                    Панель администратора
                                </flux:menu.item>
                            @else
                                <flux:menu.item :href="route('dashboard')" wire:navigate>
                                    Главная
                                </flux:menu.item>
                                <flux:menu.item :href="route('orders.create')" wire:navigate>
                                    Запись
                                </flux:menu.item>
                            @endif

                            <flux:menu.separator />
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle">
                                Выйти
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </flux:header>
        @endauth

        <flux:main container>
            @isset($header)
                <div class="mb-6">
                    {{ $header }}
                </div>
            @endisset

            {{ $slot }}
        </flux:main>

        @fluxScripts
    </body>
</html>
