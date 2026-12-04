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
        foreach (['новая', 'подтверждена', 'прием состоялся', 'отменена'] as $statusName) {
            Status::create(['name' => $statusName]);
        }

        User::create([
            'name' => 'Админ',
            'phone' => '+7 (999) 000-00-00',
            'email' => 'admin@medline.ru',
            'login' => 'admin',
            'password' => Hash::make('admin'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Алексей',
            'middleName' => 'Алексеевич',
            'lastName' => 'Алексеев',
            'phone' => '+7 (999) 999-99-99',
            'email' => 'patient@medline.ru',
            'login' => 'patient',
            'password' => Hash::make('patient'),
            'role' => 'patient',
        ]);

        $specs = [
            'Терапевт' => ['Иванов Иван Иванович'],
            'Хирург' => ['Волков Михаил Михайлович'],
            'Кардиолог' => ['Дубынин Гордей Гордеевич'],
            'Невролог' => ['Козлов Дмитрий Дмитриевич'],
        ];

        foreach ($specs as $specName => $doctors)
        {
            $spec = Specialization::create(['name' => $specName]);
            foreach ($doctors as $docName)
            {
                Doctor::create([
                    'specialization_id' => $spec->id,
                    'full_name' => $docName,
                ]);
            }
        }
    }
}
