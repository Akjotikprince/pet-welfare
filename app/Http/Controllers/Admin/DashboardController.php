<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adoption;
use App\Models\FoundPet;
use App\Models\ForumPost;
use App\Models\LostPet;
use App\Models\User;
use App\Models\Vet;

/**
 * Admin\DashboardController
 *
 * Displays overall platform statistics and the 5 most recently registered users
 * inside the protected Admin Panel.
 */
class DashboardController extends Controller
{
    /**
     * Gather total record counts across all tables and render `resources/views/admin/dashboard.blade.php`.
     */
    public function index()
    {
        // Aggregate counts for the 6 admin summary cards.
        $users_count = User::count();
        $lost_count = LostPet::count();
        $found_count = FoundPet::count();
        $adopt_count = Adoption::count();
        $forum_count = ForumPost::count();
        $vets_count = Vet::count();

        // Fetch the 5 latest registered users for quick review.
        $recent_users = User::orderBy('id', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'users_count',
            'lost_count',
            'found_count',
            'adopt_count',
            'forum_count',
            'vets_count',
            'recent_users'
        ));
    }
}
