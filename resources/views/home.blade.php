@extends('layouts.app')

{{-- NEDERLANDSE HOMEPAGE, HUISSTIJL DECEMBER 2026.

     Gebouwd naar het websiteconcept "Beter Geregeld ICT v2" (canvas
     https://claude.ai/artifact/Ay3xJyE2SEJ1z6yufQ2Ma7), op verzoek van Joshua op 9-12-2026.
     De vorige homepage (ProcesScan-positionering van 12-10-2026) staat in git onder de tag
     backup/website-voor-ombouw-2026-12-09. De ProcesScan zelf blijft bereikbaar via
     /nl/afspraak?onderwerp=processcan.

     /en houdt welcome.blade.php tot er een Engelse versie van deze tekst is. --}}

@php
	$hreflangLocales = ['nl', 'en'];
	$diensten = [
		['/nl/maatwerk-webapplicatie', 'Maatwerksoftware', 'Webapplicaties, klantportalen en interne tools die aansluiten op uw werkwijze.'],
		['/nl/websites', 'Websites', 'Bedrijfswebsites en webshops, gekoppeld aan uw CRM, voorraad of administratie.'],
		['/nl/api-koppelingen', 'Koppelingen en automatisering', 'Gegevens automatisch uitwisselen tussen pakketten, ook met oudere software.'],
		['/nl/slimmer-werken-met-ai', 'AI-toepassingen', 'Documenten uitlezen, e-mail verwerken en teksten voorbereiden, binnen uw eigen systemen.'],
		['/nl/backup-en-monitoring', 'Beheer, hosting en beveiliging', 'Updates, back-ups, e-mailbeveiliging en support na oplevering.'],
	];
	$pijl = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
@endphp

@section('title', 'Maatwerksoftware, websites en koppelingen voor het mkb | Beter Geregeld ICT')
@section('description', 'Beter Geregeld bouwt maatwerksoftware, websites en koppelingen voor het mkb, met AI waar het helpt. Sinds 1989, vast team in Bussum.')

@section('content')

{{-- Openingsscherm: tekst met actieknoppen links, foto rechts, zodat de knop op een laptopscherm
     (1536x695) direct in beeld is zonder te scrollen (9-12-2026, opmerking Joshua). --}}
<section class="bg2-wit bg2-onderrand">
	<div class="bg2-wrap bg2-held">
		<div class="bg2-held-tekst">
			<h1 class="bg2-h1">Maatwerksoftware, websites en koppelingen voor het mkb</h1>
			<p class="bg2-tekst bg2-held-lead">Wij bouwen software voor bedrijven die meer uit hun systemen willen halen: een klantportaal, een koppeling tussen webshop en boekhouding, of een website die rechtstreeks uit uw administratie gevuld wordt. Met AI waar het helpt.</p>
			<div class="bg2-held-knoppen">
				<a href="/nl/afspraak" class="bg2-knop" data-track="home_afspraak">Plan een kennismakingsgesprek</a>
				<a href="tel:+31882545101" class="bg2-knop-rand" data-track="home_bellen">Bel 088 254 5101</a>
			</div>
			<p class="bg2-klein bg2-held-klant">Al klant? <a href="/nl/contact?soort=ticket">Meld een storing of vraag</a> of <a href="/nl/portaal">log in op het klantportaal</a>.</p>
		</div>
		<div class="bg2-held-foto">
			<img src="/images/site/werkplek.webp" alt="Werkplek van een ontwikkelaar aan de gracht" width="1536" height="1024" fetchpriority="high">
		</div>
	</div>
</section>

<section class="bg2-wit bg2-onderrand">
	<div class="bg2-wrap bg2-twee">
		<div class="bg2-breed">
			<h2 class="bg2-h2">Sinds 1989, met een vast team in Bussum</h2>
			<p class="bg2-tekst">We begonnen als VOS electronics en werkten later als VOS automatisering en ICM Groep. Ontwerp, bouw en support doen we zelf. Waar het helpt, verwerken we AI in de software, bijvoorbeeld om documenten of e-mail automatisch te laten verwerken.</p>
			<p class="bg2-tekst">Na oplevering blijven we verantwoordelijk voor beheer en support. Meldingen lopen via een ticket, zodat altijd duidelijk is wie ermee bezig is.</p>
		</div>
		<aside class="bg2-zijlijst">
			<div class="bg2-zijlijst-kop">Direct naar</div>
			<a href="/nl/contact?soort=ticket">Storing of vraag melden{!! $pijl !!}</a>
			<a href="/nl/hulp-op-afstand">Hulp op afstand downloaden{!! $pijl !!}</a>
			<a href="/nl/portaal">Inloggen klantportaal{!! $pijl !!}</a>
			<a href="/nl/contact">Offerte aanvragen{!! $pijl !!}</a>
			<div class="bg2-zijlijst-voet">Spoed? Bel <a href="tel:+31882545101">088 254 5101</a></div>
		</aside>
	</div>
</section>

<section class="bg2-sectie">
	<div class="bg2-wrap bg2-lijstsectie">
		<h2 class="bg2-h2">Onze diensten</h2>
		<div class="bg2-dienstlijst">
			@foreach ($diensten as [$href, $titel, $tekst])
				<a href="{{ $href }}"><span class="bg2-dienst-titel">{{ $titel }}</span><span>{{ $tekst }}</span></a>
			@endforeach
			<a href="/nl/diensten"><span class="bg2-dienst-titel">Alle diensten</span><span>Ook voor losse klussen: cookiemelding, e-mailbeveiliging, website versnellen en meer.</span></a>
		</div>
	</div>
</section>

<section class="bg2-wit bg2-randen">
	<div class="bg2-wrap bg2-twee">
		<figure class="bg2-figuur">
			<img src="/images/site/magazijn.webp" alt="Medewerker in een magazijn controleert orders op een tablet" width="1536" height="1024" loading="lazy">
			<figcaption>Orders verwerken zonder overtypen: een van de meest gevraagde koppelingen.</figcaption>
		</figure>
		<div class="bg2-breed">
			<h2 class="bg2-h2">Waarvoor klanten ons inschakelen</h2>
			<p class="bg2-tekst">Meestal begint het met een proces dat te veel handwerk kost. Orders die van de webshop naar de boekhouding worden overgetypt. Een Excel-bestand waar de planning op draait. Een oud pakket dat niet met nieuwe software kan praten. Of klanten die bellen voor informatie die al ergens in het systeem staat.</p>
			<h3 class="bg2-h3">Hoe een traject verloopt</h3>
			<p class="bg2-tekst"><strong>We beginnen met een gesprek</strong>, bij u op kantoor of bij ons in Bussum. Daarna ontvangt u een voorstel met aanpak, planning en prijs. Na akkoord bouwen we in korte rondes, zodat u tussentijds kunt meekijken en bijsturen.</p>
			<p class="bg2-tekst"><strong>Na oplevering blijven we beschikbaar</strong> voor onderhoud en vragen. Meldingen lopen via een ticket, zodat altijd duidelijk is wie ermee bezig is.</p>
			<p class="bg2-tekst">Weet u nog niet precies wat er beter kan? Met de <a href="/nl/afspraak?onderwerp=processcan">gratis ProcesScan</a> brengen we samen in kaart waar het meeste handwerk zit.</p>
		</div>
	</div>
</section>

@include('partials.site-contactblok')

@endsection
