<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\MedicalFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    // Show the profile page with personal details and uploaded files
    public function edit(): View
    {
        $user    = auth()->user();
        $patient = $user->patient()->firstOrCreate([]);
        $files   = $patient->medicalFiles()->latest()->get();

        return view('patient.profile', compact('user', 'patient', 'files'));
    }

    // Update personal details (name is on users table, the rest on patients table)
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'phone'             => ['required', 'string', 'max:20'],
            'dob'               => ['nullable', 'date', 'before:today'],
            'age'               => ['nullable', 'integer', 'min:0', 'max:120'],
            'gender'            => ['required', 'in:Male,Female,Other'],
            'blood_group'       => ['required', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'address'           => ['nullable', 'string', 'max:255'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
        ]);

        $user = auth()->user();
        $user->update(['name' => $data['name']]);
        $user->patient()->updateOrCreate([], collect($data)->except('name')->all());

        return back()->with('success', 'Profile updated successfully.');
    }

    // Change the account password
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password'     => ['required', 'confirmed', Password::min(8)],
        ]);

        auth()->user()->update(['password' => $request->new_password]);

        return back()->with('success', 'Password changed successfully.');
    }

    // Upload a medical document (public disk, the same disk the admin side reads from)
    public function storeFile(Request $request): RedirectResponse
    {
        $request->validate([
            'file_title'       => ['required', 'string', 'max:150'],
            'medical_document' => ['required', 'file', 'max:4096', function ($attribute, $value, $fail) {
                $allowed = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
                if (! in_array(strtolower($value->getClientOriginalExtension()), $allowed)) {
                    $fail('Only PDF, JPG, PNG and Word (DOC, DOCX) files are allowed.');
                }
            }],
        ]);

        $file    = $request->file('medical_document');
        $patient = auth()->user()->patient;

        $patient->medicalFiles()->create([
            'file_path'     => $file->store('medical-files', 'local'),
            'original_name' => $request->file_title . '.' . $file->extension(),
        ]);

        return back()->with('success', 'Document uploaded.');
    }

    // Delete a medical document (file on disk and its database row)
    // Downloading is handled by the shared MedicalFileController (route: files.download)
    public function destroyFile(MedicalFile $file): RedirectResponse
    {
        // A patient can only delete their own files
        abort_unless($file->patient_id == auth()->user()->patient?->id, 403);

        Storage::disk('local')->delete($file->file_path);
        $file->delete();

        return back()->with('success', 'Document deleted.');
    }
}
