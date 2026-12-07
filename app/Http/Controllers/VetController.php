<?php

namespace App\Http\Controllers;

use App\Models\Vet;
use Illuminate\Http\Request;

/**
 * VetController
 *
 * Manages the Veterinarian Directory: searching clinics, viewing a clinic's
 * detail page, and allowing verified vets/admins to register new clinics.
 */
class VetController extends Controller
{
    /**
     * Display the veterinarian directory with optional keyword search across
     * clinic name, doctor name, and address (`resources/views/vets/index.blade.php`).
     */
    public function index(Request $request)
    {
        $search_query = trim((string) $request->query('search', ''));

        $vets = Vet::query()
            ->when($search_query !== '', function ($q) use ($search_query) {
                $q->where(function ($w) use ($search_query) {
                    $w->where('clinic_name', 'like', "%{$search_query}%")
                        ->orWhere('doctor_name', 'like', "%{$search_query}%")
                        ->orWhere('address', 'like', "%{$search_query}%");
                });
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('vets.index', compact('vets', 'search_query'));
    }

    /**
     * Show details for a single veterinary clinic.
     * Assignment demo: /veterinarians/{id} -> VetController@show($id) -> vets/show.blade.php
     */
    public function show($id)
    {
        $vet = Vet::findOrFail($id);

        return view('vets.show', compact('vet'));
    }

    /**
     * Register a new veterinary clinic.
     * Role check: Only users with role 'vet' or 'admin' are permitted (403 otherwise).
     */
    public function store(Request $request)
    {
        // Enforce role-based access control for clinic registration.
        if (! in_array($request->user()->role, ['vet', 'admin'])) {
            abort(403, 'Only veterinarians and admins can register a clinic.');
        }

        $required = 'All fields are required to register a clinic.';

        $request->validate([
            'clinic_name' => ['required', 'max:150'],
            'doctor_name' => ['required', 'max:150'],
            'phone' => ['required', 'max:50'],
            'address' => ['required'],
        ], [
            'clinic_name.required' => $required,
            'doctor_name.required' => $required,
            'phone.required' => $required,
            'address.required' => $required,
        ]);

        // Create the Vet clinic record.
        Vet::create([
            'clinic_name' => trim($request->clinic_name),
            'doctor_name' => trim($request->doctor_name),
            'phone' => trim($request->phone),
            'address' => trim($request->address),
        ]);

        return redirect()->route('vets.index')
            ->with('success_message', 'Veterinary clinic registered successfully!');
    }
}
