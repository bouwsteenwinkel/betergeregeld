@extends('layouts.app')

{{-- Inloggen op het klantportaal: stap 'mail' (adres invullen) of 'code' (6 cijfers). --}}

@section('title', 'Klantportaal | Beter Geregeld ICT')
@section('description', 'Log in op het klantportaal van Beter Geregeld ICT met een code per e-mail.')
@section('robots', 'noindex,follow')

@section('content')
<div class="bg2-kruimel"><div class="bg2-wrap"><a href="{{ route('home') }}">Home</a> &gt; Klantportaal</div></div>
<section class="bg2-sectie">
	<div class="bg2-wrap bg2-twee">
		<div class="bg2-breed bg2-kader bg2-kader-ruim" style="max-width:620px">
			<h1 class="bg2-h1" style="font-size:34px">Klantportaal</h1>
			@if (session('status'))
				<div class="bg2-melding" role="status">{{ session('status') }}</div>
			@endif
			@if ($stap === 'mail')
				<p class="bg2-tekst">Vul het e-mailadres in waarmee u bij ons bekend bent. U ontvangt een code van 6 cijfers om in te loggen. Een wachtwoord is niet nodig.</p>
				<form method="POST" action="{{ route('portal.send-code', ['locale' => 'nl']) }}" class="bg2-formulier bg2-formulier-1">
					@csrf
					<label class="bg2-veld">E-mailadres
						<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
					</label>
					@error('email')<div class="bg2-fout">{{ $message }}</div>@enderror
					<button type="submit" class="bg2-knop">Stuur mij een code</button>
				</form>
			@else
				<p class="bg2-tekst">Als <strong>{{ $email }}</strong> toegang heeft tot het portaal, staat er nu een code in uw mailbox. De code is 15 minuten geldig.</p>
				<form method="POST" action="{{ route('portal.verify', ['locale' => 'nl']) }}" class="bg2-formulier bg2-formulier-1">
					@csrf
					<label class="bg2-veld">Code van 6 cijfers
						<input type="text" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9 ]*" maxlength="12" required autofocus style="font-size:24px;letter-spacing:6px;max-width:220px">
					</label>
					@error('code')<div class="bg2-fout">{{ $message }}</div>@enderror
					<button type="submit" class="bg2-knop">Inloggen</button>
				</form>
				<p class="bg2-klein" style="margin-top:16px">Geen mail ontvangen? Kijk in uw map met ongewenste mail, of <a href="/nl/portaal">vraag een nieuwe code aan</a>.</p>
			@endif
		</div>
		<aside class="bg2-zijkolom">
			<div class="bg2-blok">
				<div class="bg2-blok-kop">Waarvoor is het portaal?</div>
				<ul style="margin:0;padding-left:18px">
					<li>Tickets aanmaken en volgen</li>
					<li>Uw diensten bij ons bekijken</li>
					<li>Facturen downloaden</li>
					<li>Collega's toegang geven</li>
				</ul>
			</div>
			<div class="bg2-blok bg2-blok-grijs">
				<div class="bg2-blok-kop">Nog geen toegang?</div>
				<p>Het portaal is voor klanten met een lopende dienst. Vraag toegang aan via <a href="mailto:info@betergeregeld.com">info@betergeregeld.com</a>, of meld uw vraag zonder in te loggen als <a href="/nl/contact?soort=ticket">ticket</a>.</p>
			</div>
		</aside>
	</div>
</section>
@endsection
