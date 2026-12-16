<?php

namespace Tests\Feature;

use App\Models\Igrac;
use App\Models\Klub;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KlubApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_kolekcija_vraca_klubove(): void
    {
        Klub::create(['naziv' => 'FK Inđija', 'grad' => 'Inđija', 'drzava' => 'Srbija']);
        Klub::create(['naziv' => 'FK Radnički', 'grad' => 'Sremska Mitrovica', 'drzava' => 'Srbija']);

        $this->getJson(route('api.klubovi.index'))
            ->assertOk()
            ->assertJsonPath('data.0.naziv', 'FK Inđija')
            ->assertJsonPath('data.0.broj_igraca', 0)
            ->assertJsonPath('data.1.naziv', 'FK Radnički');
    }

    public function test_crud_kluba(): void
    {
        $napravljen = $this->postJson(route('api.klubovi.store'), [
            'naziv' => 'FK Zemun',
            'grad' => 'Zemun',
            'drzava' => 'Srbija',
        ])->assertCreated()
            ->assertJsonPath('data.naziv', 'FK Zemun')
            ->assertJsonPath('data.broj_igraca', 0);

        $id = $napravljen->json('data.id');

        $this->getJson(route('api.klubovi.show', $id))
            ->assertOk()
            ->assertJsonPath('data.grad', 'Zemun');

        $this->putJson(route('api.klubovi.update', $id), [
            'naziv' => 'FK Zemun',
            'grad' => 'Beograd',
            'drzava' => 'Srbija',
        ])->assertOk()
            ->assertJsonPath('data.grad', 'Beograd');

        $this->deleteJson(route('api.klubovi.destroy', $id))
            ->assertNoContent();

        $this->assertDatabaseMissing('klubovi', ['id' => $id]);
        $this->getJson(route('api.klubovi.show', $id))->assertNotFound();
    }

    public function test_neispravan_unos_i_brisanje_kluba_sa_igracima(): void
    {
        $this->postJson(route('api.klubovi.store'), [
            'naziv' => '',
            'grad' => 'Zemun',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['naziv', 'drzava']);

        $klub = Klub::create(['naziv' => 'FK Radnički', 'grad' => 'Sremska Mitrovica', 'drzava' => 'Srbija']);
        Igrac::create([
            'ime' => 'Luka',
            'prezime' => 'Stojanović',
            'pozicija' => 'krilo',
            'datum_rodjenja' => '2004-03-18',
            'status' => 'u praćenju',
            'klub_id' => $klub->id,
        ]);

        $this->deleteJson(route('api.klubovi.destroy', $klub))
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Klub ima igrače i ne može da se obriše.');

        $this->assertModelExists($klub);
    }
}
