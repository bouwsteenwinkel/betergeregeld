{{-- 404 in de huisstijl van december 2026, alleen op betergeregeld.com zelf. Dezelfde app bedient
     ook de kanaalsites (andere domeinen); die krijgen een neutrale pagina zonder onze kop en voet. --}}
@php
	$host = request()->getHost();
	$eigenSite = str_contains($host, 'betergeregeld') || in_array($host, ['127.0.0.1', 'localhost'], true);
	if ($eigenSite) {
		// Een 404 kan buiten de {locale}-routegroep vallen; zonder standaard faalt route('home') in de kop.
		$taal = in_array(request()->segment(1), \App\Http\Middleware\SetLocale::SUPPORTED, true) ? request()->segment(1) : 'nl';
		app()->setLocale($taal);
		\Illuminate\Support\Facades\URL::defaults(['locale' => $taal]);
	}
@endphp
{{-- De huisstijl staat in een eigen bestand: Blade voert @extends altijd uit, ook binnen een @if die niet geldt.
     Daardoor kregen de kanaalsites toch onze kop, liep die vast en zag de bezoeker Laravels kale Engelse pagina. --}}
@if ($eigenSite)
@include('errors.delen.404-eigen')
@else
<!DOCTYPE html>
<html lang="nl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Pagina niet gevonden</title>
<style>body{font-family:system-ui,Arial,sans-serif;max-width:560px;margin:80px auto;padding:0 24px;color:#1C2733}a{color:#245563}</style></head>
<body><h1>Pagina niet gevonden</h1><p>Deze pagina bestaat niet (meer). <a href="/">Naar de homepage</a></p></body></html>
@endif
