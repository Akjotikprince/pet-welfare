<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

/**
 * DashboardController
 *
 * Displays the personal dashboard for the currently logged-in user.
 */
class DashboardController extends Controller
{
    /**
     * Load the authenticated user's own lost reports, spotted reports, and forum posts,
     * along with summary counts, and render `resources/views/dashboard.blade.php`.
     */
    public function index()
    {
        $user = Auth::user();

        // Use Eloquent relationships defined in App\Models\User to fetch only this user's records.
        $my_lost_pets = $user->lostPets()->orderBy('id', 'desc')->get();
        $my_found_pets = $user->foundPets()->orderBy('id', 'desc')->get();
        $my_posts = $user->forumPosts()->orderBy('id', 'desc')->get();

        // Compute badge totals displayed in the user's profile sidebar.
        $lost_count = $my_lost_pets->count();
        $found_count = $my_found_pets->count();
        $post_count = $my_posts->count();

        return view('dashboard', compact(
            'user',
            'lost_count',
            'found_count',
            'post_count',
            'my_lost_pets',
            'my_found_pets',
            'my_posts'
        ));
    }
}
