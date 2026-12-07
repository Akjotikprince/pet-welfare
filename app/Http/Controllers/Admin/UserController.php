<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Admin\UserController
 *
 * Enables administrators to list all users, change user roles,
 * and delete accounts (except their own).
 */
class UserController extends Controller
{
    /**
     * Display all registered users sorted alphabetically (`resources/views/admin/users.blade.php`).
     */
    public function index()
    {
        $users = User::orderBy('name', 'asc')->get();

        return view('admin.users', compact('users'));
    }

    /**
     * Update the selected user's role ('user', 'volunteer', 'vet', or 'admin').
     */
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', 'in:user,volunteer,vet,admin'],
        ], [
            'role.in' => 'Invalid role selected.',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->route('admin.users')
            ->with('success_message', 'User role updated successfully!');
    }

    /**
     * Delete a user account and all their linked reports/posts via database cascade.
     */
    public function destroy(Request $request, User $user)
    {
        // Safety guard: prevent an admin from deleting their own currently signed-in account.
        if ($user->id === $request->user()->id) {
            return redirect()->route('admin.users')
                ->with('error_message', 'You cannot delete your own admin account.');
        }

        // Reports and posts are removed too (ON DELETE CASCADE on the foreign keys).
        $user->delete();

        return redirect()->route('admin.users')
            ->with('success_message', 'User and all associated reports/posts deleted successfully!');
    }
}
