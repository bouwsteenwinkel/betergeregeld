@extends('layouts.app')

{{-- Cases (december 2026). Onze eigen producten en tools, gepresenteerd als voorbeelden van wat
     we bouwen. Ze staan zo niet meer tussen de diensten, maar blijven vindbaar en bruikbaar.
     Alleen feiten over wat de tool doet; geen klantnamen of resultaten die we niet kunnen onderbouwen.
     De lijst met online tools komt uit ToolsIndexController::sections(), dus nieuwe tools verschijnen vanzelf. --}}

@php
	$locale = app()->getLocale();
	$cases = [
		[
			'titel' => 'AI-telefoniste',
			'href' => '/nl/ai-telefoniste',
			'wat' => 'Een AI-telefoniste die opneemt, vragen beantwoordt uit de eigen kennisbank van het bedrijf, doorverbindt als het nodig is en na elk gesprek een verslag stuurt.',
			'laat_zien' => 'AI inzetten op een plek waar het aantoonbaar tijd scheelt, gekoppeld aan telefonie, agenda en e-mail.',
			'dienst' => ['/nl/slimmer-werken-met-ai', 'AI-toepassingen'],
			'knop' => 'Bekijk de AI-telefoniste',
		],
		[
			'titel' => 'AccessGuard',
			'href' => '/' . $locale . '/accessguard',
			'wat' => 'Een overzicht van wie toegang heeft tot welk systeem, met periodieke controles en vaste stappen voor in- en uitdiensttreding.',
			'laat_zien' => 'Beveiliging en beheer die niet afhangen van het geheugen van één collega.',
			'dienst' => ['/nl/backup-en-monitoring', 'Beheer, hosting en beveiliging'],
			'knop' => 'Bekijk AccessGuard',
		],
		[
			'titel' => 'Boekhouden',
			'href' => '/' . $locale . '/tools',
			'wat' => 'Een eenvoudige administratie in de browser: transacties met btw, categorieën, relaties en facturen met pdf.',
			'laat_zien' => 'Maatwerksoftware rond een vast proces, met dezelfde basis die we voor klantportalen en interne tools gebruiken.',
			'dienst' => ['/nl/maatwerk-webapplicatie', 'Maatwerksoftware'],
			'knop' => 'Naar de tools',
		],
		[
			'titel' => 'Security Radar',
			'href' => \Illuminate\Support\Facades\Route::has('tools.radar.index') ? route('tools.radar.index', ['locale' => $locale]) : '/' . $locale . '/tools',
			'wat' => 'Controleert websites dagelijks op beveiligingsheaders, certificaten, cookies en de cookiemelding, en meldt wat er sinds de vorige keer veranderd is.',
			'laat_zien' => 'Monitoring die vanzelf loopt en alleen aan de bel trekt als er iets verandert.',
			'dienst' => ['/nl/backup-en-monitoring', 'Beheer, hosting en beveiliging'],
			'knop' => 'Bekijk Security Radar',
		],
		[
			'titel' => 'Verzendtarieven vergelijken',
			'href' => '/' . $locale . '/tools',
			'wat' => 'Vergelijkt de tarieven van PostNL en DHL per zone en gewicht en rekent de goedkoopste optie uit, inclusief handling.',
			'laat_zien' => 'Gegevens van verschillende partijen samenbrengen tot één antwoord, zoals bij een koppeling tussen webshop en vervoerder.',
			'dienst' => ['/nl/api-koppelingen', 'Koppelingen en automatisering'],
			'knop' => 'Naar de tools',
		],
		[
			'titel' => 'Gratis backup-check',
			'href' => '/nl/backup-check',
			'wat' => 'We controleren wat er van een organisatie wordt bewaard, waar, hoe vaak en of het terug te zetten is.',
			'laat_zien' => 'Hoe we beheer aanpakken: eerst nagaan wat er echt geregeld is, dan pas iets voorstellen.',
			'dienst' => ['/nl/backup-en-monitoring', 'Beheer, hosting en beveiliging'],
			'knop' => 'Vraag de backup-check aan',
		],
	];
	$tools = collect(\App\Http\Controllers\ToolsIndexController::sections())
		->map(fn ($s) => [
			'titel' => $s['title_nl'],
			'tools' => collect($s['tools'])
				->reject(fn ($t) => in_array($t['slug'] ?? '', ['bookkeeping', 'accessguard'], true))
				->filter(fn ($t) => \Illuminate\Support\Facades\Route::has($t['route']))
				->values()->all(),
		])
		->filter(fn ($s) => count($s['tools']) > 0)
		->values();
	$pijl = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
@endphp

@section('title', 'Cases: wat we zelf bouwden | Beter Geregeld ICT')
@section('description', 'Eigen producten en online tools van Beter Geregeld ICT, als voorbeeld van wat we voor klanten bouwen: AI-telefoniste, AccessGuard, boekhouden, monitoring en meer.')

@section('content')

<div class="bg2-kruimel"><div class="bg2-wrap"><a href="{{ route('home') }}">Home</a> &gt; Cases</div></div>

<section class="bg2-wit bg2-onderrand">
	<div class="bg2-wrap bg2-twee">
		<div class="bg2-breed">
			<h1 class="bg2-h1">Cases: wat we zelf bouwden</h1>
			<p class="bg2-tekst">Naast het werk voor klanten bouwen en onderhouden we eigen producten en online tools. Ze laten zien hoe we werken, en u kunt de meeste direct zelf gebruiken. Ziet u iets wat u voor uw eigen bedrijf zou willen? Dan bouwen we het op maat.</p>
		</div>
		<div class="bg2-zijlijst">
			<div class="bg2-zijlijst-kop">Direct naar</div>
			<a href="#producten">Eigen producten{!! $pijl !!}</a>
			<a href="#tools">Online tools{!! $pijl !!}</a>
			<a href="/nl/diensten">Onze diensten{!! $pijl !!}</a>
		</div>
	</div>
</section>

<section class="bg2-sectie" id="producten">
	<div class="bg2-wrap">
		<h2 class="bg2-h2">Eigen producten</h2>
		<div class="bg2-cases">
			@foreach ($cases as $c)
				<article class="bg2-case">
					<h3>{{ $c['titel'] }}</h3>
					<p>{{ $c['wat'] }}</p>
					<div class="bg2-case-les"><strong>Wat het laat zien</strong>{{ $c['laat_zien'] }}</div>
					<div class="bg2-case-voet">
						<a href="{{ $c['href'] }}" class="bg2-sterk">{{ $c['knop'] }}</a>
						<span class="bg2-klein">Dienst: <a href="{{ $c['dienst'][0] }}">{{ $c['dienst'][1] }}</a></span>
					</div>
				</article>
			@endforeach
		</div>
	</div>
</section>

<section class="bg2-wit bg2-onderrand" id="tools">
	<div class="bg2-wrap">
		<h2 class="bg2-h2">Online tools</h2>
		<p class="bg2-tekst" style="max-width:760px">Kleine hulpmiddelen die we voor ons eigen werk maakten en gratis online zetten. Geen account nodig, tenzij erbij staat dat het om een betaalde versie gaat.</p>
		<div class="bg2-toolgroepen">
			@foreach ($tools as $groep)
				<div>
					<div class="bg2-zijlijst-kop">{{ $groep['titel'] }}</div>
					<ul class="bg2-toollijst">
						@foreach ($groep['tools'] as $t)
							<li><a href="{{ route($t['route'], ['locale' => $locale]) }}">{{ $t['title_nl'] }}</a><span>{{ str_replace([' — ', '—'], [', ', ', '], $t['desc_nl']) }}</span></li>
						@endforeach
					</ul>
				</div>
			@endforeach
		</div>
	</div>
</section>

@include('partials.site-contactblok')

@endsection
