@extends('layouts.app')

{{-- Hulp op afstand (december 2026). Programma: TeamViewer QuickSupport (keuze Joshua, 9-12-2026).
     De downloadlinks gaan rechtstreeks naar TeamViewer; wij hosten het programma niet zelf. --}}

@php
	$win = 'https://download.teamviewer.com/download/TeamViewerQS.exe';
	$mac = 'https://download.teamviewer.com/download/TeamViewerQS.dmg';
	$dl = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v12m0 0-4.5-4.5M12 15l4.5-4.5M4 17v3h16v-3"/></svg>';
@endphp

@section('title', 'Hulp op afstand | Beter Geregeld ICT')
@section('description', 'Laat een medewerker van Beter Geregeld meekijken op uw scherm via TeamViewer QuickSupport. Zo werkt het, en waar u op let.')

@section('content')

<div class="bg2-kruimel"><div class="bg2-wrap"><a href="{{ route('home') }}">Home</a> &gt; Hulp op afstand</div></div>

<section class="bg2-sectie">
	<div class="bg2-wrap bg2-twee">
		<div class="bg2-breed bg2-kader bg2-kader-ruim bg2-artikel">
			<h1 class="bg2-h1" style="font-size:34px">Hulp op afstand</h1>
			<p>Met hulp op afstand kijkt een medewerker van Beter Geregeld mee op uw scherm, terwijl u aan de telefoon blijft. Zo lossen we de meeste vragen direct op, zonder dat we langs hoeven te komen.</p>

			<div class="bg2-let-op">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#7A5A12" stroke-width="1.8" aria-hidden="true" style="flex:0 0 auto;margin-top:2px"><path d="M12 9v4m0 3.5h.01M10.3 3.9 2.4 17.6A2 2 0 0 0 4.1 20.6h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
				<div><strong>Start dit alleen als u ons zelf heeft gebeld</strong>Wij bellen nooit onverwacht om mee te kijken op uw computer en vragen nooit om wachtwoorden of bankgegevens. Twijfelt u of iemand echt van Beter Geregeld is? Hang op en bel ons zelf op <a href="tel:+31882545101">088 254 5101</a>.</div>
			</div>

			<h2>Zo werkt het</h2>
			<ol>
				<li>Bel <a href="tel:+31882545101">088 254 5101</a> of maak een <a href="/nl/contact?soort=ticket">ticket</a> aan. De medewerker vraagt u het programma te starten.</li>
				<li>Download hieronder TeamViewer QuickSupport voor uw computer en open het. Installeren is niet nodig.</li>
				<li>Lees uw ID en wachtwoord voor die het programma toont. Pas daarna kan de medewerker uw scherm zien.</li>
			</ol>

			<div class="bg2-blok bg2-blok-grijs" style="margin:20px 0 8px">
				<div class="bg2-blok-kop">Kies uw computer</div>
				<div class="bg2-rij" style="margin-top:8px">
					<a href="{{ $win }}" class="bg2-knop-rand" rel="nofollow" data-track="hulp_download_windows">{!! $dl !!}Download voor Windows</a>
					<a href="{{ $mac }}" class="bg2-knop-rand" rel="nofollow" data-track="hulp_download_mac">{!! $dl !!}Download voor macOS</a>
				</div>
				<p class="bg2-klein" style="margin:10px 0 0">We gebruiken TeamViewer QuickSupport. Op een tablet of telefoon kunnen we niet meekijken.</p>
				<details style="margin-top:14px">
					<summary style="cursor:pointer;font-weight:600">Uitleg voor Windows</summary>
					<ol style="margin-top:8px">
						<li>Open het bestand TeamViewerQS.exe onderin of rechtsboven in uw browser, of in de map Downloads.</li>
						<li>Vraagt Windows of u wijzigingen wilt toestaan? Kies Ja. Accepteer daarna de voorwaarden van TeamViewer.</li>
						<li>Het programma toont uw ID en een wachtwoord. Lees beide voor aan de medewerker.</li>
					</ol>
				</details>
				<details style="margin-top:8px">
					<summary style="cursor:pointer;font-weight:600">Uitleg voor macOS</summary>
					<ol style="margin-top:8px">
						<li>Open het bestand TeamViewerQS.dmg in de map Downloads en dubbelklik op TeamViewer QuickSupport.</li>
						<li>De eerste keer vraagt macOS om toestemming voor schermopname en toegankelijkheid. Zet beide aan via Systeeminstellingen, Privacy en beveiliging.</li>
						<li>Het programma toont uw ID en een wachtwoord. Lees beide voor aan de medewerker.</li>
					</ol>
				</details>
			</div>

			<h2>Wat de medewerker wel en niet kan</h2>
			<div class="bg2-twee" style="gap:8px 32px">
				<div style="flex:1 1 260px">
					<h3>Wel</h3>
					<ul>
						<li>Uw scherm zien zolang de sessie loopt</li>
						<li>Muis en toetsenbord bedienen als u dat toestaat</li>
						<li>Bestanden overzetten, alleen na uw akkoord</li>
					</ul>
				</div>
				<div style="flex:1 1 260px">
					<h3>Niet</h3>
					<ul>
						<li>Meekijken zonder dat u het programma zelf start</li>
						<li>Later opnieuw verbinden; de toegang stopt als u het venster sluit</li>
						<li>Iets doen wat u niet ziet: u kijkt altijd mee en kunt op elk moment stoppen</li>
					</ul>
				</div>
			</div>
			<p class="bg2-klein">We nemen sessies niet op. Lees meer in onze <a href="{{ route('legal.privacy') }}">privacyverklaring</a>.</p>
		</div>

		<aside class="bg2-zijkolom">
			<div class="bg2-blok">
				<div class="bg2-blok-kop">Nog niet aan de lijn?</div>
				<p>Bel ons eerst, dan starten we de sessie samen.</p>
				<a href="tel:+31882545101" class="bg2-knop">088 254 5101</a>
				<p class="bg2-klein" style="margin-top:10px">Bereikbaar op werkdagen van 09:00 tot 17:00.</p>
			</div>
			<div class="bg2-blok">
				<div class="bg2-blok-kop">Geen haast?</div>
				<p>Maak een ticket aan. We plannen dan een moment om mee te kijken dat u uitkomt.</p>
				<a href="/nl/contact?soort=ticket" class="bg2-sterk">Ticket aanmaken</a>
			</div>
			<div class="bg2-blok bg2-blok-grijs">
				<div class="bg2-blok-kop">Staat TeamViewer al op uw computer?</div>
				<p>Dan hoeft u niets te downloaden. Open TeamViewer en lees uw ID en wachtwoord voor aan de medewerker.</p>
			</div>
		</aside>
	</div>
</section>

@endsection
