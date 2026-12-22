<?php

namespace App\Http\Middleware;

use App\Models\Voorbeeldsite;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Toont een voorbeeldsite op {naam}-{code}.betergeregeld.com.
 *
 * Globale middleware, dus vóór sessies en routes: op zo'n adres is niets van de rest van
 * de app bereikbaar (geen login, geen admin). Klopt de code niet, is de link ingetrokken
 * of verlopen, of bestaat het bestand niet, dan is het antwoord steeds dezelfde 404.
 * Alle andere domeinen gaan ongemoeid door, zonder databasevraag.
 */
class ToonVoorbeeldsite
{
	/** Alleen deze soorten worden uitgeleverd; al het andere (php, config, ...) is een 404. */
	private const TYPES = [
		'html' => 'text/html; charset=UTF-8',
		'css' => 'text/css; charset=UTF-8',
		'js' => 'text/javascript; charset=UTF-8',
		'svg' => 'image/svg+xml',
		'webp' => 'image/webp',
		'avif' => 'image/avif',
		'jpg' => 'image/jpeg',
		'jpeg' => 'image/jpeg',
		'png' => 'image/png',
		'gif' => 'image/gif',
		'ico' => 'image/x-icon',
		'woff2' => 'font/woff2',
		'mp4' => 'video/mp4',
		'pdf' => 'application/pdf',
	];

	public function handle(Request $request, Closure $next): Response
	{
		$subdomein = $this->subdomein($request);
		if ($subdomein === null) {
			return $next($request);
		}

		$site = Voorbeeldsite::query()->where('subdomein', $subdomein)->first();
		$bestand = $site?->isZichtbaar() && $request->isMethodSafe()
			? $this->bestand($site->map, $request->path())
			: null;

		if ($bestand === null) {
			return $this->beveilig(response('<!doctype html><html lang="nl"><meta charset="utf-8">'
				. '<meta name="viewport" content="width=device-width, initial-scale=1"><title>Pagina niet gevonden</title>'
				. '<body style="font:18px/1.5 system-ui,sans-serif;max-width:32em;margin:15vh auto;padding:0 24px">'
				. '<h1>Pagina niet gevonden</h1><p>Deze link klopt niet of is niet meer geldig.</p></body></html>', 404), true);
		}

		$ext = strtolower(pathinfo($bestand, PATHINFO_EXTENSION));
		$antwoord = new BinaryFileResponse($bestand, 200, ['Content-Type' => self::TYPES[$ext]], false, null, true);
		$antwoord->isNotModified($request);

		return $this->beveilig($antwoord, $ext === 'html');
	}

	/** Het subdomein als dit een adres met een code is, anders null. */
	private function subdomein(Request $request): ?string
	{
		$patroon = '/^([a-z0-9-]+-[a-z0-9]{' . Voorbeeldsite::CODE_LENGTE . '})\.'
			. preg_quote(strtolower((string) config('voorbeelden.domein')), '/') . '$/D';

		return preg_match($patroon, strtolower($request->getHost()), $m) ? $m[1] : null;
	}

	private function bestand(string $map, string $pad): ?string
	{
		if (! preg_match('/^[a-z0-9-]+$/D', $map)) {
			return null;
		}
		$wortel = realpath(config('voorbeelden.map') . '/' . $map);
		$pad = trim(rawurldecode($pad), '/');
		// Alleen gewone namen: geen punt vooraan (dus ook geen ..), backslash, dubbele punt of nulbyte.
		if ($wortel === false || ($pad !== '' && ! preg_match('#^[\w-][\w.-]*(/[\w-][\w.-]*)*$#D', $pad))) {
			return null;
		}

		$doel = $wortel . ($pad === '' ? '' : '/' . $pad);
		$echt = realpath(is_dir($doel) ? $doel . '/index.html' : $doel);
		if ($echt === false || ! is_file($echt) || ! str_starts_with($echt, $wortel . DIRECTORY_SEPARATOR)) {
			return null;
		}

		return isset(self::TYPES[strtolower(pathinfo($echt, PATHINFO_EXTENSION))]) ? $echt : null;
	}

	private function beveilig(Response $antwoord, bool $altijdNavragen): Response
	{
		$h = $antwoord->headers;
		$h->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
		// De code staat in de hostnaam: geef die niet als herkomst door aan andere sites.
		$h->set('Referrer-Policy', 'same-origin');
		$h->set('X-Content-Type-Options', 'nosniff');
		$h->set('X-Frame-Options', 'SAMEORIGIN');
		// 'private' houdt Cloudflare erbuiten, anders blijft een ingetrokken voorbeeld daar staan.
		$h->set('Cache-Control', $altijdNavragen ? 'private, no-cache' : 'private, max-age=3600');

		return $antwoord;
	}
}
