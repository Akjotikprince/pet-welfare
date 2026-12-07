<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Models\LostPet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * LostPetController
 *
 * Handles browsing, filtering, viewing details, and submitting missing pet reports.
 */
class LostPetController extends Controller
{
    use HandlesImageUpload;

    /**
     * List all active ('lost') pet reports with optional species, location,
     * and keyword filters (`resources/views/lost/index.blade.php`).
     */
    public function index(Request $request)
    {
        $filter_species = trim((string) $request->query('species', ''));
        $filter_location = trim((string) $request->query('location', ''));
        $search_query = trim((string) $request->query('search', ''));

        // Eager-load `user` to avoid extra queries when rendering owner names/emails.
        $lost_pets = LostPet::with('user')
            ->where('status', 'lost')
            ->when($filter_species !== '', fn ($q) => $q->where('species', $filter_species))
            ->when($filter_location !== '', fn ($q) => $q->where('location', 'like', "%{$filter_location}%"))
            ->when($search_query !== '', function ($q) use ($search_query) {
                $q->where(function ($w) use ($search_query) {
                    $w->where('pet_name', 'like', "%{$search_query}%")
                        ->orWhere('breed', 'like', "%{$search_query}%")
                        ->orWhere('description', 'like', "%{$search_query}%");
                });
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('lost.index', compact('lost_pets', 'filter_species', 'filter_location', 'search_query'));
    }

    /**
     * Show the full details of a single lost pet report.
     * Assignment demo: /lost-pets/{id} -> LostPetController@show($id) -> lost/show.blade.php
     */
    public function show($id)
    {
        $pet = LostPet::with('user')->findOrFail($id);

        return view('lost.show', compact('pet'));
    }

    /**
     * Display the form to report a missing pet (`resources/views/lost/create.blade.php`).
     */
    public function create()
    {
        return view('lost.create');
    }

    /**
     * Validate the submitted form, store an optional photo, save the LostPet record,
     * and redirect the user back to their dashboard.
     */
    public function store(Request $request)
    {
        $required = 'Pet Name, Species, and Last Seen Location are required fields.';

        $request->validate([
            'pet_name' => ['required', 'max:100'],
            'species' => ['required', 'max:50'],
            'breed' => ['nullable', 'max:100'],
            'color' => ['nullable', 'max:100'],
            'age' => ['nullable', 'max:50'],
            'location' => ['required', 'max:255'],
            'description' => ['nullable'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ], [
            'pet_name.required' => $required,
            'species.required' => $required,
            'location.required' => $required,
            'image.image' => 'Failed to upload image. Only JPG, PNG, GIF, and WEBP formats are allowed.',
            'image.mimes' => 'Failed to upload image. Only JPG, PNG, GIF, and WEBP formats are allowed.',
            'image.uploaded' => 'Failed to upload image. Only JPG, PNG, GIF, and WEBP formats are allowed.',
        ]);

        // Create the lost pet record linked to the currently logged-in user.
        LostPet::create([
            'user_id' => Auth::id(),
            'pet_name' => trim($request->pet_name),
            'species' => $request->species,
            'breed' => trim((string) $request->breed),
            'color' => trim((string) $request->color),
            'age' => trim((string) $request->age),
            'location' => trim($request->location),
            'description' => trim((string) $request->description),
            'image' => $this->storePetImage($request->file('image')),
            'status' => 'lost',
        ]);

        return redirect()->route('dashboard')
            ->with('success_message', 'Lost pet report submitted successfully!');
    }
}
