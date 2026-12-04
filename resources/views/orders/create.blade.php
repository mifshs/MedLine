<x-app-layout>
    <div class="max-w-xl mx-auto py-6 px-4">
        <h1 class="text-xl font-bold mb-4">Запись к врачу</h1>
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div>
                <x-input-label for="specialization_id" value="Выберите специализацию" />
                <select name="specialization_id" id="specialization_id"
                        class="block w-full mt-1 border-gray-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach ($specializations as $spec)
                        <option value="{{ $spec->id }}">{{ $spec->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('specialization_id')" class="mt-1" />
            </div>
            <div class="mt-4">
                <x-input-label for="doctor_id" value="Выберите врача" />
                <select name="doctor_id" id="doctor_id"
                        class="block w-full mt-1 border-gray-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}">
                            {{ $doctor->full_name }} ({{ $doctor->specialization->name }})
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('doctor_id')" class="mt-1" />
            </div>
            <div class="mt-4">
                <x-input-label for="reason" value="Причина обращения" />
                <textarea name="reason" id="reason" rows="3" class="block w-full mt-1 border-gray-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                <x-input-error :messages="$errors->get('reason')" class="mt-1" />
            </div>
            <div class="mt-4">
                <x-input-label for="payment_method" value="Способ оплаты" />
                <select name="payment_method" id="payment_method"
                        class="block w-full mt-1 border-gray-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="Наличные">Наличные</option>
                    <option value="Банковская карта">Банковская карта</option>
                </select>
                <x-input-error :messages="$errors->get('payment_method')" class="mt-1" />
            </div>

            <div class="mt-6 flex items-center gap-4">
                <x-primary-button>Записаться</x-primary-button>
                <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:underline">Назад</a>
            </div>
        </form>
    </div>
</x-app-layout>