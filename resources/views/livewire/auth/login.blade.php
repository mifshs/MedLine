<div class="space-y-6">
    <div>
        <flux:heading size="lg">Вход в аккаунт</flux:heading>
        <flux:text class="mt-1">Введите логин и пароль для доступа к записям.</flux:text>
    </div>

    <x-auth-session-status :status="session('status')" />

    <form wire:submit="authenticate" class="space-y-4">
        <flux:input
            wire:model="login"
            label="Логин"
            type="text"
            required
            autofocus
            autocomplete="username"
        />

        <flux:input
            wire:model="password"
            label="Пароль"
            type="password"
            required
            viewable
            autocomplete="current-password"
        />

        <flux:checkbox wire:model="remember" label="Запомнить меня" />

        <div class="flex items-center justify-between pt-2">
            @if (Route::has('register'))
                <flux:link :href="route('register')" wire:navigate class="text-sm">
                    Зарегистрироваться
                </flux:link>
            @endif

            <flux:button type="submit" variant="primary">
                Войти
            </flux:button>
        </div>
    </form>
</div>
