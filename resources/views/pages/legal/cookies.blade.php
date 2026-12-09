@extends('layouts.app')

{{-- Cookieverklaring, huisstijl december 2026. Tekst uit het websiteconcept v2, gebaseerd op de eerdere
     versie van deze pagina en aangevuld met tickets, het klantportaal en hulp op afstand.
     Bedrijfsgegevens en datum komen uit config/legal.php. --}}

@php
	$l = (array) config('legal', []);
@endphp

@section('title', 'Cookieverklaring | Beter Geregeld ICT')
@section('description', 'Welke cookies Beter Geregeld ICT gebruikt en hoe u uw keuze aanpast.')
@section('robots', 'noindex,follow')

@section('content')

<div class="bg2-kruimel"><div class="bg2-wrap"><a href="{{ route('home') }}">Home</a> &gt; Cookieverklaring</div></div>

<section class="bg2-sectie">
	<div class="bg2-wrap bg2-twee">
		@include('pages.legal._zijmenu', ['actief' => 'legal.cookies'])
		<article class="bg2-breed bg2-kader bg2-kader-ruim bg2-artikel" style="max-width:820px">
			<h1 class="bg2-h1" style="font-size:34px;margin-bottom:6px">Cookieverklaring</h1>
			<p class="bg2-klein" style="margin-bottom:24px">Laatst bijgewerkt: {{ $l['updated'] ?? '' }}</p>
<p>Deze website gebruikt cookies en vergelijkbare technieken. Hieronder leest u welke dat zijn en hoe u uw keuze aanpast.</p>

<h2>Wat zijn cookies?</h2>
<p>Cookies zijn kleine bestanden die bij een bezoek aan de website op uw apparaat worden opgeslagen. Ze zorgen ervoor dat de site goed werkt en, met uw toestemming, dat we kunnen meten hoe de site wordt gebruikt.</p>

<h2>Welke cookies gebruiken we?</h2>
<table style="width:100%;border-collapse:collapse;font-size:16px;margin:0 0 12px">
<thead><tr style="background:#F3F2EE;text-align:left"><th>Soort</th><th>Waarvoor</th><th>Toestemming</th></tr></thead>
<tbody style="color:#3E4A54">
<tr><td>Noodzakelijk</td><td>Sessie, beveiliging van formulieren, inloggen op het klantportaal en het onthouden van uw cookiekeuze.</td><td>Niet nodig</td></tr>
<tr><td>Analytisch</td><td>Meten hoe bezoekers de site gebruiken, via Google Analytics, zodat we de site kunnen verbeteren.</td><td>Ja</td></tr>
<tr><td>Marketing</td><td>Op dit moment gebruiken we geen marketingcookies. Als dat verandert, vragen we eerst uw toestemming.</td><td>Ja</td></tr>
</tbody></table>

<h2>Uw keuze aanpassen</h2>
<p>Bij uw eerste bezoek vragen we in een melding om uw keuze. U kunt die op elk moment wijzigen of intrekken. Cookies verwijderen of blokkeren kan ook via de instellingen van uw browser.</p>
<p><button type="button" class="bg2-knop-rand" data-cmp-open>Cookievoorkeuren aanpassen</button></p>

<h2>Vragen?</h2>
<p>Lees de <a href="{{ route('legal.privacy') }}">privacyverklaring</a> of mail naar <a href="mailto:info@betergeregeld.com">info@betergeregeld.com</a>.</p>
		</article>
	</div>
</section>

@endsection
