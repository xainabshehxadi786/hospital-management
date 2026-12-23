<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'dob' => ['nullable', 'date'],
            'age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'blood_group' => ['required', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'address' => ['nullable', 'string', 'max:500'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user, $validated) {

            // Update user's name
            $user->update([
                'name' => $validated['name'],
            ]);

            // Update patient's information
            $user->patient()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => $validated['phone'],
                    'dob' => $validated['dob'] ?? null,
                    'age' => $validated['age'] ?? null,
                    'gender' => $validated['gender'],
                    'blood_group' => $validated['blood_group'],
                    'address' => $validated['address'] ?? null,
                    'emergency_contact' => $validated['emergency_contact'] ?? null,
                ]
            );
        });

        return redirect()
            ->route('patient.profile')
            ->with('success', 'Your profile has been updated successfully!');
    }
}
