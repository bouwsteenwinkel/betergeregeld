{{--
	Voet van de huisstijl van december 2026. Bedrijfsgegevens van Steenbouw B.V. (handelsnaam
	Beter Geregeld ICT); KvK en btw komen uit config/legal.php zodat er één bron is.
--}}
@php
	$voetLegal = (array) config('legal', []);
	$voetDiensten = [
		['/nl/maatwerk-webapplicatie', $en ? 'Custom software' : 'Maatwerksoftware'],
		['/nl/websites', 'Websites'],
		['/nl/api-koppelingen', $en ? 'Integrations' : 'Koppelingen'],
		['/' . $currentLocale . '/slimmer-werken-met-ai', $en ? 'AI applications' : 'AI-toepassingen'],
		['/nl/backup-en-monitoring', $en ? 'Management and hosting' : 'Beheer en hosting'],
		['/' . $currentLocale . '/diensten', $en ? 'All services' : 'Alle diensten'],
	];
@endphp
<footer class="bg2-voet">
	<div class="bg2-wrap bg2-voet-rij">
		<div>
			<div class="bg2-voet-kop">Beter Geregeld ICT</div>
			T.B. Huurmanlaan 5<br>1403 SL Bussum<br>
			<a href="tel:+31882545101">088 254 5101</a><br>
			<a href="mailto:info@betergeregeld.com">info@betergeregeld.com</a><br>
			<span class="bg2-voet-zacht">{{ $en ? 'Weekdays 09:00 to 17:00' : 'Werkdagen van 09:00 tot 17:00' }}</span>
		</div>
		<div>
			<div class="bg2-voet-kop">{{ __('Diensten') }}</div>
			@foreach ($voetDiensten as [$href, $label])
				<a href="{{ $href }}">{{ $label }}</a><br>
			@endforeach
		</div>
		<div>
			<div class="bg2-voet-kop">{{ $en ? 'Customer service' : 'Klantenservice' }}</div>
			<a href="/{{ $currentLocale }}/contact?soort=ticket">{{ $en ? 'Create a ticket' : 'Ticket aanmaken' }}</a><br>
			<a href="/nl/hulp-op-afstand">{{ $en ? 'Remote support' : 'Hulp op afstand' }}</a><br>
			<a href="/nl/portaal">{{ $en ? 'Client portal' : 'Klantportaal' }}</a><br>
			<a href="{{ route('legal.terms') }}">{{ $en ? 'Terms and conditions' : 'Algemene voorwaarden' }}</a><br>
			<a href="{{ route('legal.privacy') }}">{{ $en ? 'Privacy statement' : 'Privacyverklaring' }}</a><br>
			<a href="{{ route('legal.cookies') }}" data-cmp-open-prefs>{{ $en ? 'Cookies' : 'Cookies' }}</a>
		</div>
		<div>
			<div class="bg2-voet-kop">{{ $en ? 'More' : 'Meer' }}</div>
			<a href="/{{ $currentLocale }}/over">{{ __('Over ons') }}</a><br>
			<a href="/nl/blog">Blog</a><br>
			<a href="/{{ $currentLocale }}/tools">{{ $en ? 'Free tools' : 'Gratis tools' }}</a><br>
			<a href="/nl/ai-telefoniste">{{ $en ? 'AI receptionist' : 'AI Telefoniste' }}</a><br>
			<a href="/{{ $currentLocale }}/accessguard">AccessGuard</a><br>
			@auth
				<a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
			@else
				<a href="{{ route('login') }}">{{ $en ? 'Log in (tools)' : 'Inloggen tools' }}</a>
			@endauth
		</div>
	</div>
	<div class="bg2-wrap">
		<div class="bg2-voet-onder">
			Beter Geregeld ICT {{ $en ? 'is a trade name of' : 'is een handelsnaam van' }} {{ $voetLegal['legal_name'] ?? 'Steenbouw B.V.' }}
			· KvK {{ $voetLegal['kvk'] ?? '88321703' }}
			· {{ $en ? 'VAT' : 'Btw' }} {{ $voetLegal['btw'] ?? 'NL864578258B01' }}
			· {{ $en ? 'Previously active as' : 'Eerder actief als' }} VOS electronics, VOS automatisering, ICM results, ICM Groep {{ $en ? 'and' : 'en' }} ICM Performance
		</div>
	</div>
</footer>
