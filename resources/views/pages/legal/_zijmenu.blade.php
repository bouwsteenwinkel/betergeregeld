{{-- Zijmenu van de juridische pagina's met de bedrijfsgegevens (huisstijl december 2026). --}}
@php
	$l = (array) config('legal', []);
	$pijl = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
@endphp
<aside class="bg2-zijkolom">
	<nav class="bg2-zijlijst" style="flex:none" aria-label="Juridisch">
		<div class="bg2-zijlijst-kop">Juridisch</div>
		<a href="{{ route('legal.privacy') }}" @class(['is-actief' => $actief === 'legal.privacy'])>Privacyverklaring{!! $pijl !!}</a>
		<a href="{{ route('legal.cookies') }}" @class(['is-actief' => $actief === 'legal.cookies'])>Cookieverklaring{!! $pijl !!}</a>
		<a href="{{ route('legal.terms') }}" @class(['is-actief' => $actief === 'legal.terms'])>Algemene voorwaarden{!! $pijl !!}</a>
	</nav>
	<div class="bg2-blok" style="font-size:15px;color:#3E4A54">
		<div class="bg2-blok-kop">{{ $l['legal_name'] ?? '' }}</div>
		handelend onder de naam Beter Geregeld ICT<br>{{ $l['address'] ?? '' }}<br>KvK {{ $l['kvk'] ?? '' }}<br>Btw {{ $l['btw'] ?? '' }}
	</div>
</aside>
