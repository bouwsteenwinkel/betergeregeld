@extends('portal._opmaak')
@section('title', 'Facturen | Klantportaal Beter Geregeld ICT')
@section('portaal')
<h1 class="bg2-h1" style="font-size:30px">Facturen</h1>
@if ($invoices->isEmpty())
	<p class="bg2-tekst">Er staan nog geen facturen in het portaal. Facturen van vóór de start van het portaal ontvangt u op verzoek per mail.</p>
@else
	<div class="bg2-tabel-wrap">
	<table class="bg2-tabel">
		<thead><tr><th>Factuur</th><th>Datum</th><th>Vervalt</th><th style="text-align:right">Bedrag</th><th>Status</th><th></th></tr></thead>
		<tbody>
		@foreach ($invoices as $f)
			<tr>
				<td>{{ $f->invoice_number }}</td>
				<td>{{ \Illuminate\Support\Carbon::parse($f->issue_date)->format('d-m-Y') }}</td>
				<td>{{ $f->due_date ? \Illuminate\Support\Carbon::parse($f->due_date)->format('d-m-Y') : '' }}</td>
				<td style="text-align:right;white-space:nowrap">€ {{ number_format((float) $f->total, 2, ',', '.') }}</td>
				<td>{{ $f->status === 'paid' ? 'Betaald' : 'Openstaand' }}</td>
				<td><a href="/nl/portaal/facturen/{{ $f->id }}/pdf" class="bg2-sterk">Pdf</a></td>
			</tr>
		@endforeach
		</tbody>
	</table>
	</div>
	<p class="bg2-klein" style="margin-top:12px">Vragen over een factuur? Maak een ticket aan met soort Vraag.</p>
@endif
@endsection
