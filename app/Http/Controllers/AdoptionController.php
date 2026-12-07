<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Models\Adoption;
use Illuminate\Http\Request;

/**
 * AdoptionController
 *
 * Manages the Adoption Center: listing pets, filtering by status, viewing details,
 * adding new adoption listings, and processing adoption requests.
 */
class AdoptionController extends Controller
{
    use HandlesImageUpload;

    /**
     * List adoption listings with search and availability status filtering
     * (`resources/views/adoption/index.blade.php`).
     */
    public function index(Request $request)
    {
        $search_query = trim((string) $request->query('search', ''));
        // "available" is the default filter; choosing "All Pets" sends an empty status.
        $filter_status = $request->has('status') ? (string) $request->query('status') : 'available';

        $adoptions = Adoption::query()
            ->when($filter_status !== '', fn ($q) => $q->where('status', $filter_status))
            ->when($search_query !== '', function ($q) use ($search_query) {
                $q->where(function ($w) use ($search_query) {
                    $w->where('pet_name', 'like', "%{$search_query}%")
                        ->orWhere('breed', 'like', "%{$search_query}%")
                        ->orWhere('description', 'like', "%{$search_query}%");
                });
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('adoption.index', compact('adoptions', 'search_query', 'filter_status'));
    }

    /**
     * Show the full adoption profile for a specific pet.
     * Assignment demo: /adoption/{id} -> AdoptionController@show($id) -> adoption/show.blade.php
     */
    public function show($id)
    {
        $pet = Adoption::findOrFail($id);

        return view('adoption.show', compact('pet'));
    }

    /**
     * Display the form to list a pet for adoption (`resources/views/adoption/create.blade.php`).
     */
    public function create()
    {
        return view('adoption.create');
    }

    /**
     * Validate and save a new adoption listing with default status 'available'.
     */
    public function store(Request $request)
    {
        $required = 'Pet Name, Breed, and Age are required.';

        $request->validate([
            'pet_name' => ['required', 'max:100'],
            'breed' => ['required', 'max:100'],
            'age' => ['required', 'max:50'],
            'description' => ['nullable'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ], [
            'pet_name.required' => $required,
            'breed.required' => $required,
            'age.required' => $required,
            'image.image' => 'Failed to upload image. Only JPG, PNG, GIF, and WEBP formats are allowed.',
            'image.mimes' => 'Failed to upload image. Only JPG, PNG, GIF, and WEBP formats are allowed.',
            'image.uploaded' => 'Failed to upload image. Only JPG, PNG, GIF, and WEBP formats are allowed.',
        ]);

        // Store the adoption record and uploaded image (if provided).
        Adoption::create([
            'pet_name' => trim($request->pet_name),
            'breed' => trim($request->breed),
            'age' => trim($request->age),
            'image' => $this->storePetImage($request->file('image')),
            'description' => trim((string) $request->description),
            'status' => 'available',
        ]);

        return redirect()->route('adoption.index')
            ->with('success_message', 'Pet listed for adoption successfully!');
    }

    /**
     * Process an adoption request by marking the selected pet's status as 'adopted'.
     */
    public function adopt(Adoption $adoption)
    {
        $adoption->update(['status' => 'adopted']);

        return redirect()->route('adoption.index')
            ->with('success_message', 'Congratulations! Your adoption request was recorded, and the pet is now marked as Adopted!');
    }
}
