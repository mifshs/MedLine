<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Status;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $orders = Order::all();
        $statuses = Status::all();
        return view('admin.index', compact('orders', 'statuses'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status_id' => 'required|exists:statuses,id',
        ]);

        $order->update($data);

        return back()->with('success', 'Статус успешно обновлен');
    }
}
