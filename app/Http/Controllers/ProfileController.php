<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * ProfileController
 *
 * Allows an authenticated user to view and update their personal profile
 * (name, email, and optional password change).
 */
class ProfileController extends Controller
{
    /**
     * Show the profile settings form (`resources/views/profile.blade.php`).
     */
    public function edit()
    {
        $user = Auth::user();

        return view('profile', compact('user'));
    }

    /**
     * Validate and save updated profile fields for the logged-in user.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Ignore the current user's own ID when checking email uniqueness.
        $request->validate([
            'name' => ['required'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password_new' => ['nullable', 'min:6'],
            'password_confirm' => ['nullable', 'required_with:password_new', 'same:password_new'],
        ], [
            'name.required' => 'Name and Email are required fields.',
            'email.required' => 'Name and Email are required fields.',
            'email.email' => 'Invalid email format.',
            'email.unique' => 'This email is already in use by another account.',
            'password_new.min' => 'New password must be at least 6 characters long.',
            'password_confirm.required_with' => 'New passwords do not match.',
            'password_confirm.same' => 'New passwords do not match.',
        ]);

        $user->name = trim($request->name);
        $user->email = trim($request->email);

        // Only update the password if the user entered a new one.
        if ($request->filled('password_new')) {
            $user->password = $request->password_new; // hashed automatically by the User model cast
        }

        $user->save();

        return redirect()->route('profile')
            ->with('success_message', 'Profile settings updated successfully!');
    }
}
