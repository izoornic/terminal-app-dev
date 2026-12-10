<?php

namespace Tests\Feature\Bankomati;

use App\Http\Livewire\Bankomati\Lokacije;
use App\Models\Blokacija;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Lokacije bankomata: izmena lokacije ne menja hijerarhiju (is_duplicate, parent_id).
 * Glavna lokacija ima parent_id = svoj id, a podlokacija id glavne lokacije.
 */
class BankomatLokacijeIzmenaTest extends TestCase
{
    use RefreshDatabase;

    private const ADMIN_BANKOMATA = 9;

    private const PIB = '100618836';

    private int $regionId;

    private int $tipId;

    private Blokacija $glavna;

    protected function setUp(): void
    {
        parent::setUp();

        $this->regionId = DB::table('bankomat_regions')->insertGetId(['r_naziv' => 'Beograd']);
        $this->tipId = DB::table('blokacija_tips')->insertGetId(['bl_tip_naziv' => 'Banka']);
        $this->glavna = $this->lokacija(['bl_adresa' => 'Bulevar Arsenija Čarnojevića 59a']);

        $this->actingAs(User::factory()->create(['pozicija_tipId' => self::ADMIN_BANKOMATA, 'lokacijaId' => $this->glavna->id]));
    }

    #[Test]
    public function izmena_podlokacije_ne_menja_roditelja(): void
    {
        $podlokacija = $this->lokacija(['is_duplicate' => 1, 'parent_id' => $this->glavna->id, 'bl_adresa' => 'Vojvode Stepe 2L']);

        Livewire::test(Lokacije::class)
            ->call('editLocation', $podlokacija->id)
            ->set('bl_adresa', 'Vojvode Stepe 2L, lokal 3')
            ->call('updateLocation')
            ->assertHasNoErrors();

        $podlokacija->refresh();
        $this->assertSame('Vojvode Stepe 2L, lokal 3', $podlokacija->bl_adresa);
        $this->assertSame($this->glavna->id, $podlokacija->parent_id, 'podlokacija ostaje pod glavnom lokacijom');
        $this->assertSame(1, (int) $podlokacija->is_duplicate);
    }

    #[Test]
    public function izmena_glavne_lokacije_cuva_parent_id(): void
    {
        $this->assertSame($this->glavna->id, $this->glavna->fresh()->parent_id, 'observer postavlja parent_id = id');

        Livewire::test(Lokacije::class)
            ->call('editLocation', $this->glavna->id)
            ->set('bl_naziv_sufix', 'Centrala')
            ->call('updateLocation')
            ->assertHasNoErrors();

        $glavna = $this->glavna->fresh();
        $this->assertSame('Centrala', $glavna->bl_naziv_sufix);
        $this->assertSame($glavna->id, $glavna->parent_id);
        $this->assertSame(0, (int) $glavna->is_duplicate);
    }

    #[Test]
    public function nova_podlokacija_dobija_glavnu_lokaciju_za_roditelja(): void
    {
        Livewire::test(Lokacije::class)
            ->dispatch('novaLokacija', $this->glavna->id, null)
            ->set('bl_adresa', 'Kneza Miloša 2')
            ->set('bl_mesto', 'Beograd')
            ->call('saveNewLocation')
            ->assertHasNoErrors();

        $nova = Blokacija::where('bl_adresa', 'Kneza Miloša 2')->sole();
        $this->assertSame($this->glavna->id, $nova->parent_id);
        $this->assertSame(1, (int) $nova->is_duplicate);
    }

    /**
     * @param  array<string, mixed>  $atributi
     */
    private function lokacija(array $atributi): Blokacija
    {
        return Blokacija::create($atributi + [
            'is_duplicate' => 0,
            'bl_naziv' => 'AIK Banka',
            'bl_mesto' => 'Beograd',
            'blokacija_tip_id' => $this->tipId,
            'bankomat_region_id' => $this->regionId,
            'pib' => self::PIB,
        ]);
    }
}
