@extends('layouts.app')

{{-- Over ons, huisstijl december 2026 (concept v2). Teamfoto's van de collega's volgen; tot
     die er zijn staat er een vlak met initialen, geen gegenereerd gezicht. --}}

@php
	$team = [
		['Dennis', 'Hoofdontwikkelaar', 'Bepaalt de technische opzet van projecten en bewaakt dat software veilig en goed te onderhouden blijft.'],
		['Herman', 'UX/UI-designer', 'Ontwerpt schermen en websites, en test ze met de mensen die er dagelijks mee werken.'],
		['Steven', 'Ontwikkelaar', 'Bouwt webapplicaties en klantportalen.'],
		['Martin', 'Ontwikkelaar', 'Specialist in koppelingen tussen webshops, boekhoudpakketten en andere systemen.'],
		['Maarten', 'Klantenservice', 'Neemt de telefoon op en behandelt de tickets. Lost op wat direct kan en houdt u op de hoogte van de rest.'],
	];
	$legal = (array) config('legal', []);
@endphp

@section('title', 'Over ons | Beter Geregeld ICT')
@section('description', 'Beter Geregeld ICT bouwt sinds 1989 software voor het mkb. Maak kennis met het team in Bussum.')

@section('content')

<div class="bg2-kruimel"><div class="bg2-wrap"><a href="{{ route('home') }}">Home</a> &gt; Over ons</div></div>

<section class="bg2-wit bg2-onderrand">
	<div class="bg2-wrap bg2-twee">
		<div class="bg2-breed">
			<h1 class="bg2-h1">Over Beter Geregeld</h1>
			<p class="bg2-tekst">Beter Geregeld is in 1989 begonnen als VOS electronics. In de jaren daarna werkten we als VOS automatisering, ICM results, ICM Groep en ICM Performance. De naam veranderde mee met het werk, van hardware naar software en van losse programma's naar systemen die samenwerken.</p>
			<p class="bg2-tekst">Vandaag werken we met een vast team vanuit Bussum. We bouwen maatwerksoftware, websites en koppelingen voor het mkb en blijven na oplevering verantwoordelijk voor beheer en support.</p>
		</div>
		<div class="bg2-zijlijst">
			<div class="bg2-zijlijst-kop">In het kort</div>
			<table class="bg2-kort">
				<tr><td>Actief sinds</td><td>1989</td></tr>
				<tr><td>Vestiging</td><td>Bussum</td></tr>
				<tr><td>Team</td><td>6 medewerkers</td></tr>
				<tr><td>KvK</td><td>{{ $legal['kvk'] ?? '' }} ({{ $legal['legal_name'] ?? '' }})</td></tr>
				<tr><td>Btw</td><td>{{ $legal['btw'] ?? '' }}</td></tr>
			</table>
		</div>
	</div>
</section>

<section class="bg2-sectie">
	<div class="bg2-wrap">
		<h2 class="bg2-h2">Ons team</h2>
		<div class="bg2-uitgelicht">
			<img src="/images/site/joshua.webp" alt="Joshua, teamleider en sales" width="280" height="280" loading="lazy">
			<div>
				<div class="bg2-naam">Joshua</div>
				<div class="bg2-rol">Teamleider en sales</div>
				<p class="bg2-tekst">Joshua is het eerste aanspreekpunt voor nieuwe klanten. Hij brengt in kaart waar het werk vastloopt, vertaalt dat naar een voorstel met een duidelijke prijs en planning, en stuurt het team aan tijdens de uitvoering.</p>
				<p class="bg2-tekst">Ook na oplevering blijft hij betrokken: bij evaluaties, uitbreidingen en de vraag wat de volgende stap kan zijn.</p>
				<a href="/nl/afspraak" class="bg2-knop">Plan een gesprek met Joshua</a>
			</div>
		</div>
		<div class="bg2-teamraster">
			@foreach ($team as [$naam, $rol, $tekst])
				<div class="bg2-teamlid">
					<div class="bg2-initialen" aria-hidden="true">{{ mb_substr($naam, 0, 1) }}</div>
					<div>
						<div class="bg2-naam">{{ $naam }}</div>
						<div class="bg2-rol">{{ $rol }}</div>
						<p>{{ $tekst }}</p>
					</div>
				</div>
			@endforeach
		</div>
	</div>
</section>

@include('partials.site-contactblok')

@endsection
