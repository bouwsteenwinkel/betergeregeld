@extends('layouts.app')

@php
	$locale = app()->getLocale();
	$isEn = $locale !== 'nl';
	$ticketNummer = session('ticket_number');
	$pijl = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
@endphp

@section('title', ($isEn ? 'Thanks for your message' : 'Bedankt voor uw bericht') . ' | Beter Geregeld ICT')
@section('robots', 'noindex,follow')

@section('content')

<div class="bg2-kruimel"><div class="bg2-wrap"><a href="{{ route('home') }}">Home</a> &gt; <a href="/{{ $locale }}/contact">Contact</a> &gt; {{ $isEn ? 'Thank you' : 'Bedankt' }}</div></div>

<section class="bg2-sectie">
	<div class="bg2-wrap bg2-twee">
		<div class="bg2-breed bg2-kader bg2-kader-ruim" style="border-top:3px solid #245563">
			@if ($ticketNummer)
				<h1 class="bg2-h1" style="font-size:34px">{{ $isEn ? 'Your ticket has been received' : 'Uw ticket is ontvangen' }}</h1>
				<p class="bg2-tekst">{{ $isEn ? 'Your ticket number is' : 'Uw ticketnummer is' }} <strong>{{ $ticketNummer }}</strong>. {{ $isEn ? 'You will receive a confirmation by email within a few minutes.' : 'U ontvangt binnen een paar minuten een bevestiging per e-mail. Geen bevestiging gezien? Kijk dan ook in uw map met ongewenste e-mail.' }}</p>
				<h2 class="bg2-h3">{{ $isEn ? 'What happens next' : 'Wat er nu gebeurt' }}</h2>
				<p class="bg2-tekst">{{ $isEn ? 'Maarten assigns the ticket to the right colleague. You will hear from us as soon as someone is working on it.' : 'Maarten wijst de melding toe aan de juiste collega. U hoort van ons zodra iemand ermee bezig is. Heeft u toegang tot het klantportaal, dan ziet u daar de stand van uw melding.' }}</p>
			@else
				<h1 class="bg2-h1" style="font-size:34px">{{ $isEn ? 'Thank you, your message has been sent' : 'Bedankt, uw bericht is verstuurd' }}</h1>
				<p class="bg2-tekst">{{ $isEn ? 'We will contact you as soon as possible.' : 'Joshua neemt zo snel mogelijk contact met u op om uw vraag te bespreken.' }}</p>
				<p class="bg2-tekst">{{ $isEn ? 'Prefer to schedule a call right away?' : 'Wilt u meteen een moment vastleggen?' }} <a href="/nl/afspraak">{{ $isEn ? 'Schedule a call' : 'Plan een gesprek in' }}</a>.</p>
			@endif
			<p class="bg2-tekst" style="margin-top:16px">{{ $isEn ? 'Work at a standstill? Call' : 'Ligt uw werk stil? Bel dan direct' }} <a href="tel:+31882545101"><strong>088 254 5101</strong></a>.</p>
		</div>
		<aside class="bg2-zijlijst">
			<div class="bg2-zijlijst-kop">{{ $isEn ? 'Continue to' : 'Verder naar' }}</div>
			<a href="/nl/portaal">{{ $isEn ? 'Client portal' : 'Klantportaal' }}{!! $pijl !!}</a>
			<a href="/nl/hulp-op-afstand">{{ $isEn ? 'Remote support' : 'Hulp op afstand' }}{!! $pijl !!}</a>
			<a href="/{{ $locale }}/diensten">{{ $isEn ? 'Our services' : 'Onze diensten' }}{!! $pijl !!}</a>
			<a href="{{ route('home') }}">{{ $isEn ? 'Back to home' : 'Terug naar home' }}{!! $pijl !!}</a>
		</aside>
	</div>
</section>

@endsection
