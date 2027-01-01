<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Exceptions;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Laravel vangt een fout in de 404-view stil op en toont dan zijn kale Engelse pagina. De status blijft 404,
 * dus alleen op de status letten is niet genoeg: kijk ook naar de tekst en of er niets is gemeld.
 */
class NietGevondenPaginaTest extends TestCase
{
	protected function setUp(): void
	{
		parent::setUp();
		$this->withoutVite();
		config(['app.debug' => false]);
		Exceptions::fake();
	}

	#[DataProvider('eigenAdressen')]
	public function test_eigen_site_krijgt_de_huisstijl(string $url): void
	{
		$this->get($url)->assertNotFound()->assertSee('Deze pagina bestaat niet (meer)')->assertSee('bg2-kop', false);
		Exceptions::assertNothingReported();
	}

	public static function eigenAdressen(): array
	{
		return [
			'zonder taal' => ['https://betergeregeld.com/bestaat-niet'],
			'nl' => ['https://betergeregeld.com/nl/bestaat-niet'],
			'en' => ['https://betergeregeld.com/en/bestaat-niet'],
		];
	}

	#[DataProvider('andereAdressen')]
	public function test_ander_domein_krijgt_de_neutrale_pagina(string $url): void
	{
		$this->get($url)->assertNotFound()->assertSee('Naar de homepage')->assertDontSee('bg2-', false)->assertDontSee('Beter Geregeld');
		Exceptions::assertNothingReported();
	}

	public static function andereAdressen(): array
	{
		return [
			'kanaalsite' => ['https://jouw-bakkerij-website.nl/cmp/loader.js.map'],
			'kanaalsite met taal' => ['https://jouw-bakkerij-website.nl/nl/bestaat-niet'],
			'kaal ip-adres' => ['http://203.0.113.5/bestaat-niet'],
		];
	}
}
