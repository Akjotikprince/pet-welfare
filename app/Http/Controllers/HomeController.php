<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\FoundPet;
use App\Models\LostPet;
use Illuminate\Http\Request;

/**
 * HomeController
 *
 * Handles the public landing page and the assignment route-parameter demo page.
 */
class HomeController extends Controller
{
    /**
     * Display the home page with live platform statistics and the 3 newest items
     * from Lost Pets, Found Pets, and Adoption listings.
     */
    public function index()
    {
        // Count active items for the hero summary cards.
        $lost_count = LostPet::where('status', 'lost')->count();
        $found_count = FoundPet::count();
        $adoption_count = Adoption::where('status', 'available')->count();

        // Fetch the 3 most recent entries for each spotlight section on the landing page.
        $recent_lost = LostPet::where('status', 'lost')->orderBy('id', 'desc')->take(3)->get();
        $recent_found = FoundPet::orderBy('id', 'desc')->take(3)->get();
        $recent_adopt = Adoption::where('status', 'available')->orderBy('id', 'desc')->take(3)->get();

        // Pass all variables to resources/views/home.blade.php.
        return view('home', compact(
            'lost_count',
            'found_count',
            'adoption_count',
            'recent_lost',
            'recent_found',
            'recent_adopt'
        ));
    }

    /**
     * Assignment demo: Reads an optional `{name}` parameter from the URL
     * and passes it from Route -> Controller -> Blade view (`greeting.blade.php`).
     */
    public function greeting(Request $request, $name = 'Student')
    {
        return view('greeting', [
            'name' => trim($name),
            'fullUrl' => $request->fullUrl(),
        ]);
    }
}
