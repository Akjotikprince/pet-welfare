<?php

namespace Tests\Feature;

use App\Models\Adoption;
use App\Models\FoundPet;
use App\Models\LostPet;
use App\Models\User;
use App\Models\Vet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetWelfareTest extends TestCase
{
    use RefreshDatabase;

    public function test_controllers_return_views_and_pass_data_from_browser_link_via_route(): void
    {
        $response = $this->get('/greeting/Mehedi');

        $response->assertStatus(200);
        $response->assertViewIs('greeting');
        $response->assertViewHas('name', 'Mehedi');
        $response->assertSee('Mehedi');
    }

    public function test_lost_pet_detail_route_passes_browser_link_parameter_to_view(): void
    {
        $user = User::factory()->create();
        $pet = LostPet::create([
            'user_id' => $user->id,
            'pet_name' => 'Max',
            'species' => 'Dog',
            'breed' => 'Golden Retriever',
            'color' => 'Golden',
            'age' => '2 years',
            'location' => 'Central Park',
            'description' => 'Friendly dog',
            'status' => 'lost',
        ]);

        $response = $this->get("/lost-pets/{$pet->id}");

        $response->assertStatus(200);
        $response->assertViewIs('lost.show');
        $response->assertViewHas('pet');
        $response->assertSee('Max');
        $response->assertSee('LostPetController@show');
    }

    public function test_found_pet_detail_route_passes_browser_link_parameter_to_view(): void
    {
        $user = User::factory()->create();
        $pet = FoundPet::create([
            'user_id' => $user->id,
            'species' => 'Cat',
            'breed' => 'Calico',
            'color' => 'Orange',
            'location' => 'Library entrance',
            'description' => 'Timid cat',
        ]);

        $response = $this->get("/found-pets/{$pet->id}");

        $response->assertStatus(200);
        $response->assertViewIs('found.show');
        $response->assertSee('Library entrance');
        $response->assertSee('FoundPetController@show');
    }

    public function test_adoption_and_vet_detail_routes_pass_browser_link_parameter_to_view(): void
    {
        $adoption = Adoption::create([
            'pet_name' => 'Charlie',
            'breed' => 'Beagle',
            'age' => '8 months',
            'description' => 'Playful pup',
            'status' => 'available',
        ]);
        $vet = Vet::create([
            'clinic_name' => 'Pet Care Hospital',
            'doctor_name' => 'Robert Vet',
            'phone' => '+1 555-0199',
            'address' => '123 Animal Kingdom Way',
        ]);

        $this->get("/adoption/{$adoption->id}")
            ->assertStatus(200)
            ->assertViewIs('adoption.show')
            ->assertSee('Charlie')
            ->assertSee('AdoptionController@show');

        $this->get("/veterinarians/{$vet->id}")
            ->assertStatus(200)
            ->assertViewIs('vets.show')
            ->assertSee('Pet Care Hospital')
            ->assertSee('VetController@show');
    }

    public function test_public_pages_load(): void
    {
        foreach (['/', '/login', '/register', '/lost-pets', '/found-pets', '/adoption', '/veterinarians', '/forum'] as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_guests_are_redirected_to_login_for_protected_pages(): void
    {
        foreach (['/dashboard', '/profile', '/lost-pets/create', '/found-pets/create', '/adoption/create', '/forum/create', '/admin'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_user_can_register_and_login(): void
    {
        $this->post('/register', [
            'name' => 'New Member',
            'email' => 'new@example.com',
            'password' => 'secret123',
            'role' => 'volunteer',
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('users', ['email' => 'new@example.com', 'role' => 'volunteer']);

        $this->post('/login', ['email' => 'new@example.com', 'password' => 'secret123'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_logged_in_user_can_report_a_lost_pet(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/lost-pets', [
            'pet_name' => 'Bella',
            'species' => 'Cat',
            'location' => 'Oak Street',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('lost_pets', ['pet_name' => 'Bella', 'user_id' => $user->id, 'status' => 'lost']);
    }

    public function test_only_admin_can_open_the_admin_panel(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->get('/admin')->assertRedirect('/dashboard');
        $this->actingAs($admin)->get('/admin')->assertStatus(200)->assertViewIs('admin.dashboard');
    }

    public function test_only_vets_and_admins_can_register_a_clinic(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $vet = User::factory()->create(['role' => 'vet']);
        $data = [
            'clinic_name' => 'Happy Paws',
            'doctor_name' => 'Sarah',
            'phone' => '+1 555-0245',
            'address' => 'Bark Avenue',
        ];

        $this->actingAs($user)->post('/veterinarians', $data)->assertStatus(403);
        $this->actingAs($vet)->post('/veterinarians', $data)->assertRedirect('/veterinarians');
        $this->assertDatabaseHas('vets', ['clinic_name' => 'Happy Paws']);
    }
}
