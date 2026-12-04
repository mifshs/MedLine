<x-app-layout>
    <div class="max-w-4xl mx-auto py-6 px-4">
        @include('layouts.flash-messages')
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-bold">Мои записи</h1>
            <a href="{{ route('orders.create') }}" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700">
                Записаться к врачу
            </a>
        </div>
        @foreach ($orders as $item)
            <div class="border border-gray-300 rounded-md p-4 mb-4 bg-white text-sm">
                <p><b>Специализация:</b> {{ $item->doctor->specialization->name }}</p>
                <p><b>Врач:</b> {{ $item->doctor->full_name }}</p>
                <p><b>Причина обращения:</b> {{ $item->reason }}</p>
                <p><b>Способ оплаты:</b> {{ $item->payment_method }}</p>
                <p class="mt-2">
                    <b>Статус:</b>
                    <x-status :type="$item->status_id">{{ $item->status->name }}</x-status>
                </p>
            </div>
        @endforeach
    </div>
</x-app-layout>