<?php

namespace App\Livewire\Orders;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public function render(): View
    {
        $orders = Order::with(['doctor.specialization', 'status'])
            ->whereBelongsTo(Auth::user())
            ->latest()
            ->get();

        return view('livewire.orders.index', [
            'orders' => $orders,
        ]);
    }
}
