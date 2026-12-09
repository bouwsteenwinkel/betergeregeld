{{-- Zijmenu met de vijf hoofddiensten (huisstijl december 2026). $actief = pad van de huidige pagina. --}}
@php
	$dienstMenu = [
		['/nl/maatwerk-webapplicatie', 'Maatwerksoftware'],
		['/nl/websites', 'Websites'],
		['/nl/api-koppelingen', 'Koppelingen en automatisering'],
		['/nl/slimmer-werken-met-ai', 'AI-toepassingen'],
		['/nl/backup-en-monitoring', 'Beheer, hosting en beveiliging'],
		['/nl/diensten', 'Alle diensten'],
	];
	$pijl = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
@endphp
<aside class="bg2-zijkolom">
	<nav class="bg2-zijlijst" style="flex:none" aria-label="Diensten">
		<div class="bg2-zijlijst-kop">Diensten</div>
		@foreach ($dienstMenu as [$href, $label])
			<a href="{{ $href }}" @class(['is-actief' => ($actief ?? '') === $href])>{{ $label }}{!! $pijl !!}</a>
		@endforeach
	</nav>
	<div class="bg2-blok">
		<div class="bg2-blok-kop">Vragen over een dienst?</div>
		<p>Joshua denkt graag met u mee.</p>
		<a href="tel:+31882545101" class="bg2-sterk">088 254 5101</a><br>
		<a href="/nl/contact">Stuur een bericht</a>
	</div>
</aside>
