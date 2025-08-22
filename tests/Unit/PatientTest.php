<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PatientTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Création du rôle admin ou infirmier selon le besoin
        $role = Role::factory()->create(['nom' => 'infirmier']);

        // Création d'un utilisateur authentifié
        $this->user = User::factory()->create([
            'role_id' => $role->id,
            'mot_de_passe' => Hash::make('password123'),
        ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_create_patient()
    {
        $response = $this->postJson('/api/patients', []);
        $response->assertStatus(401);
    }

    /** @test */
    public function authenticated_user_can_create_patient()
    {
        $patientData = [
            'nom' => 'Doe',
            'prenom' => 'Jane',
            'email' => 'jane@test.com',
            'telephone' => '690000001',
            'adresse' => 'Yaoundé',
            'date_naissance' => '1995-05-20',
            'sexe' => 'F',
        ];

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/patients', $patientData);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'patient' => [
                         'nom' => 'Doe',
                         'prenom' => 'Jane',
                         'email' => 'jane@test.com',
                     ],
                 ]);
    }

    /** @test */
    public function authenticated_user_can_view_patient()
    {
        $patient = Patient::factory()->create();

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson("/api/patients/{$patient->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'patient' => [
                         'id' => $patient->id,
                     ],
                 ]);
    }

    /** @test */
    public function authenticated_user_can_update_patient()
    {
        $patient = Patient::factory()->create();

        $updateData = ['adresse' => 'Douala'];

        $response = $this->actingAs($this->user, 'sanctum')
            ->putJson("/api/patients/{$patient->id}", $updateData);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'patient' => [
                         'id' => $patient->id,
                         'adresse' => 'Douala',
                     ],
                 ]);
    }

    /** @test */
    public function authenticated_user_can_delete_patient()
    {
        $patient = Patient::factory()->create();

        $response = $this->actingAs($this->user, 'sanctum')
            ->deleteJson("/api/patients/{$patient->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Patient supprimé avec succès',
                 ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_view_patient()
    {
        $patient = Patient::factory()->create();

        $response = $this->getJson("/api/patients/{$patient->id}");
        $response->assertStatus(401);
    }
}
