<div class="max-w-4xl mx-auto">
    @include('partials.flash-messages')

    <flux:heading size="xl" class="mb-6">Панель администратора</flux:heading>

    <div class="space-y-4">
        @forelse ($orders as $item)
            <flux:card wire:key="order-{{ $item->id }}" class="p-4 space-y-2 text-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p><b>ФИО пациента:</b> {{ $item->user->full_name }}</p>
                    <flux:badge :color="$item->status?->badgeColor() ?? 'zinc'">
                        {{ $item->status?->name ?? 'Не указан' }}
                    </flux:badge>
                </div>

                <p><b>Телефон:</b> {{ $item->user->phone }}</p>
                <p><b>Email:</b> {{ $item->user->email }}</p>
                <p><b>Специализация:</b> {{ $item->doctor->specialization->name }}</p>
                <p><b>Врач:</b> {{ $item->doctor->full_name }}</p>
                <p><b>Дата приёма:</b> {{ $item->appointment_date?->format('d.m.Y') ?? '—' }}</p>
                <p><b>Время приёма:</b> {{ $item->appointment_time ? substr($item->appointment_time, 0, 5) : '—' }}</p>
                <p><b>Причина обращения:</b> {{ $item->reason }}</p>
                <p><b>Способ оплаты:</b> {{ $item->payment_method }}</p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <b>Статус:</b>
                    <flux:select
                        size="sm"
                        class="w-auto min-w-48"
                        aria-label="Статус записи"
                        wire:change="updateStatus({{ $item->id }}, $event.target.value)"
                    >
                        @foreach ($statuses as $status)
                            <flux:select.option
                                :value="$status->id"
                                :selected="$status->id === $item->status_id"
                            >
                                {{ $status->name }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>
                </div>
            </flux:card>
        @empty
            <flux:card class="p-6 text-center">
                <flux:text>Записей на приём пока нет.</flux:text>
            </flux:card>
        @endforelse
    </div>

    <flux:error name="status_id" class="mt-2" />
</div>
