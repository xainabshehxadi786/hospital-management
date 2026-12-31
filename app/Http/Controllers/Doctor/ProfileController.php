<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    private function doctor(): Doctor
    {
        return auth()->user()->doctor ?? abort(403, 'Doctor profile not found.');
    }

    public function edit(): View
    {
        $doctor = $this->doctor()->load('user');

        return view('doctor.profile', [
            'doctor' => [
                'name'             => $doctor->user->name,
                'email'            => $doctor->user->email,
                'phone'            => $doctor->phone,
                'specialty'        => $doctor->specialty,
                'qualification'    => $doctor->qualification,
                'experience_years' => $doctor->experience_years,
                'consultation_fee' => (float) $doctor->consultation_fee,
                'shift_start'      => substr($doctor->shift_start ?? '', 0, 5),
                'shift_end'        => substr($doctor->shift_end ?? '', 0, 5),
                'available_days'   => $doctor->available_days ?? [],
                'bio'              => $doctor->bio,
                'photo'            => $doctor->photo_url,
            ],
        ]);
    }

    // Profile update (fee sirf admin badal sakta hai, is liye yahan nahi)
    public function update(Request $request): RedirectResponse
    {
        $doctor = $this->doctor();

        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($doctor->user_id)],
            'phone'            => ['required', 'string', 'max:30'],
            'specialty'        => ['required', 'string', 'max:100'],
            'qualification'    => ['required', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'available_days'   => ['required', 'array', 'min:1'],
            'available_days.*' => [Rule::in(self::DAYS)],
            'shift_start'      => ['nullable', 'date_format:H:i'],
            'shift_end'        => ['nullable', 'date_format:H:i', 'after:shift_start'],
            'bio'              => ['nullable', 'string', 'max:2000'],
            'photo'            => ['nullable', 'image', 'max:2048'],
        ]);

        DB::transaction(function () use ($request, $data, $doctor) {
            $doctor->user->update(Arr::only($data, ['name', 'email']));

            $fields = Arr::only($data, [
                'phone', 'specialty', 'qualification', 'experience_years',
                'available_days', 'shift_start', 'shift_end', 'bio',
            ]);

            if ($request->hasFile('photo')) {
                if ($doctor->photo) {
                    Storage::disk('public')->delete($doctor->photo);
                }
                $fields['photo'] = $request->file('photo')->store('doctors/photos', 'public');
            }

            $doctor->update($fields);
        });

        return back()->with('success', 'Profile updated successfully.');
    }

    public function password(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }
}