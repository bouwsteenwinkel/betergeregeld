<?php

namespace App\Http\Controllers;

use App\Services\Security\Turnstile;
use App\Services\Tickets\TicketService;
use App\Support\ContactSpam;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Ticketformulier op /{locale}/contact?soort=ticket. Dezelfde spamdrempels als het
 * contactformulier (lokvakje, Turnstile, inhoudsscore), daarna TicketService.
 */
class TicketController extends Controller
{
	public function store(Request $request, string $locale, TicketService $tickets): RedirectResponse
	{
		$data = $request->validate([
			'name' => ['required', 'string', 'max:120'],
			'email' => ['required', 'email', 'max:190'],
			'company' => ['required', 'string', 'max:190'],
			'phone' => ['nullable', 'string', 'max:60'],
			'kind' => ['nullable', 'string', 'max:30'],
			'priority' => ['nullable', 'string', 'max:20'],
			'subject_system' => ['nullable', 'string', 'max:190'],
			'subject' => ['required', 'string', 'max:190'],
			'message' => ['required', 'string', 'max:10000'],
			'bijlage' => ['nullable', 'file', 'max:' . TicketService::MAX_UPLOAD_KB, 'mimes:' . TicketService::UPLOAD_MIMES],
		], [
			'bijlage.max' => 'De bijlage is groter dan 10 MB.',
			'bijlage.mimes' => 'Dit soort bestand kunnen we niet aannemen. Gebruik een afbeelding, pdf, tekst-, Office- of zip-bestand.',
		]);

		if (trim((string) $request->input('bedrijfsnaam_2')) !== '') {
			Log::info('ticket_honeypot: ' . $request->ip());
			return redirect(route('contact.sent'))->with('submitted', true);
		}

		if (! app(Turnstile::class)->verify($request->input('cf-turnstile-response'), $request->ip())) {
			return back()->withInput()->withErrors(['ticket' => 'Bevestig even dat u geen robot bent en verstuur het opnieuw.']);
		}

		$oordeel = ContactSpam::beoordeel($data + ['eerdere_inzendingen_24u' => 0, 'zelfde_naam_30d' => 0]);
		if ($oordeel['score'] >= ContactSpam::DREMPEL) {
			Log::info('ticket_spam: score ' . $oordeel['score'] . ' ' . implode(', ', $oordeel['redenen']));
			return redirect(route('contact.sent'))->with('submitted', true);
		}

		$ticket = $tickets->create($data, $request->file('bijlage'), 'website', null, $request->ip(), (string) $request->userAgent());

		return redirect(route('contact.sent'))->with('submitted', true)->with('ticket_number', $ticket->number);
	}
}
