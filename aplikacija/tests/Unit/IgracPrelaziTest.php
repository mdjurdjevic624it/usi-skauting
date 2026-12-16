<?php

namespace Tests\Unit;

use App\Models\Igrac;
use Tests\TestCase;

class IgracPrelaziTest extends TestCase
{
    public function test_dozvoljeni_prelazi_prate_tabelu(): void
    {
        $this->assertSame(
            ['potencijalni cilj', 'odbijen'],
            (new Igrac(['status' => 'u praćenju']))->dozvoljeniPrelazi()
        );
        $this->assertSame(
            ['pregovori', 'u praćenju', 'odbijen'],
            (new Igrac(['status' => 'potencijalni cilj']))->dozvoljeniPrelazi()
        );
        $this->assertSame(
            ['potpisan', 'odbijen', 'potencijalni cilj'],
            (new Igrac(['status' => 'pregovori']))->dozvoljeniPrelazi()
        );
    }

    public function test_status_bez_odluke_nema_prelaz(): void
    {
        foreach (['evidentiran', 'potpisan', 'odbijen'] as $status) {
            $this->assertSame([], (new Igrac(['status' => $status]))->dozvoljeniPrelazi());
        }
    }
}
