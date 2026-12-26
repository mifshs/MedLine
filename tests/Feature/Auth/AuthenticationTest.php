<?php

use App\Livewire\Auth\Login;
use App\Models\User;
use Livewire\Livewire;

test('login screen can be rendered without spelling typos', function () {
    $response = $this->get('/login');

    $response->assertOk()
        ->assertSee('Зарегистрироваться')
        ->assertSee('Запомнить меня')
        ->assertDontSee('Зарегестриоваться')
        ->assertDontSee('Запоминть меня');
});

test('patients can authenticate using their login', function () {
    $user = User::factory()->create();

    Livewire::test(Login::class)
        ->set('login', $user->login)
        ->set('password', 'password')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('admins are redirected to admin panel after login', function () {
    $admin = User::factory()->admin()->create();

    Livewire::test(Login::class)
        ->set('login', $admin->login)
        ->set('password', 'password')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('admin.index'));

    $this->assertAuthenticatedAs($admin);
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    Livewire::test(Login::class)
        ->set('login', $user->login)
        ->set('password', 'wrong-password')
        ->call('authenticate')
        ->assertHasErrors(['login']);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
