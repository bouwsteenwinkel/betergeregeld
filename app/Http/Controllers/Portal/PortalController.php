<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\BookkeepingInvoice;
use App\Models\Portal\PortalContact;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Services\InvoicePdfRenderer;
use App\Services\Tickets\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Schermen van het klantportaal. Alles is afgebakend op de klant van de ingelogde
 * contactpersoon: een ticket, bijlage of factuur van een andere klant geeft een 404.
 */
class PortalController extends Controller
{
	private function contact(Request $request): PortalContact
	{
		return $request->attributes->get('portalContact');
	}

	private function ticketVan(Request $request, string $number): Ticket
	{
		return Ticket::query()
			->where('portal_client_id', $this->contact($request)->portal_client_id)
			->where('number', $number)
			->firstOrFail();
	}

	public function tickets(Request $request): View|RedirectResponse
	{
		$c = $this->contact($request);
		if (! $c->canSeeTickets()) {
			return redirect('/nl/portaal/facturen');
		}
		$tickets = Ticket::query()
			->where('portal_client_id', $c->portal_client_id)
			->where(fn ($q) => $q->where('status', '!=', 'afgerond')->orWhere('closed_at', '>=', now()->subMonths(12)))
			->with('messages')
			->orderByRaw("status = 'afgerond'")
			->orderByDesc('updated_at')
			->get();
		return view('portal.tickets', ['tickets' => $tickets, 'menu' => 'tickets']);
	}

	public function newTicket(Request $request): View
	{
		abort_unless($this->contact($request)->canSeeTickets(), 403);
		$diensten = $this->contact($request)->client->services()->where('status', 'actief')->pluck('name');
		return view('portal.ticket-nieuw', ['diensten' => $diensten, 'menu' => 'tickets']);
	}

	public function storeTicket(Request $request, TicketService $service): RedirectResponse
	{
		$c = $this->contact($request);
		abort_unless($c->canSeeTickets(), 403);
		$data = $request->validate([
			'subject' => ['required', 'string', 'max:190'],
			'subject_system' => ['nullable', 'string', 'max:190'],
			'kind' => ['nullable', 'string', 'max:30'],
			'priority' => ['nullable', 'string', 'max:20'],
			'message' => ['required', 'string', 'max:10000'],
			'bijlage' => ['nullable', 'file', 'max:' . TicketService::MAX_UPLOAD_KB, 'mimes:' . TicketService::UPLOAD_MIMES],
		], ['bijlage.max' => 'De bijlage is groter dan 10 MB.', 'bijlage.mimes' => 'Dit soort bestand kunnen we niet aannemen.']);

		$ticket = $service->create($data + [
			'name' => $c->name,
			'email' => $c->email,
			'company' => $c->client->name,
			'phone' => $c->phone,
		], $request->file('bijlage'), 'portaal', $c, $request->ip(), (string) $request->userAgent());

		return redirect('/nl/portaal/tickets/' . $ticket->number)->with('status', "Ticket {$ticket->number} is aangemaakt.");
	}

	public function showTicket(Request $request, string $locale, string $number): View
	{
		abort_unless($this->contact($request)->canSeeTickets(), 403);
		$ticket = $this->ticketVan($request, $number);
		$ticket->load(['publicMessages.attachments']);
		return view('portal.ticket', ['ticket' => $ticket, 'menu' => 'tickets']);
	}

	public function reply(Request $request, string $locale, string $number, TicketService $service): RedirectResponse
	{
		$c = $this->contact($request);
		abort_unless($c->canSeeTickets(), 403);
		$ticket = $this->ticketVan($request, $number);
		$data = $request->validate([
			'message' => ['required', 'string', 'max:10000'],
			'bijlage' => ['nullable', 'file', 'max:' . TicketService::MAX_UPLOAD_KB, 'mimes:' . TicketService::UPLOAD_MIMES],
		]);
		$service->addCustomerReply($ticket, $c, $data['message'], $request->file('bijlage'));
		return redirect('/nl/portaal/tickets/' . $ticket->number)->with('status', 'Uw reactie is verstuurd.');
	}

	public function attachment(Request $request, string $locale, string $number, int $id): Response
	{
		$ticket = $this->ticketVan($request, $number);
		$a = TicketAttachment::where('ticket_id', $ticket->id)->findOrFail($id);
		abort_unless(Storage::disk('local')->exists($a->path), 404);
		return Storage::disk('local')->download($a->path, $a->original_name);
	}

	public function services(Request $request): View
	{
		$services = $this->contact($request)->client->services()->orderByRaw("status = 'actief' desc")->orderBy('name')->get();
		return view('portal.diensten', ['services' => $services, 'menu' => 'diensten']);
	}

	public function invoices(Request $request): View
	{
		$c = $this->contact($request);
		abort_unless($c->canSeeInvoices(), 403);
		return view('portal.facturen', ['invoices' => $this->invoiceQuery($c)->orderByDesc('issue_date')->limit(100)->get(), 'menu' => 'facturen']);
	}

	public function invoicePdf(Request $request, string $locale, string $id, InvoicePdfRenderer $renderer): Response
	{
		$c = $this->contact($request);
		abort_unless($c->canSeeInvoices(), 403);
		$invoice = $this->invoiceQuery($c)->where('id', $id)->firstOrFail();
		$path = storage_path('app/bookkeeping/invoices/' . $invoice->tenant_id . '/factuur-' . $invoice->invoice_number . '.pdf');
		$renderer->render($invoice, $path);
		return response()->download($path, 'factuur-' . $invoice->invoice_number . '.pdf', ['Content-Type' => 'application/pdf']);
	}

	/** Alleen verstuurde en betaalde facturen van de gekoppelde relatie in onze eigen boekhouding. */
	private function invoiceQuery(PortalContact $c)
	{
		$relationId = $c->client->bookkeeping_relation_id;
		return BookkeepingInvoice::query()
			->when(! $relationId, fn ($q) => $q->whereRaw('1 = 0'))
			->where('relation_id', $relationId)
			->whereIn('status', ['sent', 'paid']);
	}

	public function details(Request $request): View
	{
		$c = $this->contact($request);
		return view('portal.gegevens', ['client' => $c->client, 'contacts' => $c->client->contacts()->orderBy('name')->get(), 'menu' => 'gegevens']);
	}

	public function addColleague(Request $request): RedirectResponse
	{
		$c = $this->contact($request);
		abort_unless($c->role === 'beheerder', 403);
		$data = $request->validate([
			'name' => ['required', 'string', 'max:120'],
			'email' => ['required', 'email', 'max:190', 'unique:portal_contacts,email'],
			'role' => ['required', 'in:' . implode(',', array_keys(PortalContact::ROLES))],
		], ['email.unique' => 'Dit e-mailadres heeft al toegang tot het portaal.']);
		$c->client->contacts()->create($data + ['email' => mb_strtolower($data['email']), 'active' => true]);
		return redirect('/nl/portaal/gegevens')->with('status', "{$data['name']} heeft nu toegang tot het portaal.");
	}
}
