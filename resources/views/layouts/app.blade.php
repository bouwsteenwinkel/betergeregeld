<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@php
	$__bg_locale  = app()->getLocale();
	$__bg_path    = request()->path();
	$__bg_pparts  = explode('/', ltrim($__bg_path, '/'));
	$__bg_tail    = count($__bg_pparts) > 1 ? '/' . implode('/', array_slice($__bg_pparts, 1)) : '';
	$__bg_canon_path = '/' . $__bg_locale . $__bg_tail;
	$__bg_canonical  = url($__bg_canon_path);
	// Een view mag de canonical overschrijven. Nodig voor paginering: het pad
	// hierboven komt uit request()->path() en bevat dus géén querystring,
	// waardoor /nl/blog?page=3 naar /nl/blog canonicaliseerde. Zo'n pagina
	// zegt dan tegen Google "ik ben niet echt" terwijl er 29 artikelen op
	// staan die nergens anders vandaan gelinkt worden — in augustus 2026
	// stonden er 329 blog-artikelen als "gevonden, nooit gecrawld".
	// De channel-blog deed dit al goed (channels/blog/index.blade.php:6).
	$__bg_canon_override = trim((string) View::yieldContent('canonical'));
	if ($__bg_canon_override !== '') $__bg_canonical = $__bg_canon_override;
	// yieldContent kan een al door Blade ge-escapete string opleveren; eerst
	// terug naar plain text decoden, daarna laat Blade's {{ }} ze opnieuw
	// nét één keer escapen.
	$__bg_og_title_raw = html_entity_decode((string) View::yieldContent('title'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
	$__bg_og_desc_raw  = html_entity_decode((string) View::yieldContent('description'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
	$__bg_og_title = trim($__bg_og_title_raw) !== '' ? trim($__bg_og_title_raw) : config('app.name');
	$__bg_og_desc  = trim($__bg_og_desc_raw) !== ''
		? trim($__bg_og_desc_raw)
		: __('Beter Geregeld ICT helpt bedrijven met maatwerk websites, klantportalen, API-koppelingen, procesautomatisering, beveiliging en technische optimalisatie.');
@endphp
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="robots" content="@yield('robots', 'index,follow,max-image-preview:large,max-snippet:-1')">

	{{-- Local SEO + mobile / browser hints --}}
	<meta name="geo.region" content="NL">
	<meta name="geo.placename" content="Bussum">
	<meta name="geo.position" content="52.275;5.166">
	<meta name="ICBM" content="52.275, 5.166">
	<meta name="theme-color" content="#1C2733">
	<meta name="format-detection" content="telephone=no">
	<meta name="apple-mobile-web-app-title" content="Beter Geregeld">
	<meta name="application-name" content="Beter Geregeld">

	<title>@yield('title', config('app.name'))</title>
	<meta name="description" content="@yield('description', __('Beter Geregeld ICT helpt bedrijven met maatwerk websites, klantportalen, API-koppelingen, procesautomatisering, beveiliging en technische optimalisatie.'))">

	{{-- Canonical + hreflang per locale (per-page override via @push('head')).

		 ALLEEN TALEN DIE ER ECHT ZIJN. Dit lijstje stond op SetLocale::SUPPORTED en wisselde blind
		 het taalvoorvoegsel in de URL om. Dat klopt voor de vaste pagina's — die bestaan in beide
		 talen — maar niet voor de blog: 357 gepubliceerde artikelen bestaan alleen in het
		 Nederlands, en die riepen zo tegen Google "er is ook een Engelse versie" terwijl /en/blog/…
		 een 410 geeft. Search Console meldde daardoor 303 pagina's als "Niet gevonden" (410 valt in
		 diezelfde bak) en de validatie van 03-07-2026 mislukte, want aan die URL's veranderde niets.

		 Een view die het beter weet geeft $hreflangLocales mee; de rest houdt alle ondersteunde
		 talen, want daar is het wél waar. --}}
	@php
		$__bg_alts     = \App\Support\Hreflang::alternates($hreflangLocales ?? null);
		$__bg_xdefault = \App\Support\Hreflang::xDefault($__bg_alts);
	@endphp
	<link rel="canonical" href="{{ $__bg_canonical }}">
	@foreach ($__bg_alts as $__bg_loc)
		<link rel="alternate" hreflang="{{ $__bg_loc }}" href="{{ url('/' . $__bg_loc . $__bg_tail) }}">
	@endforeach
	@if ($__bg_xdefault)
		<link rel="alternate" hreflang="x-default" href="{{ url('/' . $__bg_xdefault . $__bg_tail) }}">
	@endif

	{{-- Open Graph defaults (per-page override via @section('og_type', '...') etc) --}}
	<meta property="og:type" content="@yield('og_type', 'website')">
	<meta property="og:locale" content="{{ str_replace('-', '_', $__bg_locale) }}_NL">
	<meta property="og:site_name" content="Beter Geregeld ICT">
	<meta property="og:title" content="{{ $__bg_og_title }}">
	<meta property="og:description" content="{{ $__bg_og_desc }}">
	<meta property="og:url" content="{{ $__bg_canonical }}">
	<meta property="og:image" content="@yield('og_image', url('/og-image.png'))">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="630">
	<meta property="og:image:alt" content="Beter Geregeld ICT, maatwerk websites, koppelingen en automatisering">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:image" content="@yield('og_image', url('/og-image.png'))">

	{{-- SVG eerst: die schaalt scherp mee op elk scherm. De .ico blijft staan voor
	     oudere browsers en voor /favicon.ico, waar een browser sowieso naar vraagt.
	     Zelfde volgorde als channels/partials/favicon.blade.php. --}}
	<link rel="icon" href="/favicon.svg" type="image/svg+xml">
	<link rel="icon" href="/favicon.ico" sizes="32x32">
	<link rel="apple-touch-icon" href="/apple-touch-icon.png">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
	@vite(['resources/css/app.css', 'resources/js/app.js'])

	{{-- Organization + LocalBusiness baseline JSON-LD --}}
	<script type="application/ld+json">
	{!! json_encode([
		"\x40context"    => 'https://schema.org',
		"\x40type"       => 'Organization',
		"\x40id"         => url('/#organization'),
		'name'        => 'Beter Geregeld ICT',
		'alternateName' => 'Beter Geregeld',
		'url'         => url('/'),
		'logo'        => url('/favicon.ico'),
		'email'       => 'info@betergeregeld.com',
		'telephone'   => '+31882545101',
		'foundingDate' => '1989',
		'address'     => [
			"\x40type"           => 'PostalAddress',
			'streetAddress'   => 'T.B. Huurmanlaan 5',
			'postalCode'      => '1403 SL',
			'addressLocality' => 'Bussum',
			'addressCountry'  => 'NL',
		],
		'sameAs'      => [],
	], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
	</script>
	<script type="application/ld+json">
	{!! json_encode([
		"\x40context"   => 'https://schema.org',
		"\x40type"      => 'WebSite',
		"\x40id"        => url('/#website'),
		'name'          => 'Beter Geregeld ICT',
		'alternateName' => 'Beter Geregeld',
		'url'           => url('/'),
		'inLanguage'    => ['nl-NL', 'en-NL'],
		'publisher'     => ["\x40id" => url('/#organization')],
	], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
	</script>
	<script type="application/ld+json">
	{!! json_encode([
		"\x40context"    => 'https://schema.org',
		"\x40type"       => 'LocalBusiness',
		"\x40id"         => url('/#localbusiness'),
		'name'        => 'Beter Geregeld ICT',
		'image'       => url('/favicon.ico'),
		'url'         => url('/'),
		'email'       => 'info@betergeregeld.com',
		'telephone'   => '+31882545101',
		'priceRange'  => '€€',
		'address'     => [
			"\x40type"           => 'PostalAddress',
			'streetAddress'   => 'T.B. Huurmanlaan 5',
			'postalCode'      => '1403 SL',
			'addressLocality' => 'Bussum',
			'addressCountry'  => 'NL',
		],
	], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
	</script>

	{{-- Bezoekers voor het kiosk-scherm; zie de partial. --}}
	@include('partials.page-view-beacon')

	@stack('head')
</head>
<body class="font-sans antialiased min-h-screen flex flex-col">
	@php
		$currentLocale = app()->getLocale();
		$pathParts = explode('/', ltrim(request()->path(), '/'));
		$pathTail = count($pathParts) > 1 ? '/' . implode('/', array_slice($pathParts, 1)) : '';

		// Hoofdmenu rond de positionering van 13-10-2026 (homepage = ProcesScan): eerst het
		// probleem (Oplossingen, Praktijkvoorbeelden, ProcesScan), daarna de rest. De losse
		// diensten en producten zitten in het Oplossingen-uitklapmenu in plaats van ieder een
		// eigen plek bovenin; ook de AI Telefoniste, die daar sinds 11-09 apart stond.
		// De kernpagina's zijn alleen Nederlands, dus die linken altijd naar /nl.
		$en = $currentLocale === 'en';
		$navOplossingen = [
			($en ? 'Automate' : 'Automatiseren') => [
				['/nl/processen-automatiseren', $en ? 'Process automation' : 'Processen automatiseren', $en ? 'Recurring work that runs by itself' : 'Terugkerend werk dat vanzelf loopt'],
				['/nl/api-koppelingen', $en ? 'System integrations' : 'Systeemkoppelingen', $en ? 'CRM, webshop and accounting in sync' : 'CRM, webshop en administratie gekoppeld'],
				['/nl/maatwerk-webapplicatie', $en ? 'Custom software' : 'Maatwerksoftware', $en ? 'When off-the-shelf does not fit' : 'Als standaardsoftware niet past'],
				['/nl/klantportaal-laten-maken', $en ? 'Client portal' : 'Klantportaal', $en ? 'Information and actions in one place' : 'Informatie en acties op één plek'],
				['/' . $currentLocale . '/slimmer-werken-met-ai', $en ? 'Working smarter with AI' : 'Slimmer werken met AI', $en ? 'Analysis, classification, preparation' : 'Analyseren, sorteren, voorbereiden'],
			],
			($en ? 'Ready-made' : 'Kant-en-klaar') => [
				['/nl/ai-telefoniste', $en ? 'AI receptionist' : 'AI Telefoniste', $en ? 'Answers the phone 24/7' : 'Neemt 24/7 de telefoon op'],
				['/' . $currentLocale . '/accessguard', 'AccessGuard', $en ? 'Who has access to what' : 'Wie heeft waar toegang toe'],
				['/nl/backup-en-monitoring', $en ? 'Backup & monitoring' : 'Backup & monitoring', $en ? 'Know it works, every day' : 'Elke dag weten dat het werkt'],
				['/' . $currentLocale . '/tools', $en ? 'Free tools' : 'Gratis tools', $en ? 'IBAN, VAT, PDF and more' : 'IBAN, btw, PDF en meer'],
				['/' . $currentLocale . '/diensten', $en ? 'All services' : 'Alle diensten', $en ? 'Websites, security, cookies and more' : 'Websites, beveiliging, cookies en meer'],
			],
		];
		// Oplossingen is "actief" op elke pagina uit het uitklapmenu.
		$oplossingenActief = request()->is('*diensten*', '*processen-automatiseren*', '*api-koppelingen*', '*maatwerk-webapplicatie*', '*klantportaal*', '*slimmer-werken-met-ai*', '*ai-telefoniste*', '*accessguard*', '*backup-en-monitoring*');
		// Praktijkvoorbeelden is een sectie van de NL-homepage; de ProcesScan is de knop rechts.
		$navScan = '/nl/afspraak?onderwerp=processcan';
		$linkKlasse = fn (bool $actief) => $actief ? 'text-[color:var(--color-ink)]' : 'text-[color:var(--color-ink-muted)] hover:text-[color:var(--color-ink)]';
	@endphp

	@include('partials.site-kop')
	<script>
		// Kop compacter maken na een stukje scrollen (geen animatie nodig, werkt ook bij reduced motion).
		(function () {
			var kop = document.getElementById('bg2-plakkop');
			if (!kop) return;
			var aan = false;
			function check() { var nu = window.scrollY > 60; if (nu !== aan) { aan = nu; kop.classList.toggle('is-compact', nu); } }
			window.addEventListener('scroll', check, { passive: true });
			check();
		})();
	</script>

	<script>
		(function () {
			var btn = document.getElementById('bg-nav-toggle');
			var panel = document.getElementById('bg-mobile-nav');
			if (!btn || !panel) return;
			var iOpen = document.getElementById('bg-nav-icon-open');
			var iClose = document.getElementById('bg-nav-icon-close');
			function set(open) {
				panel.classList.toggle('hidden', !open);
				btn.setAttribute('aria-expanded', open ? 'true' : 'false');
				if (iOpen) iOpen.classList.toggle('hidden', open);
				if (iClose) iClose.classList.toggle('hidden', !open);
			}
			btn.addEventListener('click', function () { set(panel.classList.contains('hidden')); });
			panel.addEventListener('click', function (e) { if (e.target.closest('a')) set(false); });
		})();

		// Oplossingen-uitklapmenu: open op hover (muis) en op klik/Enter (toetsenbord, touch);
		// Escape of focus buiten het menu sluit het weer.
		(function () {
			var wrap = document.getElementById('bg-oplossingen');
			var knop = document.getElementById('bg-oplossingen-knop');
			var paneel = document.getElementById('bg-oplossingen-paneel');
			if (!wrap || !knop || !paneel) return;
			var pijl = knop.querySelector('svg');
			var sluitTimer;
			function set(open) {
				clearTimeout(sluitTimer);
				paneel.classList.toggle('hidden', !open);
				knop.setAttribute('aria-expanded', open ? 'true' : 'false');
				if (pijl) pijl.classList.toggle('rotate-180', open);
			}
			knop.addEventListener('click', function () { set(paneel.classList.contains('hidden')); });
			wrap.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') set(true); });
			wrap.addEventListener('pointerleave', function (e) { if (e.pointerType !== 'mouse') return; sluitTimer = setTimeout(function () { set(false); }, 150); });
			wrap.addEventListener('focusout', function (e) { if (!wrap.contains(e.relatedTarget)) set(false); });
			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape' && knop.getAttribute('aria-expanded') === 'true') { set(false); knop.focus(); }
			});
			document.addEventListener('click', function (e) { if (!wrap.contains(e.target)) set(false); });
		})();
	</script>

	<main class="flex-1 w-full overflow-x-clip" id="main-content">
		@yield('content')
	</main>

	@include('partials.site-voet')

	@stack('scripts')
</body>
</html>
