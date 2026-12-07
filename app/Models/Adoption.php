<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Adoption Model
 *
 * Maps to the `adoptions` table and stores rescue pets listed for adoption.
 */
class Adoption extends Model
{
    /**
     * Fields allowed for mass assignment when creating or updating an adoption listing.
     *
     * - pet_name, breed, age: Basic profile of the pet seeking a home
     * - image: Uploaded filename saved inside public/uploads/pets
     * - description: Temperament, vaccination status, and care details
     * - status: Availability state ('available' or 'adopted')
     *
     * @var list<string>
     */
    protected $fillable = [
        'pet_name',
        'breed',
        'age',
        'image',
        'description',
        'status',
    ];
}
