<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Models\FoundPet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * FoundPetController
 *
 * Handles browsing, filtering, viewing details, and submitting spotted/found pet reports.
 */
class FoundPetController extends Controller
{
    use HandlesImageUpload;

    /**
     * List all spotted/found pet reports with optional species, location,
     * and keyword filters (`resources/views/found/index.blade.php`).
     */
    public function index(Request $request)
    {
        $filter_species = trim((string) $request->query('species', ''));
        $filter_location = trim((string) $request->query('location', ''));
        $search_query = trim((string) $request->query('search', ''));

        // Eager-load `user` so reporter contact details are readily available.
        $found_pets = FoundPet::with('user')
            ->when($filter_species !== '', fn ($q) => $q->where('species', $filter_species))
            ->when($filter_location !== '', fn ($q) => $q->where('location', 'like', "%{$filter_location}%"))
            ->when($search_query !== '', function ($q) use ($search_query) {
                $q->where(function ($w) use ($search_query) {
                    $w->where('breed', 'like', "%{$search_query}%")
                        ->orWhere('description', 'like', "%{$search_query}%");
                });
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('found.index', compact('found_pets', 'filter_species', 'filter_location', 'search_query'));
    }

    /**
     * Show the full details of a single spotted pet report.
     * Assignment demo: /found-pets/{id} -> FoundPetController@show($id) -> found/show.blade.php
     */
    public function show($id)
    {
        $pet = FoundPet::with('user')->findOrFail($id);

        return view('found.show', compact('pet'));
    }

    /**
     * Display the form to report a spotted/found pet (`resources/views/found/create.blade.php`).
     */
    public function create()
    {
        return view('found.create');
    }

    /**
     * Validate the submitted form, upload an optional photo, save the FoundPet record,
     * and redirect back to the user's dashboard.
     */
    public function store(Request $request)
    {
        $required = 'Species and Spotted Location are required.';

        $request->validate([
            'species' => ['required', 'max:100'],
            'breed' => ['nullable', 'max:100'],
            'color' => ['nullable', 'max:100'],
            'location' => ['required', 'max:255'],
            'description' => ['nullable'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ], [
            'species.required' => $required,
            'location.required' => $required,
            'image.image' => 'Failed to upload image. Only JPG, PNG, GIF, and WEBP formats are allowed.',
            'image.mimes' => 'Failed to upload image. Only JPG, PNG, GIF, and WEBP formats are allowed.',
            'image.uploaded' => 'Failed to upload image. Only JPG, PNG, GIF, and WEBP formats are allowed.',
        ]);

        // Save the spotted pet sighting linked to the reporting user.
        FoundPet::create([
            'user_id' => Auth::id(),
            'species' => $request->species,
            'breed' => trim((string) $request->breed),
            'color' => trim((string) $request->color),
            'location' => trim($request->location),
            'description' => trim((string) $request->description),
            'image' => $this->storePetImage($request->file('image')),
        ]);

        return redirect()->route('dashboard')
            ->with('success_message', 'Found/Spotted pet report submitted successfully!');
    }
}
