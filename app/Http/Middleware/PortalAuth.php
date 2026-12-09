<?php

namespace App\Http\Middleware;

use App\Models\Portal\PortalContact;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Toegang tot het klantportaal. Los van de gewone login (SaaS-tools): het portaal kent alleen
 * contactpersonen van ICT-klanten, ingelogd met een eenmalige code per e-mail. De sessie
 * bewaart alleen het id; elke request controleert of contact en klant nog actief zijn.
 */
class PortalAuth
{
	public const SESSION_KEY = 'portal_contact_id';

	public function handle(Request $request, Closure $next): Response
	{
		$id = $request->session()->get(self::SESSION_KEY);
		$contact = $id ? PortalContact::with('client')->find($id) : null;

		if (! $contact || ! $contact->active || ! $contact->client?->active) {
			$request->session()->forget(self::SESSION_KEY);
			return redirect('/nl/portaal');
		}

		$request->attributes->set('portalContact', $contact);
		view()->share('portalContact', $contact);

		return $next($request);
	}
}
