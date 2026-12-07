<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumPost;

/**
 * Admin\ForumController
 *
 * Allows administrators to moderate community forum threads and remove
 * inappropriate or spam posts.
 */
class ForumController extends Controller
{
    /**
     * List all forum posts with author details (`resources/views/admin/forum.blade.php`).
     */
    public function index()
    {
        $all_posts = ForumPost::with('user')->orderBy('id', 'desc')->get();

        return view('admin.forum', compact('all_posts'));
    }

    /**
     * Permanently delete a forum post thread.
     */
    public function destroy(ForumPost $forumPost)
    {
        $forumPost->delete();

        return redirect()->route('admin.forum')
            ->with('success_message', 'Forum post deleted successfully!');
    }
}
