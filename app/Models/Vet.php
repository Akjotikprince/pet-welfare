<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Vet Model
 *
 * Maps to the `vets` table and stores registered veterinary clinics and doctors.
 */
class Vet extends Model
{
    /**
     * Fields allowed for mass assignment when registering a veterinary clinic.
     *
     * - clinic_name: Official name of the veterinary clinic or hospital
     * - doctor_name: Attending veterinarian's name
     * - phone: Contact phone number for emergencies and appointments
     * - address: Street address of the clinic
     *
     * @var list<string>
     */
    protected $fillable = [
        'clinic_name',
        'doctor_name',
        'phone',
        'address',
    ];
}
