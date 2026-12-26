<?php

use App\Livewire\Auth\Register;
use App\Models\User;
use Livewire\Livewire;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertOk();
});

test('new users can register', function () {
    Livewire::test(Register::class)
        ->set('lastName', 'Иванов')
        ->set('name', 'Иван')
        ->set('middleName', 'Иванович')
        ->set('phone', '+7(999) 123-45-67')
        ->set('login', 'ivanov_test')
        ->set('email', 'test@example.com')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();

    $user = User::where('login', 'ivanov_test')->first();
    expect($user)->not->toBeNull()
        ->and($user->lastName)->toBe('Иванов')
        ->and($user->middleName)->toBe('Иванович')
        ->and($user->role)->toBe('patient')
        ->and(session('success'))->toBe('Вы успешно зарегистрировались');
});
