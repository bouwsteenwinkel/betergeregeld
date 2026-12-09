@extends('portal._opmaak')
@section('title', 'Gegevens | Klantportaal Beter Geregeld ICT')
@section('portaal')
<h1 class="bg2-h1" style="font-size:30px">Gegevens en collega's</h1>
<table class="bg2-kort" style="margin-bottom:8px">
	<tr><td>Bedrijf</td><td>{{ $client->name }}</td></tr>
	@if ($client->address)<tr><td>Adres</td><td style="white-space:pre-line">{{ $client->address }}</td></tr>@endif
	@if ($client->invoice_email)<tr><td>Factuuradres e-mail</td><td>{{ $client->invoice_email }}</td></tr>@endif
</table>
<p class="bg2-klein">Klopt er iets niet? Geef het door via een ticket.</p>

<h2 class="bg2-h3" style="font-size:20px;margin-top:24px">Wie heeft toegang</h2>
<div class="bg2-tabel-wrap">
<table class="bg2-tabel">
	<thead><tr><th>Naam</th><th>E-mail</th><th>Rol</th><th>Laatst ingelogd</th></tr></thead>
	<tbody>
	@foreach ($contacts as $p)
		<tr @class(['bg2-gedimd' => ! $p->active])>
			<td>{{ $p->name }}</td><td>{{ $p->email }}</td><td>{{ $p->roleLabel() }}</td>
			<td class="bg2-klein">{{ $p->last_login_at?->format('d-m-Y') ?? 'Nog niet' }}</td>
		</tr>
	@endforeach
	</tbody>
</table>
</div>

@if ($portalContact->role === 'beheerder')
	<h2 class="bg2-h3" style="font-size:20px;margin-top:24px">Collega toevoegen</h2>
	<form method="POST" action="{{ route('portal.details.colleague', ['locale' => 'nl']) }}" class="bg2-formulier bg2-formulier-1">
		@csrf
		<div class="bg2-rij">
			<label class="bg2-veld" style="flex:1 1 200px">Naam<input type="text" name="name" value="{{ old('name') }}" required maxlength="120"></label>
			<label class="bg2-veld" style="flex:1 1 240px">E-mailadres<input type="email" name="email" value="{{ old('email') }}" required maxlength="190"></label>
		</div>
		<label class="bg2-veld">Rol
			<select name="role">@foreach (\App\Models\Portal\PortalContact::ROLES as $k => $v)<option value="{{ $k }}" @selected(old('role', 'meldingen') === $k)>{{ $v }}</option>@endforeach</select>
		</label>
		@error('name')<div class="bg2-fout">{{ $message }}</div>@enderror
		@error('email')<div class="bg2-fout">{{ $message }}</div>@enderror
		<button type="submit" class="bg2-knop">Toegang geven</button>
	</form>
	<p class="bg2-klein" style="margin-top:10px">Iemand de toegang afnemen? Laat het ons weten via een ticket, dan zetten we het account direct uit.</p>
@endif
@endsection
