<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Order;
use App\Models\Specialization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $specializations = Specialization::all();
        $doctors = Doctor::all();
        return view('orders.create', compact('specializations', 'doctors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => 'required',
            'reason' => 'required',
            'payment_method' => 'required',
        ], [
            'required' => 'Поле обязательно для заполнения',
        ]);

        $data['user_id'] = Auth::id();
        $data['status_id'] = 1;

        Order::create($data);

        return redirect()->route('dashboard')->with('success', 'Запись на приём успешна');
    }
}
