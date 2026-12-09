@extends('portal._opmaak')
@section('title', 'Diensten | Klantportaal Beter Geregeld ICT')
@section('portaal')
<h1 class="bg2-h1" style="font-size:30px">Uw diensten</h1>
@if ($services->isEmpty())
	<p class="bg2-tekst">Er staan nog geen diensten op uw naam in het portaal. Klopt dat niet? Maak dan een <a href="/nl/portaal/tickets/nieuw">ticket</a> aan.</p>
@else
	<div class="bg2-tabel-wrap">
	<table class="bg2-tabel">
		<thead><tr><th>Dienst</th><th>Sinds</th><th>Verlenging</th><th>Status</th></tr></thead>
		<tbody>
		@foreach ($services as $s)
			<tr>
				<td><strong>{{ $s->name }}</strong>@if ($s->note)<br><span class="bg2-klein">{{ $s->note }}</span>@endif</td>
				<td>{{ $s->since?->format('d-m-Y') ?? '' }}</td>
				<td>{{ $s->renews_on?->format('d-m-Y') ?? '' }}</td>
				<td>{{ $s->statusLabel() }}</td>
			</tr>
		@endforeach
		</tbody>
	</table>
	</div>
	<p class="bg2-klein" style="margin-top:12px">Wilt u een dienst uitbreiden of opzeggen? Maak een ticket aan, dan nemen we contact met u op.</p>
@endif
@endsection
