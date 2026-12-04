<x-app-layout>
    <div class="max-w-4xl mx-auto py-6 px-4">
        @include('layouts.flash-messages')

        <h1 class="text-xl font-bold mb-4">Панель администратора</h1>

        @foreach ($orders as $item)
            <div class="border border-gray-300 rounded-md p-4 mb-4 bg-white text-sm">
                <p><b>Имя пациента:</b> {{ $item->user->name }}</p>
                <p><b>Телефон:</b> {{ $item->user->phone }}</p>
                <p><b>Email:</b> {{ $item->user->email }}</p>
                <p><b>Специализация:</b> {{ $item->doctor->specialization->name }}</p>
                <p><b>Врач:</b> {{ $item->doctor->full_name }}</p>
                <p><b>Причина обращения:</b> {{ $item->reason }}</p>
                <p><b>Способ оплаты:</b> {{ $item->payment_method }}</p>

                <div class="mt-2">
                    <b>Статус:</b>
                    @if ($item->status_id == 1)
                        <form class="status-form inline-block ml-2" action="{{ route('admin.orders.status', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                                <select name="status_id" id="status_id" class="border-gray-300 rounded-md text-sm">
                                    <option value="1" selected disabled>новая</option>
                                    @foreach ($statuses as $status)
                                        @if ($status->id != 1)
                                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                        </form>
                    @else
                        <x-status :type="$item->status_id">{{ $item->status->name }}</x-status>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>