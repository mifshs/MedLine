<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class Register extends Component
{
    public string $name = '';

    public string $middleName = '';

    public string $lastName = '';

    public string $phone = '';

    public string $login = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'middleName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'login' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ], [
            'required' => 'Поле обязательно для заполнения',
            'email.email' => 'Введите корректный email',
            'email.unique' => 'Этот email уже занят',
            'login.unique' => 'Этот логин уже занят',
            'confirmed' => 'Пароли не совпадают',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'middleName' => $validated['middleName'],
            'lastName' => $validated['lastName'],
            'phone' => $validated['phone'],
            'login' => $validated['login'],
            'role' => 'patient',
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        event(new Registered($user));

        Auth::login($user);
        session()->regenerate();
        session()->flash('success', 'Вы успешно зарегистрировались');

        $this->redirectRoute('dashboard');
    }

    public function render(): View
    {
        return view('livewire.auth.register');
    }
}
