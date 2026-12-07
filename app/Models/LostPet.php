<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * LostPet Model
 *
 * Maps to the `lost_pets` table and stores missing pet reports submitted by users.
 */
class LostPet extends Model
{
    /**
     * Fields allowed for mass assignment when creating or updating a lost pet report.
     *
     * - user_id: Foreign key linking to the owner who posted the report
     * - pet_name, species, breed, color, age: Descriptive details of the missing pet
     * - location: Last seen area or address
     * - description: Distinguishing marks, collar info, or behavior notes
     * - image: Uploaded filename saved inside public/uploads/pets
     * - status: Current state ('lost' or 'found')
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'pet_name',
        'species',
        'breed',
        'color',
        'age',
        'location',
        'description',
        'image',
        'status',
    ];

    /**
     * Relationship: Each lost pet report belongs to the User who submitted it (Inverse One-to-Many).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
