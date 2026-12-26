<div class="space-y-6">
    <div>
        <flux:heading size="lg">Регистрация</flux:heading>
        <flux:text class="mt-1">Создайте аккаунт пациента для записи на приём.</flux:text>
    </div>

    <form wire:submit="register" class="space-y-4">
        <flux:input
            wire:model="lastName"
            label="Фамилия"
            type="text"
            required
            autofocus
            autocomplete="family-name"
        />

        <flux:input
            wire:model="name"
            label="Имя"
            type="text"
            required
            autocomplete="given-name"
        />

        <flux:input
            wire:model="middleName"
            label="Отчество"
            type="text"
            required
            autocomplete="additional-name"
        />

        <flux:input
            wire:model="phone"
            label="Телефон"
            type="tel"
            mask="+7(999) 999-99-99"
            placeholder="+7(999) 999-99-99"
            required
            autocomplete="tel"
        />

        <flux:input
            wire:model="login"
            label="Логин"
            type="text"
            required
            autocomplete="username"
        />

        <flux:input
            wire:model="email"
            label="Эл. почта"
            type="email"
            required
            autocomplete="email"
        />

        <flux:input
            wire:model="password"
            label="Пароль"
            type="password"
            required
            viewable
            autocomplete="new-password"
        />

        <flux:input
            wire:model="password_confirmation"
            label="Подтвердить пароль"
            type="password"
            required
            viewable
            autocomplete="new-password"
        />

        <div class="flex items-center justify-between pt-2">
            <flux:link :href="route('login')" wire:navigate class="text-sm">
                Уже зарегистрированы?
            </flux:link>

            <flux:button type="submit" variant="primary">
                Зарегистрироваться
            </flux:button>
        </div>
    </form>
</div>
