<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Laravel\Sanctum\Sanctum;



class UserTest extends TestCase
{
   use RefreshDatabase;

    /**
     * Préparer la base pour chaque test.
     */
    public function setUp(): void
    {
        parent::setUp();

        // Créer un rôle pour les utilisateurs
        Role::factory()->create([
            'id' => 1,
            'nom' => 'Patient'
        ]);
    }

    /** @test */
    public function user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'nom' => 'Doe',
            'prenom' => 'John',
            'email' => 'john@test.com',
            'mot_de_passe' => 'password123',
            'mot_de_passe_confirmation' => 'password123',
            'role_id' => 1
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success',
                     'user' => [
                         'id', 'nom', 'prenom', 'email', 'role_id', 'created_at', 'updated_at'
                     ]
                 ]);

        $this->assertDatabaseHas('users', [
            'email' => 'john@test.com'
        ]);
    }

    /** @test */
    public function user_can_login()
    {
        // Créer un utilisateur existant
        $user = User::factory()->create([
            'role_id' => 1,
            'mot_de_passe' => bcrypt('password123')
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'mot_de_passe' => 'password123'
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'user' => [
                         'id', 'nom', 'prenom', 'email', 'role_id', 'created_at', 'updated_at'
                     ],
                     'token'
                 ]);
    }

    /** @test */
    public function authenticated_user_can_access_profile()
    {
        $user = User::factory()->create(['role_id' => 1]);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/profile');

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'user' => [
                         'id' => $user->id,
                         'email' => $user->email,
                     ]
                 ]);
    }

    /** @test */
    public function authenticated_user_can_logout()
    {
        $user = User::factory()->create(['role_id' => 1]);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/logout');

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Déconnecté avec succès'
                 ]);
    }
}
