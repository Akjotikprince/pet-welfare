<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * AuthController
 *
 * Manages user authentication: showing login/register forms, validating
 * credentials, creating new accounts, and logging out securely.
 */
class AuthController extends Controller
{
    /**
     * Show the login form page (`resources/views/auth/login.blade.php`).
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Validate login credentials and start an authenticated session.
     */
    public function login(Request $request)
    {
        // Ensure both email and password were submitted.
        $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ], [
            'email.required' => 'Please fill in all fields.',
            'password.required' => 'Please fill in all fields.',
        ]);

        // Look up the user by their trimmed email address.
        $user = User::where('email', trim($request->email))->first();

        if (! $user) {
            return back()->withErrors(['email' => 'No account found with this email.'])->onlyInput('email');
        }

        // Verify the password hash and log the user in.
        if (! Auth::attempt(['email' => $user->email, 'password' => $request->password])) {
            return back()->withErrors(['password' => 'Invalid password.'])->onlyInput('email');
        }

        // Regenerate the session ID to prevent session fixation attacks.
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success_message', 'Welcome back, ' . $user->name . '!');
    }

    /**
     * Show the account registration form (`resources/views/auth/register.blade.php`).
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Validate registration inputs, create a new User record, and redirect to login.
     * Note: Public registration only allows 'user', 'volunteer', or 'vet' (never 'admin').
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'role' => ['required', 'in:user,volunteer,vet'],
        ], [
            'name.required' => 'Please fill in all fields.',
            'email.required' => 'Please fill in all fields.',
            'password.required' => 'Please fill in all fields.',
            'role.required' => 'Please fill in all fields.',
            'email.email' => 'Invalid email format.',
            'email.unique' => 'An account with this email already exists.',
            'password.min' => 'Password must be at least 6 characters long.',
            'role.in' => 'Invalid role selected.',
        ]);

        // Create the user with a securely hashed password.
        User::create([
            'name' => trim($request->name),
            'email' => trim($request->email),
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('login')
            ->with('success_message', 'Registration successful! You can now log in.');
    }

    /**
     * Log the user out, clear their session, and regenerate the CSRF token.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success_message', 'You have successfully logged out.');
    }
}
