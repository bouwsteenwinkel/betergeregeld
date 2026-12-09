{{--
	Kop van de huisstijl van december 2026 (concept "Beter Geregeld ICT v2", canvas
	https://claude.ai/artifact/Ay3xJyE2SEJ1z6yufQ2Ma7). Bovenbalk met de vaste klantroutes
	(bellen, klantportaal, hulp op afstand, ticket) en daaronder het tekstlogo met het menu.

	Verwacht uit layouts/app: $en, $currentLocale, $pathTail, $navOplossingen, $oplossingenActief.
	De id's bg-nav-toggle, bg-mobile-nav en bg-oplossingen(-knop/-paneel) horen bij de scripts
	in de layout: niet hernoemen.
--}}
@php
	$kopActief = fn (bool $actief) => $actief ? ' is-actief' : '';
	$kopTicket = '/' . $currentLocale . '/contact?soort=ticket';
@endphp
{{-- Bovenbalk + kop blijven samen bovenaan staan (sticky, 9-12-2026 op verzoek van Joshua);
     na een stukje scrollen wordt de kop compacter via de klasse is-compact (script in de layout). --}}
<div class="bg2-plakkop" id="bg2-plakkop">
<div class="bg2-top">
	<div class="bg2-wrap bg2-top-rij">
		<a href="tel:+31882545101" class="bg2-top-tel">{{ $en ? 'Call us' : 'Bel ons' }}: 088 254 5101</a>
		<a href="/nl/portaal" class="bg2-top-link">{{ $en ? 'Client portal' : 'Klantportaal' }}</a>
		<a href="/nl/hulp-op-afstand" class="bg2-top-link bg2-top-ico">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v12m0 0-4.5-4.5M12 15l4.5-4.5M4 17v3h16v-3"/></svg>{{ $en ? 'Remote support' : 'Hulp op afstand' }}
		</a>
		@auth
			<a href="{{ route('dashboard') }}" class="bg2-top-link">{{ __('Dashboard') }}</a>
		@endauth
		<span class="bg2-top-talen">
			@foreach (\App\Http\Middleware\SetLocale::SUPPORTED as $loc)
				<a href="/{{ $loc }}{{ $pathTail }}" class="bg2-top-link{{ $loc === $currentLocale ? ' is-actief' : '' }}" hreflang="{{ $loc }}">{{ strtoupper($loc) }}</a>
			@endforeach
		</span>
		<a href="{{ $kopTicket }}" class="bg2-top-ticket">{{ $en ? 'Create a ticket' : 'Ticket aanmaken' }}</a>
	</div>
</div>

<header class="bg2-kop">
	<div class="bg2-wrap bg2-kop-rij">
		<a href="{{ route('home') }}" class="bg2-logo">
			<span class="bg2-logo-naam">Beter Geregeld</span>
			<span class="bg2-logo-sub">{{ $en ? 'IT services · since 1989' : 'ICT-diensten · sinds 1989' }}</span>
		</a>

		<nav class="bg2-nav" aria-label="{{ __('Hoofdmenu') }}">
			<a href="{{ route('home') }}" class="{{ $kopActief(request()->is($currentLocale)) }}">Home</a>
			<div class="bg2-uitklap" id="bg-oplossingen">
				<button type="button" id="bg-oplossingen-knop" class="{{ $kopActief($oplossingenActief) }}" aria-expanded="false" aria-controls="bg-oplossingen-paneel">
					{{ __('Diensten') }}
					<svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m3 4.5 3 3 3-3"/></svg>
				</button>
				<div id="bg-oplossingen-paneel" class="hidden bg2-paneel">
					@foreach ($navOplossingen as $groep => $items)
						<div>
							<p class="bg2-paneel-kop">{{ $groep }}</p>
							@foreach ($items as [$href, $label, $sub])
								<a href="{{ $href }}"><strong>{{ $label }}</strong><span>{{ $sub }}</span></a>
							@endforeach
						</div>
					@endforeach
				</div>
			</div>
			<a href="/nl/cases" class="{{ $kopActief(request()->is('*/cases')) }}">Cases</a>
			<a href="/{{ $currentLocale }}/over" class="{{ $kopActief(request()->is('*/over')) }}">{{ __('Over ons') }}</a>
			<a href="/nl/blog" class="{{ $kopActief(request()->is('*blog*')) }}">Blog</a>
			<a href="/{{ $currentLocale }}/contact" class="{{ $kopActief(request()->is('*contact*')) }}">{{ __('Contact') }}</a>
		</nav>

		<button type="button" id="bg-nav-toggle" class="bg2-menuknop" aria-label="{{ __('Menu') }}" aria-expanded="false" aria-controls="bg-mobile-nav">
			<svg id="bg-nav-icon-open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
			<svg id="bg-nav-icon-close" class="hidden" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
		</button>
	</div>

	<div id="bg-mobile-nav" class="hidden bg2-mobiel">
		<div class="bg2-wrap">
			<a href="{{ route('home') }}">Home</a>
			<a href="/{{ $currentLocale }}/diensten">{{ __('Diensten') }}</a>
			@foreach ($navOplossingen as $groep => $items)
				@foreach ($items as [$href, $label, $sub])
					<a href="{{ $href }}" class="bg2-mobiel-sub">{{ $label }}</a>
				@endforeach
			@endforeach
			<a href="/nl/cases">Cases</a>
			<a href="/{{ $currentLocale }}/over">{{ __('Over ons') }}</a>
			<a href="/nl/blog">Blog</a>
			<a href="/{{ $currentLocale }}/contact">{{ __('Contact') }}</a>
			<a href="/nl/portaal">{{ $en ? 'Client portal' : 'Klantportaal' }}</a>
			<a href="/nl/hulp-op-afstand">{{ $en ? 'Remote support' : 'Hulp op afstand' }}</a>
			@auth
				<a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
			@else
				<a href="{{ route('login') }}">{{ $en ? 'Log in (tools)' : 'Inloggen tools en boekhouden' }}</a>
			@endauth
			<a href="{{ route('legal.cookies') }}" data-cmp-open-prefs>{{ $en ? 'Cookie preferences' : 'Cookievoorkeuren' }}</a>
			<a href="{{ $kopTicket }}" class="bg2-knop bg2-mobiel-knop">{{ $en ? 'Create a ticket' : 'Ticket aanmaken' }}</a>
		</div>
	</div>
</header>
</div>
