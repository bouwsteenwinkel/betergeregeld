<?php

/**
 * Voorbeeldsites voor klanten, elk op een eigen subdomein met een willekeurige code:
 * jaden-k7m4x2pq9wab.betergeregeld.com. Zie App\Http\Middleware\ToonVoorbeeldsite.
 */
return [
	// Het domein waar de subdomeinen onder vallen. Vereist een wildcard-DNS-record
	// (*.betergeregeld.com) dat bij deze site uitkomt.
	'domein' => env('VOORBEELD_DOMEIN', 'betergeregeld.com'),

	// Bestanden van de voorbeelden: één map per voorbeeld. Bewust BUITEN public/,
	// anders levert IIS ze uit aan iedereen die de mapnaam raadt.
	'map' => base_path('voorbeelden'),
];
