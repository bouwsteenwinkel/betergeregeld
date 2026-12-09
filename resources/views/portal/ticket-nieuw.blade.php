@extends('portal._opmaak')
@section('title', 'Nieuw ticket | Klantportaal Beter Geregeld ICT')
@section('portaal')
<h1 class="bg2-h1" style="font-size:30px">Nieuw ticket</h1>
<form method="POST" action="{{ route('portal.tickets.store', ['locale' => 'nl']) }}" enctype="multipart/form-data" class="bg2-formulier bg2-formulier-1">
	@csrf
	<div class="bg2-rij">
		<label class="bg2-veld" style="flex:1 1 220px">Soort melding
			<select name="kind">@foreach (\App\Models\Ticket::KINDS as $k => $v)<option value="{{ $k }}" @selected(old('kind') === $k)>{{ $v }}</option>@endforeach</select>
		</label>
		<label class="bg2-veld" style="flex:1 1 220px">Prioriteit
			<select name="priority">@foreach (\App\Models\Ticket::PRIORITIES as $k => $v)<option value="{{ $k }}" @selected(old('priority', 'normaal') === $k)>{{ $v }}</option>@endforeach</select>
		</label>
	</div>
	<label class="bg2-veld">Over welke dienst of welk systeem?
		<input type="text" name="subject_system" value="{{ old('subject_system') }}" list="portaal-diensten" maxlength="190">
		<datalist id="portaal-diensten">@foreach ($diensten as $d)<option value="{{ $d }}">@endforeach</datalist>
	</label>
	<label class="bg2-veld">Onderwerp *
		<input type="text" name="subject" value="{{ old('subject') }}" required maxlength="190">
	</label>
	@error('subject')<div class="bg2-fout">{{ $message }}</div>@enderror
	<label class="bg2-veld">Omschrijving *
		<textarea name="message" rows="7" required maxlength="10000" placeholder="Wat gebeurt er, sinds wanneer, en wat had u verwacht?">{{ old('message') }}</textarea>
	</label>
	@error('message')<div class="bg2-fout">{{ $message }}</div>@enderror
	<label class="bg2-veld">Bijlage (optioneel, max. 10 MB)
		<input type="file" name="bijlage">
	</label>
	@error('bijlage')<div class="bg2-fout">{{ $message }}</div>@enderror
	<button type="submit" class="bg2-knop">Ticket versturen</button>
</form>
@endsection
