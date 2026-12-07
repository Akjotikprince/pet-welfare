<?php

namespace Database\Seeders;

use App\Models\Adoption;
use App\Models\FoundPet;
use App\Models\ForumPost;
use App\Models\LostPet;
use App\Models\User;
use App\Models\Vet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with the demo data of the PetWelfare platform.
     */
    public function run(): void
    {
        // Already seeded
        if (User::exists()) {
            return;
        }

        // 1. Users
        $admin = User::create([
            'name' => 'Admin Administrator',
            'email' => 'admin@petwelfare.org',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
        $vet = User::create([
            'name' => 'Dr. Robert Vet',
            'email' => 'robert@petcare.com',
            'password' => Hash::make('vet1234'),
            'role' => 'vet',
        ]);
        $jane = User::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => Hash::make('jane123'),
            'role' => 'user',
        ]);
        $mike = User::create([
            'name' => 'Mike Volunteer',
            'email' => 'mike@helper.org',
            'password' => Hash::make('mike123'),
            'role' => 'volunteer',
        ]);

        // 2. Vets
        Vet::create([
            'clinic_name' => 'Pet Care Hospital',
            'doctor_name' => 'Robert Vet',
            'phone' => '+1 555-0199',
            'address' => '123 Animal Kingdom Way, Metro City',
        ]);
        Vet::create([
            'clinic_name' => 'Happy Paws Veterinary Clinic',
            'doctor_name' => 'Sarah Jenkins',
            'phone' => '+1 555-0245',
            'address' => '456 Bark Avenue, Westside District',
        ]);

        // 3. Adoptions
        Adoption::create([
            'pet_name' => 'Charlie',
            'breed' => 'Beagle Puppy',
            'age' => '8 months',
            'image' => '',
            'description' => 'Charlie is a high-energy pup who loves playing fetch and cuddles. Fully house-trained.',
            'status' => 'available',
        ]);
        Adoption::create([
            'pet_name' => 'Luna',
            'breed' => 'Persian Cat',
            'age' => '2 years',
            'image' => '',
            'description' => 'Luna is a calm, quiet cat who loves sitting on sunny window sills. Fully vaccinated.',
            'status' => 'available',
        ]);
        Adoption::create([
            'pet_name' => 'Rocky',
            'breed' => 'Holland Lop Rabbit',
            'age' => '1 year',
            'image' => '',
            'description' => 'Rocky loves carrots and chewing cardboard boxes. Very quiet and low-maintenance companion.',
            'status' => 'available',
        ]);

        // 4. Lost pets
        LostPet::create([
            'user_id' => $jane->id,
            'pet_name' => 'Max',
            'species' => 'Dog',
            'breed' => 'Golden Retriever',
            'color' => 'Golden',
            'age' => '2 years',
            'location' => 'Central Park near the fountain',
            'description' => 'Wearing a red collar, very friendly but might bark if scared.',
            'image' => '',
            'status' => 'lost',
        ]);
        LostPet::create([
            'user_id' => $jane->id,
            'pet_name' => 'Bella',
            'species' => 'Cat',
            'breed' => 'Siamese',
            'color' => 'Cream & Brown',
            'age' => '1 year',
            'location' => 'Oak Street Sector 5',
            'description' => 'Blue eyes, vocal, has a small nick on her left ear.',
            'image' => '',
            'status' => 'lost',
        ]);

        // 5. Found pets
        FoundPet::create([
            'user_id' => $mike->id,
            'species' => 'Dog',
            'breed' => 'German Shepherd mix',
            'color' => 'Black & Tan',
            'location' => 'Spotted near the subway entrance on 5th Avenue',
            'description' => "Very energetic, didn't have a collar. Seemed to be chasing squirrels.",
            'image' => '',
        ]);
        FoundPet::create([
            'user_id' => $mike->id,
            'species' => 'Cat',
            'breed' => 'Calico cat',
            'color' => 'Orange, Black & White',
            'location' => 'Spotted near the public library dumpster',
            'description' => "Timid cat, wouldn't come near. Kept meowing near the bushes.",
            'image' => '',
        ]);

        // 6. Forum posts
        ForumPost::create([
            'user_id' => $jane->id,
            'title' => 'Tips for a first-time dog owner?',
            'content' => 'Hey guys! I just adopted a 3-month-old Beagle puppy and I am a bit overwhelmed. Any advice on house training and feeding schedules would be highly appreciated!',
        ]);
        ForumPost::create([
            'user_id' => $vet->id,
            'title' => 'Common signs of dehydration in pets during summer',
            'content' => 'Hello community, as the summer temperatures rise, please keep an eye out for signs of dehydration in your dogs and cats: excessive panting, dry nose/gums, lethargy, and loss of appetite. Ensure they always have access to fresh, cool water!',
        ]);
    }
}
