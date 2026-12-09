@extends('layouts.app')

@php
	$locale = app()->getLocale();
	$isEn = $locale !== 'nl';

	$topics = [
		'cookie-banner-instellen' => $isEn ? 'Cookie banner setup' : 'Cookie banner instellen',
		'mail-beveiliging-fix' => $isEn ? 'Email security fix' : 'Mail beveiliging fix',
		'toegang-check' => $isEn ? 'Access review' : 'Toegang check',
		'website-meertalig-maken' => $isEn ? 'Make website multilingual' : 'Website meertalig maken',
		'2fa-implementeren' => $isEn ? 'Implement 2FA' : '2FA implementeren',
		'seo-check' => 'SEO check',
		'website-snelheid-verbeteren' => $isEn ? 'Improve website speed' : 'Website snelheid verbeteren',
		'website-onderhoud-uitbesteden' => $isEn ? 'Outsource maintenance' : 'Website onderhoud',
		'website-beveiligen' => $isEn ? 'Secure website' : 'Website beveiligen',
		'website-backup-en-herstel' => $isEn ? 'Backup & recovery' : 'Back-up en herstel',
		'wordpress-opschonen' => $isEn ? 'Clean up WordPress' : 'WordPress opschonen',
		'website-migratie-zonder-gedoe' => $isEn ? 'Website migration' : 'Website migratie',
		'website-structuur-check' => $isEn ? 'Website structure check' : 'Structuur check',
		'iban-check' => 'IBAN check',
		// ProcesScan (12-10-2026): de knoppen op de homepage komen hier binnen met ?topic=processcan.
		'processcan' => $isEn ? 'Free process scan' : 'Gratis ProcesScan',
		'ai-procesanalyse' => $isEn ? 'Process analysis: AI & automation' : 'Procesanalyse: AI & automatisering',
		// Kernaanbod-pagina's (11-09-2026): hun knoppen komen hier binnen met ?topic=.
		'ai-telefoniste' => $isEn ? 'AI receptionist' : 'AI Telefoniste',
		'maatwerk-webapplicatie' => $isEn ? 'Custom web application' : 'Maatwerk webapplicatie',
		'klantportaal' => $isEn ? 'Client portal' : 'Klantportaal',
		'api-koppelingen' => $isEn ? 'API integrations' : 'API-koppelingen',
		'processen-automatiseren' => $isEn ? 'Process automation' : 'Processen automatiseren',
		'backup-en-monitoring' => $isEn ? 'Backup & monitoring' : 'Backup en monitoring',
		'backup-check' => $isEn ? 'Free backup check' : 'Gratis backup-check',
		'maatwerk' => $isEn ? 'Custom / advice' : 'Maatwerk / advies',
		'anders' => $isEn ? 'Other / not sure yet' : 'Anders / nog niet zeker',
	];
@endphp

@php
	// Tabblad: ?soort=ticket opent het ticketformulier; na een fout in het ticketformulier
	// komt old('formulier') terug zodat de bezoeker op hetzelfde tabblad blijft.
	$soort = old('formulier', request()->query('soort')) === 'ticket' ? 'ticket' : 'project';
	$turnstile = app(\App\Services\Security\Turnstile::class);
	$tabUrl = fn (string $s) => '/' . $locale . '/contact' . ($s === 'ticket' ? '?soort=ticket' : '');
@endphp

@section('title', ($isEn ? 'Contact' : 'Contact en ticket aanmaken') . ' | Beter Geregeld ICT')
@section('description', $isEn ? 'Get in touch about a project, or create a support ticket.' : 'Neem contact op over een nieuw project of offerte, of maak als klant een ticket aan voor een storing of vraag.')

@section('content')

<div class="bg2-kruimel"><div class="bg2-wrap"><a href="{{ route('home') }}">Home</a> &gt; Contact</div></div>

<section class="bg2-sectie">
	<div class="bg2-wrap bg2-twee">

		<div class="bg2-breed bg2-kader">
			<div style="padding:28px 32px 0">
				<h1 class="bg2-h1" style="font-size:34px">Contact</h1>
				<p class="bg2-tekst">{{ $isEn
					? 'For a new project or quote, use the first form. Already a client with a question or an issue? Choose Create a ticket.'
					: 'Voor een nieuw project of offerte gebruikt u het eerste formulier. Bent u al klant en heeft u een vraag of storing? Kies dan Ticket aanmaken.' }}</p>
			</div>
			<div class="bg2-tabs" role="tablist">
				<a href="{{ $tabUrl('project') }}" class="bg2-tab{{ $soort === 'project' ? ' is-aan' : '' }}" role="tab" aria-selected="{{ $soort === 'project' ? 'true' : 'false' }}">{{ $isEn ? 'New project or quote' : 'Nieuw project of offerte' }}</a>
				<a href="{{ $tabUrl('ticket') }}" class="bg2-tab{{ $soort === 'ticket' ? ' is-aan' : '' }}" role="tab" aria-selected="{{ $soort === 'ticket' ? 'true' : 'false' }}">{{ $isEn ? 'Create a ticket' : 'Ticket aanmaken' }}</a>
			</div>

			<div style="padding:28px 32px 32px">
				@if ($errors->any())
					<div class="bg2-fout" role="alert">{{ $errors->first() }}</div>
				@endif

				@if ($soort === 'project')
				<form method="POST" action="{{ route('contact.store') }}" class="bg2-formulier">
					@csrf
					<label class="bg2-veld">{{ $isEn ? 'Name' : 'Naam' }} *<input name="name" type="text" required maxlength="120" value="{{ old('name') }}" autocomplete="name"></label>
					<label class="bg2-veld">{{ $isEn ? 'Company' : 'Bedrijfsnaam' }}<input name="company" type="text" maxlength="190" value="{{ old('company') }}" autocomplete="organization"></label>
					<label class="bg2-veld">{{ $isEn ? 'Email address' : 'E-mailadres' }} *<input name="email" type="email" required maxlength="190" value="{{ old('email') }}" autocomplete="email"></label>
					<label class="bg2-veld">{{ $isEn ? 'Phone number' : 'Telefoonnummer' }}<input name="phone" type="tel" maxlength="60" value="{{ old('phone') }}" autocomplete="tel"></label>
					<label class="bg2-veld bg2-vol">{{ $isEn ? 'What is it about?' : 'Waar gaat het over?' }}
						<select name="topic">
							<option value="">{{ $isEn ? 'Choose a subject (optional)' : 'Kies een onderwerp (optioneel)' }}</option>
							@foreach ($topics as $key => $label)
								<option value="{{ $key }}" @selected(old('topic', $topic) === $key)>{{ $label }}</option>
							@endforeach
						</select>
					</label>
					<label class="bg2-veld bg2-vol">{{ $isEn ? 'Your question' : 'Uw vraag' }} *<textarea name="message" rows="5" required maxlength="5000">{{ old('message') }}</textarea></label>
					<label class="bg2-vol" style="display:flex;gap:10px;align-items:center;font-size:16px"><input type="checkbox" name="terugbellen" value="1" style="width:18px;height:18px" @checked(old('terugbellen'))>{{ $isEn ? 'Please call me back' : 'Bel mij liever terug' }}</label>
					<div aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden">
						<label for="bedrijfsnaam_2">Laat dit veld leeg</label>
						<input id="bedrijfsnaam_2" name="bedrijfsnaam_2" type="text" tabindex="-1" autocomplete="off" value="">
					</div>
					@if ($turnstile->enabled())
						<div class="bg2-vol"><div class="cf-turnstile" data-sitekey="{{ $turnstile->siteKey() }}" data-language="{{ $isEn ? 'en' : 'nl' }}" data-theme="light"></div></div>
					@endif
					<div class="bg2-vol bg2-rij">
						<button type="submit" class="bg2-knop">{{ $isEn ? 'Send' : 'Versturen' }}</button>
						<span class="bg2-klein">{{ $isEn ? 'Fields marked * are required.' : 'Velden met * zijn verplicht.' }}</span>
					</div>
				</form>
				@else
				<form method="POST" action="{{ route('tickets.store', ['locale' => $locale]) }}" enctype="multipart/form-data" class="bg2-formulier">
					@csrf
					<input type="hidden" name="formulier" value="ticket">
					<label class="bg2-veld">{{ $isEn ? 'Name' : 'Naam' }} *<input name="name" type="text" required maxlength="120" value="{{ old('name') }}" autocomplete="name"></label>
					<label class="bg2-veld">{{ $isEn ? 'Company' : 'Bedrijfsnaam' }} *<input name="company" type="text" required maxlength="190" value="{{ old('company') }}" autocomplete="organization"></label>
					<label class="bg2-veld">{{ $isEn ? 'Email address' : 'E-mailadres' }} *<input name="email" type="email" required maxlength="190" value="{{ old('email') }}" autocomplete="email"></label>
					<label class="bg2-veld">{{ $isEn ? 'Phone number' : 'Telefoonnummer' }}<input name="phone" type="tel" maxlength="60" value="{{ old('phone') }}" autocomplete="tel"></label>
					<label class="bg2-veld">{{ $isEn ? 'Type' : 'Soort melding' }}
						<select name="kind">
							@foreach (\App\Models\Ticket::KINDS as $k => $l)
								<option value="{{ $k }}" @selected(old('kind') === $k)>{{ $l }}</option>
							@endforeach
						</select>
					</label>
					<label class="bg2-veld">{{ $isEn ? 'Priority' : 'Prioriteit' }}
						<select name="priority">
							@foreach (\App\Models\Ticket::PRIORITIES as $k => $l)
								<option value="{{ $k }}" @selected(old('priority', 'normaal') === $k)>{{ $l }}</option>
							@endforeach
						</select>
					</label>
					<label class="bg2-veld bg2-vol">{{ $isEn ? 'Concerns (system or website)' : 'Betreft (systeem of website)' }}<input name="subject_system" type="text" maxlength="190" value="{{ old('subject_system') }}"></label>
					<label class="bg2-veld bg2-vol">{{ $isEn ? 'Short subject' : 'Onderwerp' }} *<input name="subject" type="text" required maxlength="190" value="{{ old('subject') }}"></label>
					<label class="bg2-veld bg2-vol">{{ $isEn ? 'Description' : 'Omschrijving' }} *<textarea name="message" rows="5" required maxlength="10000">{{ old('message') }}</textarea></label>
					<label class="bg2-veld bg2-vol">{{ $isEn ? 'Attachment (max. 10 MB)' : 'Bijlage of schermafbeelding (max. 10 MB)' }}<input name="bijlage" type="file" accept=".png,.jpg,.jpeg,.gif,.webp,.pdf,.txt,.log,.docx,.xlsx,.zip" style="min-height:0;border:0;padding:4px 0"></label>
					<div aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden">
						<label for="bedrijfsnaam_3">Laat dit veld leeg</label>
						<input id="bedrijfsnaam_3" name="bedrijfsnaam_2" type="text" tabindex="-1" autocomplete="off" value="">
					</div>
					@if ($turnstile->enabled())
						<div class="bg2-vol"><div class="cf-turnstile" data-sitekey="{{ $turnstile->siteKey() }}" data-language="{{ $isEn ? 'en' : 'nl' }}" data-theme="light"></div></div>
					@endif
					<div class="bg2-vol bg2-rij">
						<button type="submit" class="bg2-knop">{{ $isEn ? 'Send ticket' : 'Ticket versturen' }}</button>
						<span class="bg2-klein">{{ $isEn ? 'Work at a standstill? Also call 088 254 5101.' : 'Ligt uw werk stil? Bel dan ook 088 254 5101.' }}</span>
					</div>
				</form>
				@endif
				@if ($turnstile->enabled())
					<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
				@endif
			</div>
		</div>

		<aside class="bg2-zijkolom">
			<div class="bg2-blok">
				<div class="bg2-blok-kop">Beter Geregeld ICT</div>
				<div style="color:#3E4A54">T.B. Huurmanlaan 5<br>1403 SL Bussum</div>
				<div style="margin-top:10px">T <a href="tel:+31882545101">088 254 5101</a><br>E <a href="mailto:info@betergeregeld.com">info@betergeregeld.com</a></div>
				<div class="bg2-klein" style="margin-top:10px">{{ $isEn ? 'Available on weekdays from 09:00 to 17:00. Visits by appointment.' : 'Bereikbaar op werkdagen van 09:00 tot 17:00. Bezoek graag op afspraak.' }}</div>
			</div>
			<div class="bg2-blok">
				<div class="bg2-blok-kop">{{ $isEn ? 'Prefer to talk?' : 'Liever een gesprek?' }}</div>
				<p>{{ $isEn ? 'Pick a time that suits you in our calendar.' : 'Kies zelf een moment in onze agenda.' }}</p>
				<a href="/nl/afspraak" class="bg2-sterk">{{ $isEn ? 'Schedule a call' : 'Afspraak inplannen' }}</a>
			</div>
			<div class="bg2-blok">
				<div class="bg2-blok-kop">{{ $isEn ? 'Remote support' : 'Hulp op afstand' }}</div>
				<p>{{ $isEn ? 'Has a colleague asked to look along? Download TeamViewer QuickSupport and read out your ID and password.' : 'Heeft een medewerker u gevraagd mee te kijken? Download TeamViewer QuickSupport en lees uw ID en wachtwoord voor aan de telefoon.' }}</p>
				<a href="/nl/hulp-op-afstand" class="bg2-knop-rand">{{ $isEn ? 'To remote support' : 'Naar hulp op afstand' }}</a>
			</div>
		</aside>

	</div>
</section>

@endsection
