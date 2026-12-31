<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class DoctorController extends Controller
{
    private const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    // Doctor table ky wo columns jo form sy aatay hain
    private const DOCTOR_FIELDS = [
        'phone', 'specialty', 'qualification', 'experience_years', 'consultation_fee',
        'available_days', 'shift_start', 'shift_end', 'bio',
    ];

    // ---------- LIST (search + filter + pagination) ----------
    public function index(Request $request): View
    {
        $query = Doctor::with('user');

        // Search: naam, email, qualification ya phone sy
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('qualification', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Specialty filter
        if ($request->filled('specialty')) {
            $query->where('specialty', $request->specialty);
        }

        $doctors = $query->latest()->paginate(10)->withQueryString();
        $specialties = Doctor::distinct()->orderBy('specialty')->pluck('specialty');

        return view('admin.doctors.index', compact('doctors', 'specialties'));
    }

    // ---------- CREATE ----------
    public function create(): View
    {
        return view('admin.doctors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules() + [
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        // Teeno kaam ek sath: user banao, role do, doctor profile banao
        DB::transaction(function () use ($request, $data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            Role::firstOrCreate([
                'name'       => 'doctor',
                'guard_name' => 'web',
            ]);
            $user->assignRole('doctor');

            $fields = Arr::only($data, self::DOCTOR_FIELDS);
            $fields['user_id'] = $user->id;

            // Photo public hai kyunke website par dikhani hai
            if ($request->hasFile('photo')) {
                $fields['photo'] = $request->file('photo')->store('doctors/photos', 'public');
            }

            // Verification document private hai (local disk), public nahi
            if ($request->hasFile('verification_document')) {
                $fields['verification_document'] = $request->file('verification_document')
                    ->store('doctors/documents', 'local');
            }

            Doctor::create($fields);
        });

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor added successfully.');
    }

    // ---------- EDIT / UPDATE ----------
    public function edit(Doctor $doctor): View
    {
        $doctor->load('user');

        return view('admin.doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $data = $request->validate($this->rules($doctor->user_id));

        DB::transaction(function () use ($request, $data, $doctor) {
            $doctor->user->update([
                'name'  => $data['name'],
                'email' => $data['email'],
            ]);

            $fields = Arr::only($data, self::DOCTOR_FIELDS);

            // Nayi photo aye to purani delete karo
            if ($request->hasFile('photo')) {
                if ($doctor->photo) {
                    Storage::disk('public')->delete($doctor->photo);
                }
                $fields['photo'] = $request->file('photo')->store('doctors/photos', 'public');
            }

            // Naya verification document aye to purana delete karo.
            // Purana document public disk par bhi ho sakta hai (is fix sy pehle ka),
            // is liye dono jagah sy delete karne ki koshish karte hain.
            if ($request->hasFile('verification_document')) {
                if ($doctor->verification_document) {
                    Storage::disk('local')->delete($doctor->verification_document);
                    Storage::disk('public')->delete($doctor->verification_document);
                }
                $fields['verification_document'] = $request->file('verification_document')
                    ->store('doctors/documents', 'local');
            }

            $doctor->update($fields);
        });

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor updated successfully.');
    }

    // ---------- DELETE ----------
    public function destroy(Doctor $doctor): RedirectResponse
    {
        if ($doctor->photo) {
            Storage::disk('public')->delete($doctor->photo);
        }

        // Verification document private disk par hai; purana public wala bhi saaf kar dein
        if ($doctor->verification_document) {
            Storage::disk('local')->delete($doctor->verification_document);
            Storage::disk('public')->delete($doctor->verification_document);
        }

        // User delete hony par doctors ki row aur uski appointments bhi cascade sy delete ho jati hain
        $doctor->user->delete();

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor removed successfully.');
    }

    // ---------- Validation rules (create aur update dono ky liye) ----------
    private function rules(?int $userId = null): array
    {
        return [
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'phone'                 => ['required', 'string', 'max:30'],
            'specialty'             => ['required', 'string', 'max:100'],
            'qualification'         => ['required', 'string', 'max:255'],
            'experience_years'      => ['required', 'integer', 'min:0', 'max:60'],
            'consultation_fee'      => ['required', 'numeric', 'min:0'],
            'available_days'        => ['required', 'array', 'min:1'],
            'available_days.*'      => [Rule::in(self::DAYS)],
            'shift_start'           => ['nullable', 'date_format:H:i'],
            'shift_end'             => ['nullable', 'date_format:H:i', 'after:shift_start'],
            'bio'                   => ['nullable', 'string', 'max:2000'],
            'photo'                 => ['nullable', 'image', 'max:2048'],
            'verification_document' => ['nullable', 'mimes:pdf,doc,docx', 'max:4096'],
        ];
    }
}
