<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model
 *
 * Represents a registered member on the PetWelfare platform.
 * Supports four roles: 'user', 'volunteer', 'vet', and 'admin'.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that can be mass-assigned using User::create() or $user->update().
     *
     * - name: Full display name of the user
     * - email: Unique email address used for login
     * - password: User password (automatically hashed via casts() below)
     * - role: Permission level ('user', 'volunteer', 'vet', or 'admin')
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Relationship: A user can submit many lost pet reports (One-to-Many).
     */
    public function lostPets()
    {
        return $this->hasMany(LostPet::class);
    }

    /**
     * Relationship: A user can submit many found/spotted pet reports (One-to-Many).
     */
    public function foundPets()
    {
        return $this->hasMany(FoundPet::class);
    }

    /**
     * Relationship: A user can publish many community forum posts (One-to-Many).
     */
    public function forumPosts()
    {
        return $this->hasMany(ForumPost::class);
    }

    /**
     * Attributes hidden when the model is converted to an array or JSON
     * so sensitive credentials are never exposed.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute type casting rules.
     * 'password' => 'hashed' automatically hashes plain passwords on save.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
