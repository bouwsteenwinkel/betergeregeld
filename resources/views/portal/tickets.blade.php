@extends('portal._opmaak')
@section('title', 'Tickets | Klantportaal Beter Geregeld ICT')
@section('portaal')
<div class="bg2-rij" style="justify-content:space-between;align-items:center;margin-bottom:16px">
	<h1 class="bg2-h1" style="font-size:30px;margin:0">Tickets</h1>
	<a href="/nl/portaal/tickets/nieuw" class="bg2-knop">Nieuw ticket</a>
</div>
@if ($tickets->isEmpty())
	<p class="bg2-tekst">Er zijn nog geen tickets. Heeft u een storing, vraag of wens? Maak dan een nieuw ticket aan.</p>
@else
	<div class="bg2-tabel-wrap">
	<table class="bg2-tabel">
		<thead><tr><th>Nummer</th><th>Onderwerp</th><th>Status</th><th>Bijgewerkt</th></tr></thead>
		<tbody>
		@foreach ($tickets as $t)
			<tr>
				<td><a href="/nl/portaal/tickets/{{ $t->number }}" class="bg2-sterk">{{ $t->number }}</a></td>
				<td>{{ $t->subject }}@if ($t->subject_system)<br><span class="bg2-klein">{{ $t->subject_system }}</span>@endif</td>
				<td><span class="bg2-status bg2-status-{{ $t->status }}">{{ $t->statusLabel() }}</span></td>
				<td class="bg2-klein">{{ $t->updated_at->format('d-m-Y H:i') }}</td>
			</tr>
		@endforeach
		</tbody>
	</table>
	</div>
	<p class="bg2-klein" style="margin-top:12px">Afgeronde tickets blijven twaalf maanden zichtbaar.</p>
@endif
@endsection
