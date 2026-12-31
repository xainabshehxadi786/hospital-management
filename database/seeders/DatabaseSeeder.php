<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pehly roles banen
        $this->call(RoleSeeder::class);

        // Demo admin account (login ke baad password badal den)
        $admin = User::firstOrCreate(
            ['email' => 'admin@medicare.test'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );
        $admin->syncRoles('admin');

        // 5 demo doctors
        $doctors = [
            ['Dr. Ayesha Khan',  'ayesha@medicare.test', 'Cardiology',    'MBBS, FCPS', 10, 1500],
            ['Dr. Usman Ali',    'usman@medicare.test',  'Neurology',     'MBBS, MRCP', 8,  2000],
            ['Dr. Sara Ahmed',   'sara@medicare.test',   'Pediatrics',    'MBBS, DCH',  6,  1000],
            ['Dr. Hamza Raza',   'hamza@medicare.test',  'Orthopedics',   'MBBS, FCPS', 12, 1800],
            ['Dr. Fatima Noor',  'fatima@medicare.test', 'Dermatology',   'MBBS, MCPS', 5,  1200],
        ];

        foreach ($doctors as [$name, $email, $specialty, $qualification, $years, $fee]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password')]
            );
            $user->syncRoles('doctor');

            Doctor::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'specialty'        => $specialty,
                    'qualification'    => $qualification,
                    'experience_years' => $years,
                    'consultation_fee' => $fee,
                    'available_days'   => ['Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                    'shift_start'      => '09:00',
                    'shift_end'        => '17:00',
                    'phone'            => '0300-0000000',
                    'bio'              => "{$name} is an experienced {$specialty} specialist.",
                ]
            );
        }
                $this->call(AppointmentSeeder::class);
    }
}