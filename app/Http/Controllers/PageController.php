<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    // Home: sab sy ziyada tajurba wale 4 doctors
    public function home(): View
    {
        $featuredDoctors = Doctor::with('user')
            ->orderByDesc('experience_years')
            ->take(4)
            ->get()
            ->map(fn ($d) => $d->toCard());

        return view('home', compact('featuredDoctors'));
    }

    // Public Doctors list: search + specialty filter + pagination
    public function doctors(Request $request): View
    {
        $query = Doctor::with('user');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('qualification', 'like', "%{$search}%")
                  ->orWhere('specialty', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('specialty')) {
            $query->where('specialty', $request->specialty);
        }

        $doctors = $query->orderBy('id')->paginate(9)->withQueryString()
            ->through(fn ($d) => $d->toCard());

        $specialtiesList = Doctor::distinct()->orderBy('specialty')->pluck('specialty');

        return view('pages.doctors.index', compact('doctors', 'specialtiesList'));
    }

    // Aik doctor ka detail page
    public function doctorShow(Doctor $doctor): View
    {
        $doctor->load('user');

        return view('pages.doctors.show', compact('doctor'));
    }
}
