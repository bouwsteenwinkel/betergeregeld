{{-- 404 in de huisstijl van december 2026, alleen op betergeregeld.com zelf. Dezelfde app bedient
     ook de kanaalsites (andere domeinen); die krijgen een neutrale pagina zonder onze kop en voet. --}}
@php
	$host = request()->getHost();
	$eigenSite = str_contains($host, 'betergeregeld') || in_array($host, ['127.0.0.1', 'localhost'], true);
	if ($eigenSite) {
		// Een 404 kan buiten de {locale}-routegroep vallen; zonder standaard faalt route('home') in de kop.
		$taal = in_array(request()->segment(1), \App\Http\Middleware\SetLocale::SUPPORTED, true) ? request()->segment(1) : 'nl';
		app()->setLocale($taal);
		\Illuminate\Support\Facades\URL::defaults(['locale' => $taal]);
	}
	$pijl = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
@endphp
@if ($eigenSite)
@extends('layouts.app')
@section('title', 'Pagina niet gevonden | Beter Geregeld ICT')
@section('robots', 'noindex,follow')
@section('content')
<section class="bg2-sectie">
	<div class="bg2-wrap bg2-twee" style="padding-top:24px;padding-bottom:40px">
		<div class="bg2-breed">
			<div class="bg2-klein">Foutcode 404</div>
			<h1 class="bg2-h1">Deze pagina bestaat niet (meer)</h1>
			<p class="bg2-tekst">Misschien is de pagina verplaatst of klopt het adres niet helemaal. Gebruik een van de links hiernaast, of neem contact met ons op als u iets niet kunt vinden.</p>
			<p class="bg2-tekst">Bel <a href="tel:+31882545101"><strong>088 254 5101</strong></a> of mail <a href="mailto:info@betergeregeld.com">info@betergeregeld.com</a>.</p>
		</div>
		<aside class="bg2-zijlijst">
			<div class="bg2-zijlijst-kop">Veelgezocht</div>
			<a href="/nl">Home{!! $pijl !!}</a>
			<a href="/nl/diensten">Diensten{!! $pijl !!}</a>
			<a href="/nl/contact?soort=ticket">Storing of vraag melden{!! $pijl !!}</a>
			<a href="/nl/hulp-op-afstand">Hulp op afstand{!! $pijl !!}</a>
			<a href="/nl/blog">Blog{!! $pijl !!}</a>
		</aside>
	</div>
</section>
@endsection
@else
<!DOCTYPE html>
<html lang="nl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Pagina niet gevonden</title>
<style>body{font-family:system-ui,Arial,sans-serif;max-width:560px;margin:80px auto;padding:0 24px;color:#1C2733}a{color:#245563}</style></head>
<body><h1>Pagina niet gevonden</h1><p>Deze pagina bestaat niet (meer). <a href="/">Naar de homepage</a></p></body></html>
@endif
