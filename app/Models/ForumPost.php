<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * ForumPost Model
 *
 * Maps to the `forum_posts` table and stores community discussion topics.
 */
class ForumPost extends Model
{
    /**
     * Fields allowed for mass assignment when publishing a forum topic.
     *
     * - user_id: Foreign key of the author in the `users` table
     * - title: Discussion headline
     * - content: Full body text of the post
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'content',
    ];

    /**
     * Relationship: Each forum post belongs to its author User (Inverse One-to-Many).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
