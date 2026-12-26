<?php

namespace App\Livewire\Orders;

use App\Models\Doctor;
use App\Models\Order;
use App\Models\Specialization;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Create extends Component
{
    public string $specialization_id = '';

    public string $doctor_id = '';

    public string $appointment_date = '';

    public string $appointment_time = '';

    public string $reason = '';

    public string $payment_method = 'Наличные';

    public function updatedSpecializationId(): void
    {
        if ($this->doctor_id === '') {
            return;
        }

        $matches = $this->specialization_id === ''
            || Doctor::whereKey($this->doctor_id)
                ->where('specialization_id', $this->specialization_id)
                ->exists();

        if (! $matches) {
            $this->doctor_id = '';
        }
    }

    public function save(): void
    {
        $validated = $this->validate([
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:2000'],
            'payment_method' => ['required', 'in:Наличные,Банковская карта'],
        ], [
            'required' => 'Поле обязательно для заполнения',
            'doctor_id.exists' => 'Выбранный врач не найден',
            'appointment_date.date' => 'Укажите корректную дату приёма',
            'appointment_date.after_or_equal' => 'Дата приёма не может быть в прошлом',
            'appointment_time.date_format' => 'Укажите время в формате ЧЧ:ММ',
            'payment_method.in' => 'Выберите корректный способ оплаты',
        ]);

        Order::create([
            'user_id' => Auth::id(),
            'doctor_id' => $validated['doctor_id'],
            'status_id' => 1,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'reason' => $validated['reason'],
            'payment_method' => $validated['payment_method'],
        ]);

        session()->flash('success', 'Запись на приём успешна');
        $this->redirectRoute('dashboard');
    }

    public function render(): View
    {
        $specializations = Specialization::orderBy('name')->get();
        $doctors = Doctor::with('specialization')
            ->when($this->specialization_id !== '', fn ($query) => $query->where('specialization_id', $this->specialization_id))
            ->orderBy('full_name')
            ->get();

        return view('livewire.orders.create', [
            'specializations' => $specializations,
            'doctors' => $doctors,
        ]);
    }
}
