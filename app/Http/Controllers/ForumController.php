<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * ForumController
 *
 * Manages the Community Forum where members ask questions and share pet care advice.
 */
class ForumController extends Controller
{
    /**
     * Display all community forum posts newest-first with author details
     * (`resources/views/forum/index.blade.php`).
     */
    public function index()
    {
        // Eager-load the author User so we can show their name and role badge.
        $posts = ForumPost::with('user')->orderBy('id', 'desc')->get();

        return view('forum.index', compact('posts'));
    }

    /**
     * Show the form to write a new forum discussion post (`resources/views/forum/create.blade.php`).
     */
    public function create()
    {
        return view('forum.create');
    }

    /**
     * Validate and publish a new ForumPost authored by the currently logged-in user.
     */
    public function store(Request $request)
    {
        $required = 'Both Title and Content are required to submit a post.';

        $request->validate([
            'title' => ['required', 'max:255'],
            'content' => ['required'],
        ], [
            'title.required' => $required,
            'content.required' => $required,
        ]);

        // Save the forum topic under the authenticated user's ID.
        ForumPost::create([
            'user_id' => Auth::id(),
            'title' => trim($request->title),
            'content' => trim($request->content),
        ]);

        return redirect()->route('forum.index')
            ->with('success_message', 'Your forum post has been published successfully!');
    }
}
