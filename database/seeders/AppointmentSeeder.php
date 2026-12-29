<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        // 4 demo patients (har aik ka login aur patient profile)
        $patientData = [
            ['Ali Raza',    'patient1@medicare.test', '0301-1111111', 25, 'Male',   'B+'],
            ['Sana Malik',  'patient2@medicare.test', '0302-2222222', 31, 'Female', 'O+'],
            ['Bilal Ahmed', 'patient3@medicare.test', '0303-3333333', 45, 'Male',   'A+'],
            ['Hira Khan',   'patient4@medicare.test', '0304-4444444', 19, 'Female', 'AB+'],
        ];

        $patients = collect($patientData)->map(function ($p) {
            [$name, $email, $phone, $age, $gender, $blood] = $p;

            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password')]
            );
            $user->syncRoles('user');

            return Patient::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => $phone, 'age' => $age, 'gender' => $gender,
                    'blood_group' => $blood, 'address' => 'Gilgit',
                    'emergency_contact' => '0300-9999999',
                ]
            );
        });

        // Dobara chalany par duplicate appointments na banen
        if (Appointment::exists()) {
            return;
        }

        $doctors = Doctor::all();
        $slots = [
            '09:00 AM - 09:30 AM',
            '10:30 AM - 11:00 AM',
            '11:30 AM - 12:00 PM',
            '02:00 PM - 02:30 PM',
            '04:30 PM - 05:00 PM',
        ];
        $statuses = ['pending', 'approved', 'rejected', 'completed', 'pending',
                     'approved', 'completed', 'cancelled', 'pending', 'approved'];

        foreach ($statuses as $i => $status) {
            Appointment::create([
                'patient_id'       => $patients[$i % $patients->count()]->id,
                'doctor_id'        => $doctors[$i % $doctors->count()]->id,
                'appointment_date' => now()->addDays($i - 3)->toDateString(),
                'time_slot'        => $slots[$i % count($slots)],
                'symptoms'         => 'Demo appointment: fever, headache and body pain.',
                'status'           => $status,
                'rejection_reason' => $status === 'rejected' ? 'Doctor is not available on this date.' : null,
            ]);
        }
    }
}