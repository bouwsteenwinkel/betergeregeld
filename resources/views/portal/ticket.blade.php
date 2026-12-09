@extends('portal._opmaak')
@section('title', $ticket->number . ' | Klantportaal Beter Geregeld ICT')
@section('portaal')
<p class="bg2-klein" style="margin:0"><a href="/nl/portaal/tickets">Alle tickets</a></p>
<h1 class="bg2-h1" style="font-size:30px;margin-top:6px">{{ $ticket->subject }}</h1>
<table class="bg2-kort" style="margin-bottom:20px">
	<tr><td>Nummer</td><td>{{ $ticket->number }}</td></tr>
	<tr><td>Status</td><td><span class="bg2-status bg2-status-{{ $ticket->status }}">{{ $ticket->statusLabel() }}</span></td></tr>
	<tr><td>Soort en prioriteit</td><td>{{ $ticket->kindLabel() }} · {{ $ticket->priorityLabel() }}</td></tr>
	@if ($ticket->subject_system)<tr><td>Dienst of systeem</td><td>{{ $ticket->subject_system }}</td></tr>@endif
	<tr><td>Aangemaakt</td><td>{{ $ticket->created_at->format('d-m-Y H:i') }}</td></tr>
</table>

<h2 class="bg2-h3" style="font-size:20px">Berichten</h2>
@foreach ($ticket->publicMessages as $m)
	<div @class(['bg2-bericht', 'bg2-bericht-wij' => $m->author_type === 'medewerker'])>
		<div class="bg2-bericht-kop"><strong>{{ $m->author_name }}</strong>@if ($m->author_type === 'medewerker') · Beter Geregeld @endif<span class="bg2-klein"> · {{ $m->created_at->format('d-m-Y H:i') }}</span></div>
		<div style="white-space:pre-line">{{ $m->body }}</div>
		@foreach ($m->attachments as $a)
			<div style="margin-top:8px"><a href="/nl/portaal/tickets/{{ $ticket->number }}/bijlage/{{ $a->id }}">{{ $a->original_name }}</a> <span class="bg2-klein">({{ number_format(max(1, ceil($a->size / 1024)), 0, ',', '.') }} kB)</span></div>
		@endforeach
	</div>
@endforeach

<h2 class="bg2-h3" style="font-size:20px;margin-top:24px">{{ $ticket->isOpen() ? 'Reageren' : 'Toch nog iets?' }}</h2>
@unless ($ticket->isOpen())
	<p class="bg2-klein">Dit ticket is afgerond. Met een reactie zetten we het weer open.</p>
@endunless
<form method="POST" action="{{ route('portal.tickets.reply', ['locale' => 'nl', 'number' => $ticket->number]) }}" enctype="multipart/form-data" class="bg2-formulier bg2-formulier-1">
	@csrf
	<label class="bg2-veld">Uw bericht
		<textarea name="message" rows="5" required maxlength="10000">{{ old('message') }}</textarea>
	</label>
	@error('message')<div class="bg2-fout">{{ $message }}</div>@enderror
	<label class="bg2-veld">Bijlage (optioneel, max. 10 MB)
		<input type="file" name="bijlage">
	</label>
	@error('bijlage')<div class="bg2-fout">{{ $message }}</div>@enderror
	<button type="submit" class="bg2-knop">Versturen</button>
</form>
@endsection
