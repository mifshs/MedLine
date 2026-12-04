<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Specialization;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Status::insert([
            ['name' => 'новая'],
            ['name' => 'подтверждена'],
            ['name' => 'прием состоялся'],
            ['name' => 'отменена'],
        ]);

        User::create([
            'name' => 'Администратор',
            'phone' => '+7 (999) 000-00-00',
            'email' => 'admin@medline.ru',
            'login' => 'administrator',
            'password' => Hash::make('administrator'),
            'role' => 'admin',
        ]);

        Specialization::insert([
            ['name' => 'Терапевт'],
            ['name' => 'Хирург'],
            ['name' => 'Кардиолог'],
        ]);

        Doctor::insert([
            ['specialization_id' => 1, 'full_name' => 'Иванов Иван Иванович'],
            ['specialization_id' => 2, 'full_name' => 'Волков Михаил Михайлович'],
            ['specialization_id' => 3, 'full_name' => 'Дубынин Гордей Гордеевич'],
        ]);
    }
}
