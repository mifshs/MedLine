<div class="max-w-4xl mx-auto">
    @include('partials.flash-messages')

    <div class="flex items-center justify-between gap-4 mb-6">
        <flux:heading size="xl">Мои записи</flux:heading>
        <flux:button :href="route('orders.create')" variant="primary" icon="plus" wire:navigate>
            Записаться к врачу
        </flux:button>
    </div>

    <div class="space-y-4">
        @forelse ($orders as $item)
            <flux:card wire:key="order-{{ $item->id }}" class="p-4 space-y-2 text-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <flux:heading size="sm">{{ $item->doctor->full_name }}</flux:heading>
                    <flux:badge :color="$item->status?->badgeColor() ?? 'zinc'">
                        {{ $item->status?->name ?? 'Не указан' }}
                    </flux:badge>
                </div>

                <p><b>Специализация:</b> {{ $item->doctor->specialization->name }}</p>
                <p><b>Дата приёма:</b> {{ $item->appointment_date?->format('d.m.Y') ?? '—' }}</p>
                <p><b>Время приёма:</b> {{ $item->appointment_time ? substr($item->appointment_time, 0, 5) : '—' }}</p>
                <p><b>Причина обращения:</b> {{ $item->reason }}</p>
                <p><b>Способ оплаты:</b> {{ $item->payment_method }}</p>
            </flux:card>
        @empty
            <flux:card class="p-6 text-center">
                <flux:text>У вас пока нет записей на приём.</flux:text>
            </flux:card>
        @endforelse
    </div>
</div>
