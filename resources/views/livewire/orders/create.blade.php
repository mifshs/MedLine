<div class="max-w-xl mx-auto">
    <flux:heading size="xl" class="mb-6">Запись к врачу</flux:heading>

    <flux:card class="p-6">
        <form wire:submit="save" class="space-y-4">
            <flux:select
                wire:model.live="specialization_id"
                label="Специализация"
            >
                <flux:select.option value="">Все специализации</flux:select.option>
                @foreach ($specializations as $spec)
                    <flux:select.option :value="$spec->id">{{ $spec->name }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select
                wire:model="doctor_id"
                label="Выберите врача"
                placeholder="Выберите врача"
            >
                @foreach ($doctors as $doctor)
                    <flux:select.option :value="$doctor->id">
                        {{ $doctor->full_name }} ({{ $doctor->specialization->name }})
                    </flux:select.option>
                @endforeach
            </flux:select>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <flux:input
                    wire:model="appointment_date"
                    label="Дата приёма"
                    type="date"
                    :min="now()->toDateString()"
                    required
                />

                <flux:input
                    wire:model="appointment_time"
                    label="Время приёма"
                    type="time"
                    required
                />
            </div>

            <flux:textarea
                wire:model="reason"
                label="Причина обращения"
                rows="3"
                required
            />

            <flux:select wire:model="payment_method" label="Способ оплаты">
                <flux:select.option value="Наличные">Наличные</flux:select.option>
                <flux:select.option value="Банковская карта">Банковская карта</flux:select.option>
            </flux:select>

            <div class="flex items-center gap-4 pt-2">
                <flux:button type="submit" variant="primary">Записаться</flux:button>
                <flux:link :href="route('dashboard')" wire:navigate class="text-sm">Назад</flux:link>
            </div>
        </form>
    </flux:card>
</div>
