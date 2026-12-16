<?php

namespace Tests\Feature;

use App\Models\Igrac;
use App\Models\Klub;
use App\Models\Nalog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlucajeviUpotrebeTest extends TestCase
{
    use RefreshDatabase;

    public function test_lista_i_forma_prikazuju_scenario(): void
    {
        $skaut = User::factory()->create([
            'name' => 'Nikola Janković',
            'uloga' => 'terenski',
        ]);
        $video = User::factory()->create([
            'name' => 'Jovana Ilić',
            'uloga' => 'video',
        ]);
        $igrac = $this->igrac('u praćenju');
        $otvoren = Nalog::create([
            'igrac_id' => $igrac->id,
            'skaut_id' => $skaut->id,
            'tip' => 'teren',
            'rok' => '2026-12-01',
            'stanje' => 'otvoren',
        ]);
        $videoNalog = Nalog::create([
            'igrac_id' => $igrac->id,
            'skaut_id' => $video->id,
            'tip' => 'video',
            'rok' => '2026-12-10',
            'stanje' => 'zavrsen',
        ]);
        $videoNalog->izvestaj()->create([
            'stanje' => 'podnet',
            'snimak' => 'Isečci',
            'preporuka' => 'pratiti dalje',
            'datum_predaje' => '2026-12-03 21:00:00',
        ]);

        $this->actingAs($skaut)
            ->get(route('moji-nalozi.index'))
            ->assertOk()
            ->assertSee('Luka Stojanović')
            ->assertSee('rok prošao');

        $this->actingAs($skaut)
            ->get(route('moji-nalozi.edit', $otvoren))
            ->assertOk()
            ->assertSee('Jovana Ilić')
            ->assertSee('pratiti dalje')
            ->assertSee('Predaj');
    }

    public function test_skaut_predaje_izvestaj_i_status_igraca_ostaje(): void
    {
        [$skaut, $igrac, $nalog] = $this->otvorenTeren();

        $this->actingAs($skaut)
            ->post(route('moji-nalozi.predaj', $nalog), $this->teren())
            ->assertRedirect(route('moji-nalozi.potvrda', $nalog));

        $this->assertSame('zavrsen', $nalog->fresh()->stanje);
        $this->assertSame('podnet', $nalog->fresh()->izvestaj->stanje);
        $this->assertSame('u praćenju', $igrac->fresh()->status);
        $this->assertSame('uži izbor', $nalog->fresh()->izvestaj->preporuka);
    }

    public function test_predaja_bez_ocene_ne_prolazi(): void
    {
        [$skaut, , $nalog] = $this->otvorenTeren();
        $podaci = $this->teren();
        $podaci['karakter'] = '';

        $this->actingAs($skaut)
            ->from(route('moji-nalozi.edit', $nalog))
            ->post(route('moji-nalozi.predaj', $nalog), $podaci)
            ->assertRedirect(route('moji-nalozi.edit', $nalog))
            ->assertSessionHasErrors('karakter');

        $this->assertSame('otvoren', $nalog->fresh()->stanje);
        $this->assertNull($nalog->fresh()->izvestaj);
    }

    public function test_nacrt_ne_zatvara_nalog(): void
    {
        [$skaut, , $nalog] = $this->otvorenTeren();

        $this->actingAs($skaut)
            ->post(route('moji-nalozi.nacrt', $nalog), ['utisak' => 'Stao sam na pola.'])
            ->assertRedirect(route('moji-nalozi.edit', $nalog));

        $this->assertSame('otvoren', $nalog->fresh()->stanje);
        $this->assertSame('nacrt', $nalog->fresh()->izvestaj->stanje);
    }

    public function test_tudji_nalog_je_zabranjen(): void
    {
        [, , $nalog] = $this->otvorenTeren();
        $drugi = User::factory()->create(['uloga' => 'terenski']);

        $this->actingAs($drugi)
            ->get(route('moji-nalozi.edit', $nalog))
            ->assertForbidden();
    }

    public function test_prvi_nalog_prebacuje_evidentiranog_u_pracenje(): void
    {
        $direktor = User::factory()->create(['uloga' => 'direktor']);
        $skaut = User::factory()->create(['uloga' => 'terenski']);
        $igrac = $this->igrac('evidentiran');

        $this->actingAs($direktor)
            ->post(route('igraci.nalozi.store', $igrac), [
                'tip' => 'teren',
                'skaut_id' => $skaut->id,
                'rok' => now()->addWeek()->toDateString(),
            ])
            ->assertRedirect(route('igraci.show', $igrac));

        $this->assertSame('u praćenju', $igrac->fresh()->status);
        $this->assertSame(1, $igrac->nalozi()->where('stanje', 'otvoren')->count());
    }

    public function test_isti_skaut_ne_dobija_drugi_otvoren_nalog(): void
    {
        $direktor = User::factory()->create(['uloga' => 'direktor']);
        [$skaut, $igrac] = $this->otvorenTeren();

        $this->actingAs($direktor)
            ->from(route('igraci.show', $igrac))
            ->post(route('igraci.nalozi.store', $igrac), [
                'tip' => 'teren',
                'skaut_id' => $skaut->id,
                'rok' => now()->addWeek()->toDateString(),
            ])
            ->assertRedirect(route('igraci.show', $igrac))
            ->assertSessionHasErrors('skaut_id');

        $this->assertSame(1, $igrac->nalozi()->count());
    }

    public function test_otkaz_poslednjeg_naloga_vraca_igraca_na_evidentiran(): void
    {
        $direktor = User::factory()->create(['uloga' => 'direktor']);
        [, $igrac, $nalog] = $this->otvorenTeren();

        $this->actingAs($direktor)
            ->post(route('nalozi.otkazi', $nalog))
            ->assertRedirect(route('igraci.show', $igrac));

        $this->assertSame('otkazan', $nalog->fresh()->stanje);
        $this->assertSame('evidentiran', $igrac->fresh()->status);
        $this->assertNull($igrac->fresh()->razlog_statusa);
    }

    public function test_odluka_ne_skace_iz_pracenja_u_potpisan(): void
    {
        $direktor = User::factory()->create(['uloga' => 'direktor']);
        [$skaut, $igrac, $nalog] = $this->otvorenTeren();

        $this->actingAs($skaut)->post(route('moji-nalozi.predaj', $nalog), $this->teren());

        $this->actingAs($direktor)
            ->from(route('igraci.show', $igrac))
            ->post(route('igraci.odluka', $igrac), [
                'status' => 'potpisan',
                'razlog_statusa' => 'Prerano.',
            ])
            ->assertSessionHasErrors('status');

        $this->assertSame('u praćenju', $igrac->fresh()->status);

        $this->actingAs($direktor)
            ->post(route('igraci.odluka', $igrac), [
                'status' => 'potencijalni cilj',
                'razlog_statusa' => 'Dva izveštaja se slažu.',
            ])
            ->assertRedirect(route('igraci.show', $igrac));

        $svez = $igrac->fresh();
        $this->assertSame('potencijalni cilj', $svez->status);
        $this->assertSame('Dva izveštaja se slažu.', $svez->razlog_statusa);
    }

    private function otvorenTeren(): array
    {
        $skaut = User::factory()->create(['uloga' => 'terenski']);
        $igrac = $this->igrac('u praćenju');
        $nalog = Nalog::create([
            'igrac_id' => $igrac->id,
            'skaut_id' => $skaut->id,
            'tip' => 'teren',
            'rok' => '2026-12-15',
            'stanje' => 'otvoren',
        ]);

        return [$skaut, $igrac, $nalog];
    }

    private function igrac(string $status): Igrac
    {
        $klub = Klub::create([
            'naziv' => 'FK Radnički',
            'grad' => 'Sremska Mitrovica',
            'drzava' => 'Srbija',
        ]);

        return Igrac::create([
            'ime' => 'Luka',
            'prezime' => 'Stojanović',
            'pozicija' => 'krilo',
            'datum_rodjenja' => '2004-03-18',
            'status' => $status,
            'klub_id' => $klub->id,
        ]);
    }

    private function teren(): array
    {
        return [
            'protivnik' => 'OFK Vršac',
            'datum_utakmice' => '2026-12-08',
            'takmicenje' => 'Srpska liga Vojvodina',
            'utisak' => 'Drži loptu, prvi korak je dobar, u odbrani kasni.',
            'tehnika' => 4,
            'taktika' => 3,
            'fizika' => 4,
            'karakter' => 3,
            'prednosti' => 'Prvi korak i centaršut.',
            'mane' => '',
            'preporuka' => 'uži izbor',
        ];
    }
}
