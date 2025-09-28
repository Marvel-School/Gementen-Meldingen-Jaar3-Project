<?php

namespace Tests\Unit;

use App\Models\Klacht;
use App\Models\KlachtFoto;
use App\Models\AdminNotitie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KlachtModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_klacht_has_correct_fillable_fields()
    {
        $fillable = [
            'naam',
            'email',
            'categorie',
            'beschrijving',
            'adres',
            'latitude',
            'longitude',
            'status',
            'ip_adres'
        ];

        $klacht = new Klacht();
        $this->assertEquals($fillable, $klacht->getFillable());
    }

    public function test_klacht_has_correct_casts()
    {
        $klacht = new Klacht();
        $casts = $klacht->getCasts();

        $this->assertEquals('decimal:8', $casts['latitude']);
        $this->assertEquals('decimal:8', $casts['longitude']);
        $this->assertEquals('datetime', $casts['created_at']);
        $this->assertEquals('datetime', $casts['updated_at']);
        $this->assertEquals('datetime', $casts['archived_at']);
    }

    public function test_klacht_has_many_fotos_relationship()
    {
        $klacht = Klacht::factory()->create();
        $foto = KlachtFoto::factory()->create(['klacht_id' => $klacht->id]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $klacht->fotos);
        $this->assertTrue($klacht->fotos->contains($foto));
    }

    public function test_klacht_has_many_notities_relationship()
    {
        $klacht = Klacht::factory()->create();
        $user = User::factory()->create();
        $notitie = AdminNotitie::factory()->create([
            'klacht_id' => $klacht->id,
            'user_id' => $user->id
        ]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $klacht->notities);
        $this->assertTrue($klacht->notities->contains($notitie));
    }

    public function test_scope_open_returns_only_open_klachten()
    {
        $openKlacht = Klacht::factory()->create(['status' => 'open']);
        $closedKlacht = Klacht::factory()->create(['status' => 'gesloten']);
        $inBehandelingKlacht = Klacht::factory()->create(['status' => 'in_behandeling']);

        $openKlachten = Klacht::open()->get();

        $this->assertTrue($openKlachten->contains($openKlacht));
        $this->assertFalse($openKlachten->contains($closedKlacht));
        $this->assertFalse($openKlachten->contains($inBehandelingKlacht));
    }

    public function test_scope_niet_gearchiveerd_returns_only_non_archived_klachten()
    {
        $activeKlacht = Klacht::factory()->create(['archived_at' => null]);
        $archivedKlacht = Klacht::factory()->create(['archived_at' => now()]);

        $activeKlachten = Klacht::nietGearchiveerd()->get();

        $this->assertTrue($activeKlachten->contains($activeKlacht));
        $this->assertFalse($activeKlachten->contains($archivedKlacht));
    }

    public function test_status_label_attribute_returns_correct_labels()
    {
        $openKlacht = Klacht::factory()->create(['status' => 'open']);
        $inBehandelingKlacht = Klacht::factory()->create(['status' => 'in_behandeling']);
        $geslotenKlacht = Klacht::factory()->create(['status' => 'gesloten']);

        $this->assertEquals('Open', $openKlacht->status_label);
        $this->assertEquals('In behandeling', $inBehandelingKlacht->status_label);
        $this->assertEquals('Gesloten', $geslotenKlacht->status_label);
    }

    public function test_status_label_attribute_returns_unknown_for_invalid_status()
    {
        $klacht = new Klacht(['status' => 'invalid_status']);
        $this->assertEquals('Onbekend', $klacht->status_label);
    }

    public function test_korte_beschrijving_attribute_truncates_long_descriptions()
    {
        $longDescription = str_repeat('a', 150);
        $klacht = Klacht::factory()->create(['beschrijving' => $longDescription]);

        $korteBeschrijving = $klacht->korte_descriptie;

        $this->assertEquals(150, strlen($klacht->beschrijving));
        $this->assertEquals(103, strlen($korteBeschrijving)); // 100 chars + '...'
        $this->assertStringEndsWith('...', $korteBeschrijving);
    }

    public function test_korte_beschrijving_attribute_returns_full_short_descriptions()
    {
        $shortDescription = 'Dit is een korte beschrijving';
        $klacht = Klacht::factory()->create(['beschrijving' => $shortDescription]);

        $this->assertEquals($shortDescription, $klacht->korte_descriptie);
    }

    public function test_klacht_can_be_created_with_valid_data()
    {
        $data = [
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'categorie' => 'straatverlichting',
            'beschrijving' => 'De straatlantaarn doet het niet',
            'adres' => 'Hoofdstraat 1, Amsterdam',
            'latitude' => 52.3676,
            'longitude' => 4.9041,
            'status' => 'open',
            'ip_adres' => '192.168.1.1'
        ];

        $klacht = Klacht::create($data);

        $this->assertDatabaseHas('klachten', $data);
        $this->assertEquals($data['naam'], $klacht->naam);
        $this->assertEquals($data['email'], $klacht->email);
    }

    public function test_klacht_uses_soft_deletes()
    {
        $klacht = Klacht::factory()->create();
        $klachtId = $klacht->id;

        $klacht->delete();

        // Should still exist in database but with deleted_at timestamp
        $this->assertSoftDeleted('klachten', ['id' => $klachtId]);
        
        // Should not be found in normal queries
        $this->assertNull(Klacht::find($klachtId));
        
        // Should be found when including trashed
        $this->assertNotNull(Klacht::withTrashed()->find($klachtId));
    }
}