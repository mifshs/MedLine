<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Status;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public function updateStatus(int $orderId, int|string $statusId): void
    {
        abort_unless(Auth::check() && Auth::user()->isAdmin(), 403);

        $validated = Validator::make(
            ['status_id' => $statusId],
            ['status_id' => ['required', 'integer', 'exists:statuses,id']],
            [
                'status_id.required' => 'Выберите статус',
                'status_id.exists' => 'Выбранный статус не найден',
            ],
        )->validate();

        $order = Order::findOrFail($orderId);
        $order->update([
            'status_id' => $validated['status_id'],
        ]);

        session()->flash('success', 'Статус успешно обновлен');
    }

    public function render(): View
    {
        $orders = Order::with(['user', 'doctor.specialization', 'status'])
            ->latest()
            ->get();
        $statuses = Status::orderBy('id')->get();

        return view('livewire.admin.index', [
            'orders' => $orders,
            'statuses' => $statuses,
        ]);
    }
}
