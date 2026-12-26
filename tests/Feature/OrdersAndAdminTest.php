<?php

use App\Livewire\Admin\Index as AdminIndex;
use App\Livewire\Orders\Create as OrdersCreate;
use App\Livewire\Orders\Index as OrdersIndex;
use App\Models\Doctor;
use App\Models\Order;
use App\Models\Specialization;
use App\Models\Status;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->statusNew = Status::create(['id' => 1, 'name' => 'новая']);
    $this->statusConfirmed = Status::create(['id' => 2, 'name' => 'подтверждена']);
    $this->statusDone = Status::create(['id' => 3, 'name' => 'прием состоялся']);
    $this->statusCancelled = Status::create(['id' => 4, 'name' => 'отменена']);

    $this->therapistSpec = Specialization::create(['name' => 'Терапевт']);
    $this->surgeonSpec = Specialization::create(['name' => 'Хирург']);

    $this->therapist = Doctor::create([
        'specialization_id' => $this->therapistSpec->id,
        'full_name' => 'Иванов Иван Иванович',
    ]);
    $this->surgeon = Doctor::create([
        'specialization_id' => $this->surgeonSpec->id,
        'full_name' => 'Волков Михаил Михайлович',
    ]);
});

test('patient can create appointment with date and time and view it on dashboard', function () {
    $patient = User::factory()->create();
    $appointmentDate = now()->addDays(2)->toDateString();

    $this->actingAs($patient)
        ->get(route('orders.create'))
        ->assertOk()
        ->assertSee('Дата приёма')
        ->assertSee('Время приёма');

    Livewire::actingAs($patient)
        ->test(OrdersCreate::class)
        ->set('specialization_id', (string) $this->therapistSpec->id)
        ->assertSee($this->therapist->full_name)
        ->assertDontSee($this->surgeon->full_name)
        ->set('doctor_id', (string) $this->therapist->id)
        ->set('appointment_date', $appointmentDate)
        ->set('appointment_time', '14:30')
        ->set('reason', 'Плановый осмотр')
        ->set('payment_method', 'Наличные')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $order = Order::firstOrFail();

    expect($order->user_id)->toBe($patient->id)
        ->and($order->doctor_id)->toBe($this->therapist->id)
        ->and($order->status_id)->toBe(1)
        ->and($order->appointment_date->toDateString())->toBe($appointmentDate)
        ->and(substr($order->appointment_time, 0, 5))->toBe('14:30');

    Livewire::actingAs($patient)
        ->test(OrdersIndex::class)
        ->assertSee(now()->addDays(2)->format('d.m.Y'))
        ->assertSee('14:30')
        ->assertSee('Плановый осмотр')
        ->assertSee('новая');
});

test('changing specialization clears incompatible doctor selection', function () {
    $patient = User::factory()->create();

    Livewire::actingAs($patient)
        ->test(OrdersCreate::class)
        ->set('doctor_id', (string) $this->therapist->id)
        ->set('specialization_id', (string) $this->surgeonSpec->id)
        ->assertSet('doctor_id', '');
});

test('appointment validation requires valid future date and time', function () {
    $patient = User::factory()->create();

    Livewire::actingAs($patient)
        ->test(OrdersCreate::class)
        ->set('doctor_id', (string) $this->therapist->id)
        ->set('appointment_date', now()->subDay()->toDateString())
        ->set('appointment_time', '25:99')
        ->set('reason', 'Проверка')
        ->set('payment_method', 'Наличные')
        ->call('save')
        ->assertHasErrors(['appointment_date', 'appointment_time']);

    expect(Order::count())->toBe(0);
});

test('admin sees full patient name and appointment date and time', function () {
    $admin = User::factory()->admin()->create();
    $patient = User::factory()->create([
        'lastName' => 'Петров',
        'name' => 'Алексей',
        'middleName' => 'Сергеевич',
    ]);
    $appointmentDate = now()->addDay()->toDateString();

    Order::create([
        'user_id' => $patient->id,
        'doctor_id' => $this->therapist->id,
        'status_id' => $this->statusNew->id,
        'appointment_date' => $appointmentDate,
        'appointment_time' => '09:15',
        'reason' => 'Консультация',
        'payment_method' => 'Банковская карта',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('ФИО пациента:')
        ->assertSee('Петров Алексей Сергеевич')
        ->assertSee(now()->addDay()->format('d.m.Y'))
        ->assertSee('09:15');
});

test('admin can change status for any order, not only new orders', function () {
    $admin = User::factory()->admin()->create();
    $patient = User::factory()->create();

    $order = Order::create([
        'user_id' => $patient->id,
        'doctor_id' => $this->therapist->id,
        'status_id' => $this->statusConfirmed->id,
        'appointment_date' => now()->addDay()->toDateString(),
        'appointment_time' => '11:00',
        'reason' => 'Повторный приём',
        'payment_method' => 'Наличные',
    ]);

    Livewire::actingAs($admin)
        ->test(AdminIndex::class)
        ->assertSeeHtml('wire:change="updateStatus('.$order->id.', $event.target.value)"')
        ->call('updateStatus', $order->id, $this->statusDone->id)
        ->assertHasNoErrors()
        ->assertSee('прием состоялся')
        ->call('updateStatus', $order->id, $this->statusCancelled->id)
        ->assertHasNoErrors()
        ->assertSee('отменена')
        ->call('updateStatus', $order->id, $this->statusNew->id)
        ->assertHasNoErrors();

    expect($order->fresh()->status_id)->toBe($this->statusNew->id);
});

test('admin cannot set non-existent status and patients cannot update statuses', function () {
    $admin = User::factory()->admin()->create();
    $patient = User::factory()->create();

    $order = Order::create([
        'user_id' => $patient->id,
        'doctor_id' => $this->therapist->id,
        'status_id' => $this->statusNew->id,
        'appointment_date' => now()->addDay()->toDateString(),
        'appointment_time' => '12:00',
        'reason' => 'Боль в спине',
        'payment_method' => 'Наличные',
    ]);

    Livewire::actingAs($admin)
        ->test(AdminIndex::class)
        ->call('updateStatus', $order->id, 999)
        ->assertHasErrors(['status_id']);

    Livewire::actingAs($patient)
        ->test(AdminIndex::class)
        ->call('updateStatus', $order->id, $this->statusDone->id)
        ->assertForbidden();

    expect($order->fresh()->status_id)->toBe($this->statusNew->id);
});
