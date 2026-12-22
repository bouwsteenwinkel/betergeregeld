<?php

namespace Tests\Feature;

use App\Filament\Resources\Voorbeelden\Pages\ManageVoorbeeldsites;
use App\Models\User;
use App\Models\Voorbeeldsite;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

/** Voorbeeldsites op een subdomein met code. Geen RefreshDatabase, wel de sqlite-grendel. */
class VoorbeeldsiteTest extends TestCase
{
	private Voorbeeldsite $site;

	protected function setUp(): void
	{
		parent::setUp();

		if (DB::connection()->getDriverName() !== 'sqlite') {
			$this->fail('Deze test mag alleen op de sqlite-wegwerpdatabase draaien.');
		}
		(require database_path('migrations/2026_12_22_120000_create_voorbeeldsites_table.php'))->up();
		$this->site = Voorbeeldsite::create(['naam' => 'Jaden', 'map' => 'jaden']);
	}

	private function op(string $pad = '', ?string $sub = null)
	{
		return $this->get('https://' . ($sub ?? $this->site->subdomein) . '.betergeregeld.com/' . $pad);
	}

	public function test_juiste_link_toont_de_site_met_veilige_headers(): void
	{
		$this->assertMatchesRegularExpression('/^jaden-[a-z2-9]{12}$/', $this->site->subdomein);

		foreach (['', 'projecten', 'projecten/', 'en/', 'projecten/casa-almendro-altea/'] as $pad) {
			$r = $this->op($pad)->assertOk();
			$this->assertStringContainsString('text/html', $r->headers->get('Content-Type'));
		}
		$r = $this->op();
		$this->assertStringContainsString('Jaden', $r->getFile()->getContent());
		$this->assertStringContainsString('noindex', $r->headers->get('X-Robots-Tag'));
		$this->assertSame('same-origin', $r->headers->get('Referrer-Policy'));
		$this->assertStringContainsString('private', $r->headers->get('Cache-Control'));
		$this->assertStringNotContainsString('public', $r->headers->get('Cache-Control'));
		$this->assertEmpty($r->headers->getCookies());

		$css = $this->op('assets/site.css')->assertOk();
		$this->assertStringContainsString('text/css', $css->headers->get('Content-Type'));
		$this->assertStringContainsString('private', $css->headers->get('Cache-Control'));
	}

	public function test_verkeerde_ingetrokken_en_verlopen_links_geven_404(): void
	{
		$this->op('', 'jaden-aaaaaaaaaaaa')->assertNotFound();

		$this->site->update(['actief' => false]);
		$this->op()->assertNotFound();
		$this->op('assets/site.css')->assertNotFound();

		$this->site->update(['actief' => true, 'geldig_tot' => now()->subDay()]);
		$this->op()->assertNotFound();

		$this->site->update(['geldig_tot' => now()]);
		$this->op()->assertOk();

		$oud = $this->site->subdomein;
		$this->site->vernieuwCode();
		$this->op('', $oud)->assertNotFound();
		$this->op()->assertOk();
	}

	public function test_alleen_bestanden_van_het_voorbeeld_zelf(): void
	{
		foreach (['../README.md', '..%2f..%2f.env', '%2e%2e/%2e%2e/.env', '..%5c..%5c.env', '.env', 'bestaat-niet', 'assets', 'admin', 'admin/login', 'nl', 'login'] as $pad) {
			$this->op($pad)->assertNotFound();
		}
		$this->post('https://' . $this->site->subdomein . '.betergeregeld.com/')->assertNotFound();

		$this->site->update(['map' => '../config']);
		$this->op()->assertNotFound();
	}

	public function test_oude_adressen_verklappen_de_nieuwe_link_niet(): void
	{
		foreach (['janvoorbeeld', 'janvoorbeeld/projecten', 'janvoorbeeld-v2', 'janvoorbeeld-v2/en'] as $pad) {
			$this->get('https://betergeregeld.com/' . $pad)->assertRedirect('https://betergeregeld.com/voorbeeld-verhuisd');
		}
		$this->get('https://betergeregeld.com/voorbeeld-verhuisd')->assertOk()
			->assertSee('verhuisd')->assertDontSee($this->site->subdomein);
		foreach (['janvoorbeeld', 'janvoorbeeld-v2', 'voorbeelden'] as $map) {
			$this->assertDirectoryDoesNotExist(public_path($map));
		}
	}

	public function test_andere_domeinen_blijven_werken_zonder_deze_tabel(): void
	{
		Cache::put('channel_network_live', [], 60);
		DB::statement('drop table voorbeeldsites');
		$this->get('https://betergeregeld.com/nl')->assertOk();
		$this->get('https://rankdata.betergeregeld.com/nl')->assertOk();
	}

	public function test_kale_naam_werkt_alleen_als_het_voorbeeld_zo_heet(): void
	{
		Cache::put('channel_network_live', [], 60);
		// Nog geen voorbeeld met deze naam: gewoon door naar de site (die stuurt / door naar /nl).
		$this->op('', 'jaden')->assertRedirect();

		$this->site->forceFill(['subdomein' => 'jaden'])->save();
		$r = $this->op('', 'jaden')->assertOk();
		$this->assertStringContainsString('Jaden', $r->getFile()->getContent());
		$this->assertStringContainsString('noindex', $r->headers->get('X-Robots-Tag'));
		$this->op('bestaat-niet', 'jaden')->assertNotFound();

		$this->site->update(['actief' => false]);
		$this->op('', 'jaden')->assertNotFound();

		$this->get('https://betergeregeld.com/nl')->assertOk();
		$this->get('https://www.betergeregeld.com/nl')->assertOk();
	}

	public function test_beheerscherm_maakt_en_vernieuwt_links(): void
	{
		$this->actingAs(new class extends User
		{
			public function isSuperAdmin(): bool
			{
				return true;
			}
		});
		Livewire::test(ManageVoorbeeldsites::class)
			->assertOk()
			->assertSee($this->site->url())
			->callAction('create', ['naam' => 'Bakker Vos', 'map' => 'jaden', 'actief' => true])
			->assertHasNoActionErrors();
		$this->assertStringStartsWith('bakker-vos-', Voorbeeldsite::where('naam', 'Bakker Vos')->sole()->subdomein);

		$oud = $this->site->subdomein;
		Livewire::test(ManageVoorbeeldsites::class)
			->callTableAction('nieuwe_code', $this->site)
			->callTableAction('intrekken', $this->site);
		$this->site->refresh();
		$this->assertNotSame($oud, $this->site->subdomein);
		$this->assertFalse($this->site->actief);
	}
}
