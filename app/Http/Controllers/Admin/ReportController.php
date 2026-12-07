<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoundPet;
use App\Models\LostPet;

/**
 * Admin\ReportController
 *
 * Allows administrators to moderate Lost Pet and Found/Spotted Pet reports:
 * viewing all submissions, toggling lost/found status, and deleting reports.
 */
class ReportController extends Controller
{
    /**
     * Load all lost and spotted pet reports with their authors (`resources/views/admin/reports.blade.php`).
     */
    public function index()
    {
        $all_lost = LostPet::with('user')->orderBy('id', 'desc')->get();
        $all_found = FoundPet::with('user')->orderBy('id', 'desc')->get();

        return view('admin.reports', compact('all_lost', 'all_found'));
    }

    /**
     * Toggle a lost pet report's status between 'lost' and 'found'.
     */
    public function toggleLost(LostPet $lostPet)
    {
        $lostPet->update(['status' => $lostPet->status === 'lost' ? 'found' : 'lost']);

        return redirect()->route('admin.reports')
            ->with('success_message', 'Lost pet report status updated successfully!');
    }

    /**
     * Permanently delete a lost pet report from the database.
     */
    public function destroyLost(LostPet $lostPet)
    {
        $lostPet->delete();

        return redirect()->route('admin.reports')
            ->with('success_message', 'Lost pet report deleted successfully!');
    }

    /**
     * Permanently delete a spotted/found pet report from the database.
     */
    public function destroyFound(FoundPet $foundPet)
    {
        $foundPet->delete();

        return redirect()->route('admin.reports')
            ->with('success_message', 'Spotted/Found pet report deleted successfully!');
    }
}
