<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adoption;

/**
 * Admin\AdoptionController
 *
 * Allows administrators to review adoption listings, toggle availability
 * ('available' <-> 'adopted'), and delete listings.
 */
class AdoptionController extends Controller
{
    /**
     * Display all adoption listings newest-first (`resources/views/admin/adoptions.blade.php`).
     */
    public function index()
    {
        $all_adoptions = Adoption::orderBy('id', 'desc')->get();

        return view('admin.adoptions', compact('all_adoptions'));
    }

    /**
     * Toggle an adoption listing's status between 'available' and 'adopted'.
     */
    public function toggle(Adoption $adoption)
    {
        $adoption->update(['status' => $adoption->status === 'available' ? 'adopted' : 'available']);

        return redirect()->route('admin.adoptions')
            ->with('success_message', 'Adoption listing status updated successfully!');
    }

    /**
     * Permanently delete an adoption listing.
     */
    public function destroy(Adoption $adoption)
    {
        $adoption->delete();

        return redirect()->route('admin.adoptions')
            ->with('success_message', 'Adoption listing deleted successfully!');
    }
}
