<?php

namespace Tests\Feature\Bankomati;

use App\Http\Livewire\Bankomati\Komponente\BankomatHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Modal istorije bankomata: kod premeštanja i dodavanja proizvoda lokacija se prikazuje
 * kao naziv, adresa i mesto.
 */
class BankomatHistoryTest extends TestCase
{
    use RefreshDatabase;

    private const AKCIJA_PREMESTEN = 3;

    private int $regionId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
        $this->regionId = DB::table('bankomat_regions')->insertGetId(['r_naziv' => 'Beograd']);
        DB::table('bankomat_lokacija_histroy_actions')->insert([
            'id' => self::AKCIJA_PREMESTEN,
            'vrsta_akcije' => 1,
            'akcija' => 'Premešten',
        ]);
    }

    #[Test]
    public function lokacija_prikazuje_naziv_adresu_i_mesto(): void
    {
        $bankomatLokacijaId = $this->istorija(['bl_naziv' => 'Maxi Vidikovac', 'bl_adresa' => 'Patrijarha Pavla 2', 'bl_mesto' => 'Beograd']);

        Livewire::test(BankomatHistory::class, ['bankomat_lokacija_id' => $bankomatLokacijaId])
            ->assertSee('Lokacija:')
            ->assertSeeText('Maxi Vidikovac, Patrijarha Pavla 2, Beograd');
    }

    #[Test]
    public function lokacija_bez_adrese_nema_praznu_zapetu(): void
    {
        $bankomatLokacijaId = $this->istorija(['bl_naziv' => 'Maxi Vidikovac', 'bl_adresa' => null, 'bl_mesto' => 'Beograd']);

        Livewire::test(BankomatHistory::class, ['bankomat_lokacija_id' => $bankomatLokacijaId])
            ->assertSeeText('Maxi Vidikovac, Beograd')
            ->assertDontSeeText('Maxi Vidikovac, , Beograd');
    }

    /**
     * @param  array{bl_naziv: string, bl_adresa: ?string, bl_mesto: string}  $lokacija
     */
    private function istorija(array $lokacija): int
    {
        $blokacijaId = DB::table('blokacijas')->insertGetId($lokacija + ['bankomat_region_id' => $this->regionId]);

        DB::table('bankomat_locija_hirtories')->insert([
            'bankomat_lokacija_id' => 77,
            'bankomat_id' => 1,
            'blokacija_id' => $blokacijaId,
            'history_action_id' => self::AKCIJA_PREMESTEN,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return 77;
    }
}
