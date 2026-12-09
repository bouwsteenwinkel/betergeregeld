@extends('layouts.app')

{{-- Dienstpagina Websites (december 2026). Bedoeld voor bedrijven die een website willen die met
     hun systemen samenwerkt; de snelle standaardsites voor zzp en mkb lopen via jouw-bedrijfswebsite.nl. --}}

@php
	$vragen = [
		['Kunnen jullie onze huidige website overnemen?', 'Ja. We kijken eerst wat er staat en adviseren of het beter is om verder te bouwen of opnieuw te beginnen.'],
		['Bouwen jullie ook webshops?', 'Ja, en we koppelen ze aan uw boekhouding, voorraad en verzendsoftware.'],
		['Kan ik zelf teksten aanpassen?', 'Ja, in de beheeromgeving. Bij grotere wijzigingen helpen we u.'],
	];
@endphp

@section('title', 'Website laten maken die met uw systemen samenwerkt | Beter Geregeld ICT')
@section('description', 'Bedrijfswebsites en webshops die snel laden, goed vindbaar zijn en gekoppeld zijn aan uw CRM, voorraad of administratie.')

@section('content')

<div class="bg2-kruimel"><div class="bg2-wrap"><a href="{{ route('home') }}">Home</a> &gt; <a href="/nl/diensten">Diensten</a> &gt; Websites</div></div>

<section class="bg2-sectie">
	<div class="bg2-wrap bg2-twee">
		@include('partials.site-dienstmenu', ['actief' => '/nl/websites'])
		<article class="bg2-breed bg2-kader bg2-kader-ruim bg2-artikel">
			<h1 class="bg2-h1" style="font-size:34px">Websites</h1>
			<p style="font-size:19px">Bedrijfswebsites en webshops die snel laden, goed vindbaar zijn en aansluiten op de systemen die u al gebruikt.</p>
			<img src="/images/site/werkplek.webp" alt="Werkplek van een ontwikkelaar" width="1536" height="1024" style="display:block;width:100%;aspect-ratio:21 / 8;object-fit:cover;margin:8px 0 24px" loading="lazy">
			<h2>Meer dan een visitekaartje</h2>
			<p>Een website levert het meest op als hij met uw bedrijf meewerkt. Aanvragen komen direct in uw CRM, prijzen en voorraad komen uit uw administratie en klanten vinden de informatie die ze zoeken zonder te hoeven bellen.</p>
			<h2>Wat u krijgt</h2>
			<ul>
				<li>Een ontwerp dat bij uw bedrijf past, geen standaardsjabloon</li>
				<li>Een beheeromgeving waarin u zelf teksten en pagina's aanpast</li>
				<li>Goede vindbaarheid in Google vanaf de start</li>
				<li>Een cookiemelding en technische basis volgens de AVG</li>
				<li>Meertaligheid als u dat nodig heeft</li>
			</ul>
			<h2>Na de lancering</h2>
			<p>We hosten en onderhouden de website, met updates en back-ups. Wijzigingen of uitbreidingen vraagt u aan via een ticket.</p>
			<p>Zoekt u vooral een eenvoudige, snelle website voor uw zaak? Kijk dan ook bij <a href="https://jouw-bedrijfswebsite.nl" rel="noopener">jouw-bedrijfswebsite.nl</a>, onze vaste formule voor zzp en mkb.</p>
			<h2>Veelgestelde vragen</h2>
			@foreach ($vragen as [$v, $a])
				<details class="bg2-vraag"><summary>{{ $v }}</summary><p>{{ $a }}</p></details>
			@endforeach
		</article>
	</div>
</section>

@include('partials.site-contactblok')

@endsection
