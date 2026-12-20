<?php

namespace App\Http\Controllers;

use App\Models\MedicalFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MedicalFileController extends Controller
{
    public function download(MedicalFile $file): StreamedResponse
    {
        $user = auth()->user();

        // Admin sab files dekh sakta hai, patient sirf apni, doctor sirf apni appointments ki
        $allowed = $user->hasRole('admin')
            || ($user->hasRole('user') && $file->patient->user_id === $user->id)
            || ($user->hasRole('doctor') && $file->appointment
                && $file->appointment->doctor->user_id === $user->id);

        abort_unless($allowed, 403);
        abort_unless(Storage::disk('public')->exists($file->file_path), 404, 'File not found.');

        return Storage::disk('public')->download($file->file_path, $file->original_name);
    }
}