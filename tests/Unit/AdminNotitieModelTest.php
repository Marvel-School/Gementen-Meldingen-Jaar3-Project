<?php

namespace Tests\Unit;

use App\Models\AdminNotitie;
use App\Models\Klacht;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNotitieModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_notitie_has_correct_fillable_fields()
    {
        $fillable = [
            'klacht_id',
            'user_id',
            'notitie'
        ];

        $notitie = new AdminNotitie();
        $this->assertEquals($fillable, $notitie->getFillable());
    }

    public function test_admin_notitie_has_correct_casts()
    {
        $notitie = new AdminNotitie();
        $casts = $notitie->getCasts();

        $this->assertEquals('datetime', $casts['created_at']);
        $this->assertEquals('datetime', $casts['updated_at']);
    }

    public function test_admin_notitie_belongs_to_klacht()
    {
        $klacht = Klacht::factory()->create();
        $user = User::factory()->create();
        $notitie = AdminNotitie::factory()->create([
            'klacht_id' => $klacht->id,
            'user_id' => $user->id
        ]);

        $this->assertInstanceOf(Klacht::class, $notitie->klacht);
        $this->assertEquals($klacht->id, $notitie->klacht->id);
    }

    public function test_admin_notitie_belongs_to_user()
    {
        $klacht = Klacht::factory()->create();
        $user = User::factory()->create();
        $notitie = AdminNotitie::factory()->create([
            'klacht_id' => $klacht->id,
            'user_id' => $user->id
        ]);

        $this->assertInstanceOf(User::class, $notitie->user);
        $this->assertEquals($user->id, $notitie->user->id);
    }

    public function test_admin_notitie_automatically_sets_user_id_when_authenticated()
    {
        $klacht = Klacht::factory()->create();
        $user = User::factory()->create();
        
        // Simulate authenticated user
        $this->actingAs($user);

        $notitie = AdminNotitie::create([
            'klacht_id' => $klacht->id,
            'notitie' => 'Test notitie'
        ]);

        $this->assertEquals($user->id, $notitie->user_id);
    }

    public function test_admin_notitie_does_not_override_explicitly_set_user_id()
    {
        $klacht = Klacht::factory()->create();
        $authenticatedUser = User::factory()->create();
        $explicitUser = User::factory()->create();
        
        // Simulate authenticated user
        $this->actingAs($authenticatedUser);

        $notitie = AdminNotitie::create([
            'klacht_id' => $klacht->id,
            'user_id' => $explicitUser->id,
            'notitie' => 'Test notitie'
        ]);

        // Should use the explicitly set user_id, not the authenticated user
        $this->assertEquals($explicitUser->id, $notitie->user_id);
        $this->assertNotEquals($authenticatedUser->id, $notitie->user_id);
    }

    public function test_admin_notitie_can_be_created_without_authenticated_user()
    {
        $klacht = Klacht::factory()->create();
        $user = User::factory()->create();

        $notitie = AdminNotitie::create([
            'klacht_id' => $klacht->id,
            'user_id' => $user->id,
            'notitie' => 'Test notitie'
        ]);

        $this->assertEquals($user->id, $notitie->user_id);
        $this->assertEquals('Test notitie', $notitie->notitie);
    }

    public function test_admin_notitie_can_be_created_with_valid_data()
    {
        $klacht = Klacht::factory()->create();
        $user = User::factory()->create();
        $data = [
            'klacht_id' => $klacht->id,
            'user_id' => $user->id,
            'notitie' => 'Dit is een test notitie voor de klacht.'
        ];

        $notitie = AdminNotitie::create($data);

        $this->assertDatabaseHas('admin_notities', $data);
        $this->assertEquals($data['notitie'], $notitie->notitie);
        $this->assertEquals($data['klacht_id'], $notitie->klacht_id);
        $this->assertEquals($data['user_id'], $notitie->user_id);
    }
}