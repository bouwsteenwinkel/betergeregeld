{{-- Gedeelde opmaak van het klantportaal (december 2026). Verwacht $menu en $portalContact. --}}
@extends('layouts.app')

@section('robots', 'noindex,nofollow')

@section('content')
@php
	$c = $portalContact;
	$items = array_filter([
		$c->canSeeTickets() ? ['tickets', '/nl/portaal/tickets', 'Tickets'] : null,
		['diensten', '/nl/portaal/diensten', 'Diensten'],
		$c->canSeeInvoices() ? ['facturen', '/nl/portaal/facturen', 'Facturen'] : null,
		['gegevens', '/nl/portaal/gegevens', 'Gegevens'],
	]);
	$pijl = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
@endphp
<div class="bg2-kruimel"><div class="bg2-wrap">Klantportaal &gt; {{ $c->client->name }}</div></div>
<section class="bg2-sectie">
	<div class="bg2-wrap bg2-twee">
		<nav class="bg2-portaal-tabs" aria-label="Klantportaal (mobiel)">
			@foreach ($items as [$key, $href, $label])
				<a href="{{ $href }}" @class(['is-actief' => ($menu ?? '') === $key])>{{ $label }}</a>
			@endforeach
		</nav>
		<aside class="bg2-zijkolom">
			<nav class="bg2-zijlijst" style="flex:none" aria-label="Klantportaal">
				<div class="bg2-zijlijst-kop">{{ $c->client->name }}</div>
				@foreach ($items as [$key, $href, $label])
					<a href="{{ $href }}" @class(['is-actief' => ($menu ?? '') === $key])>{{ $label }}{!! $pijl !!}</a>
				@endforeach
			</nav>
			<div class="bg2-blok" style="font-size:15px">
				<div class="bg2-blok-kop">Ingelogd als</div>
				{{ $c->name }}<br><span class="bg2-klein">{{ $c->email }} · {{ $c->roleLabel() }}</span>
				<form method="POST" action="{{ route('portal.logout', ['locale' => 'nl']) }}" style="margin-top:10px">@csrf<button type="submit" class="bg2-knop-rand">Uitloggen</button></form>
			</div>
			<div class="bg2-blok bg2-blok-grijs" style="font-size:15px">
				<div class="bg2-blok-kop">Spoed?</div>
				Bel <a href="tel:+31882545101" class="bg2-sterk">088 254 5101</a>, op werkdagen van 09:00 tot 17:00.
			</div>
		</aside>
		<div class="bg2-breed bg2-kader bg2-kader-ruim">
			@if (session('status'))
				<div class="bg2-melding" role="status">{{ session('status') }}</div>
			@endif
			@yield('portaal')
		</div>
	</div>
</section>
@endsection
