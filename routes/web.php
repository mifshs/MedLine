<?php

use App\Http\Middleware\Admin;
use App\Http\Middleware\Patient;
use App\Livewire\Admin\Index as AdminIndex;
use App\Livewire\Orders\Create as OrdersCreate;
use App\Livewire\Orders\Index as OrdersIndex;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['auth', Patient::class])->group(function () {
    Route::livewire('/dashboard', OrdersIndex::class)->name('dashboard');
    Route::livewire('/orders/create', OrdersCreate::class)->name('orders.create');
});

Route::middleware(['auth', Admin::class])->group(function () {
    Route::livewire('/admin', AdminIndex::class)->name('admin.index');
});

require __DIR__.'/auth.php';
