<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * FoundPet Model
 *
 * Maps to the `found_pets` table and stores sightings of stray or spotted pets.
 */
class FoundPet extends Model
{
    /**
     * Fields allowed for mass assignment when reporting a spotted pet.
     *
     * - user_id: Foreign key linking to the user who spotted the animal
     * - species, breed, color: Physical characteristics of the spotted pet
     * - location: Area where the pet was seen
     * - description: Extra notes on condition or behavior
     * - image: Uploaded filename saved inside public/uploads/pets
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'species',
        'breed',
        'color',
        'location',
        'description',
        'image',
    ];

    /**
     * Relationship: Each spotted pet report belongs to the User who reported it (Inverse One-to-Many).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
