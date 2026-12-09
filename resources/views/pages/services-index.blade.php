@extends('layouts.app')

{{-- Dienstenoverzicht, huisstijl december 2026. Bovenaan de vijf hoofddiensten (concept v2),
     daaronder alles wat er al was: kant-en-klare producten en de dertien losse klussen uit
     config/services_catalog.php. Er verdwijnt dus geen enkele pagina. --}}

@php
	$locale = app()->getLocale();
	$isEn = $locale !== 'nl';
	$hoofd = [
		['/nl/maatwerk-webapplicatie', 'Maatwerksoftware', 'Standaardpakketten doen veel, maar zelden precies wat uw bedrijf nodig heeft. Wij bouwen webapplicaties, klantportalen en interne tools rond uw eigen werkwijze.', '/images/site/overleg.webp', 'Twee mensen bespreken een processchema'],
		['/nl/websites', 'Websites', 'Bedrijfswebsites en webshops die snel laden, goed vindbaar zijn en aansluiten op uw systemen. Aanvragen komen direct in uw CRM en prijzen of voorraad komen uit uw eigen administratie.', null, null],
		['/nl/api-koppelingen', 'Koppelingen en automatisering', 'Wij zorgen dat uw programma\'s gegevens uitwisselen, zodat iets maar één keer ingevoerd hoeft te worden. Webshop naar boekhouding, CRM aan agenda en e-mail, en ook oudere pakketten via een eigen tussenlaag.', null, null],
		['/nl/slimmer-werken-met-ai', 'AI-toepassingen', 'We verwerken AI in bestaande software, op plekken waar het aantoonbaar tijd scheelt: facturen uitlezen, e-mail sorteren, offerteteksten voorbereiden. Een medewerker controleert altijd het resultaat.', null, null],
		['/nl/backup-en-monitoring', 'Beheer, hosting en beveiliging', 'Wat we bouwen, houden we ook in de lucht: hosting, updates, back-ups, e-mailbeveiliging en controle van accounts en rechten. Ook voor bestaande websites en systemen.', '/images/site/serverkast.webp', 'Netwerkkast met gelabelde kabels'],
	];
	$kantEnKlaar = [
		['/nl/klantportaal-laten-maken', 'Klantportaal laten maken', 'Informatie en acties voor uw klanten op één plek.'],
		['/nl/processen-automatiseren', 'Processen automatiseren', 'Terugkerend werk dat vanzelf loopt.'],
		['/nl/ai-telefoniste', 'AI Telefoniste', 'Neemt 24/7 de telefoon op, beantwoordt vragen en verbindt door.'],
		['/' . $locale . '/accessguard', 'AccessGuard', 'Overzicht van wie waar toegang toe heeft in Microsoft 365.'],
		['/nl/backup-check', 'Gratis backup-check', 'We kijken of uw back-ups echt terug te zetten zijn.'],
		['/' . $locale . '/tools', 'Gratis tools', 'IBAN, btw, postcode, pdf en meer.'],
	];
@endphp

@section('title', 'Diensten | Beter Geregeld ICT')
@section('description', 'Maatwerksoftware, websites, koppelingen, AI-toepassingen en beheer. Plus losse klussen zoals e-mailbeveiliging, cookiemelding en website versnellen.')

@section('content')

<div class="bg2-kruimel"><div class="bg2-wrap"><a href="{{ route('home') }}">Home</a> &gt; Diensten</div></div>

<section class="bg2-sectie">
	<div class="bg2-wrap bg2-twee">
		@include('partials.site-dienstmenu', ['actief' => '/nl/diensten'])
		<div class="bg2-breed bg2-kader bg2-kader-ruim bg2-artikel">
			<h1 class="bg2-h1" style="font-size:34px">Diensten</h1>
			<p>Elk project begint bij een proces dat beter kan. Hieronder leest u waarmee we bedrijven helpen. Twijfelt u welke dienst bij uw vraag past? Neem dan gerust <a href="/{{ $locale }}/contact">contact</a> op.</p>

			@foreach ($hoofd as [$href, $titel, $tekst, $img, $alt])
				<div style="border-top:1px solid #DAD7D0;padding-top:20px;margin-top:20px;overflow:hidden">
					@if ($img)
						<img src="{{ $img }}" alt="{{ $alt }}" width="300" height="200" loading="lazy" class="bg2-zweef">
					@endif
					<h2 style="margin-top:0">{{ $titel }}</h2>
					<p>{{ $tekst }}</p>
					<p><a href="{{ $href }}" class="bg2-sterk">Meer over {{ $titel === 'AI-toepassingen' ? $titel : mb_strtolower($titel) }}</a></p>
				</div>
			@endforeach

			<h2 style="border-top:1px solid #DAD7D0;padding-top:24px;margin-top:28px">Kant-en-klaar en gratis</h2>
			<div class="bg2-dienstlijst" style="border-top:0">
				@foreach ($kantEnKlaar as [$href, $titel, $tekst])
					<a href="{{ $href }}"><span class="bg2-dienst-titel">{{ $titel }}</span><span>{{ $tekst }}</span></a>
				@endforeach
			</div>

			<h2 style="margin-top:28px">Losse klussen</h2>
			<p>Kleinere opdrachten met een vaste aanpak, ook als u verder geen klant bent.</p>
			<div class="bg2-dienstlijst" style="border-top:0">
				@foreach ($services as $slug => $s)
					<a href="/{{ $locale }}/diensten/{{ $slug }}"><span class="bg2-dienst-titel">{{ $isEn ? $s['h1_en'] : $s['h1_nl'] }}</span><span>{{ \Illuminate\Support\Str::limit($isEn ? $s['lead_en'] : $s['lead_nl'], 150) }}</span></a>
				@endforeach
			</div>
		</div>
	</div>
</section>

@include('partials.site-contactblok')

@endsection
