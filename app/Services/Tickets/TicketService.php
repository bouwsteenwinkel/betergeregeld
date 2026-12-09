<?php

namespace App\Services\Tickets;

use App\Models\Portal\PortalContact;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Models\TicketMessage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Aanmaken en bijwerken van tickets, plus de mails die daarbij horen. Eén plek voor het
 * contactformulier, het klantportaal en (later) de admin, zodat nummering, bijlagen en
 * meldingen overal hetzelfde gaan.
 *
 * Volgorde zoals bij ContactController: eerst opslaan, dan mailen. Een mislukte mail breekt
 * de melding nooit; die staat dan al in de database.
 */
class TicketService
{
	public const MAX_UPLOAD_KB = 10240;
	public const UPLOAD_MIMES = 'png,jpg,jpeg,gif,webp,pdf,txt,log,docx,xlsx,zip';

	/**
	 * @param array{name:string,email:string,company?:?string,phone?:?string,kind?:?string,priority?:?string,subject:string,subject_system?:?string,message:string} $data
	 */
	public function create(array $data, ?UploadedFile $file, string $source, ?PortalContact $contact = null, ?string $ip = null, ?string $ua = null): Ticket
	{
		// Bekend e-mailadres uit het portaal? Dan hangt het ticket meteen aan die klant.
		$contact ??= PortalContact::query()->where('email', $data['email'])->where('active', true)->first();

		$ticket = DB::transaction(function () use ($data, $file, $source, $contact, $ip, $ua) {
			$ticket = Ticket::create([
				'number' => Ticket::nextNumber(),
				'portal_client_id' => $contact?->portal_client_id,
				'portal_contact_id' => $contact?->id,
				'name' => $data['name'],
				'email' => $data['email'],
				'company' => $data['company'] ?? $contact?->client?->name,
				'phone' => $data['phone'] ?? null,
				'kind' => array_key_exists($data['kind'] ?? '', Ticket::KINDS) ? $data['kind'] : 'vraag',
				'priority' => array_key_exists($data['priority'] ?? '', Ticket::PRIORITIES) ? $data['priority'] : 'normaal',
				'subject' => $data['subject'],
				'subject_system' => $data['subject_system'] ?? null,
				'status' => 'nieuw',
				'source' => $source,
				'ip' => $ip,
				'user_agent' => $ua ? substr($ua, 0, 255) : null,
			]);

			$message = $ticket->messages()->create([
				'author_type' => 'klant',
				'author_name' => $data['name'],
				'body' => $data['message'],
			]);

			if ($file) {
				$this->storeAttachment($ticket, $message, $file);
			}

			return $ticket;
		});

		$this->notifyStaff($ticket, 'Nieuw ticket');
		$this->confirmCustomer($ticket);

		return $ticket;
	}

	/** Reactie van de klant (portaal). Zet een ticket dat op de klant wachtte terug in behandeling. */
	public function addCustomerReply(Ticket $ticket, PortalContact $contact, string $body, ?UploadedFile $file): TicketMessage
	{
		$message = DB::transaction(function () use ($ticket, $contact, $body, $file) {
			$message = $ticket->messages()->create([
				'author_type' => 'klant',
				'author_name' => $contact->name,
				'body' => $body,
			]);
			if ($file) {
				$this->storeAttachment($ticket, $message, $file);
			}
			if (in_array($ticket->status, ['wacht_op_klant', 'afgerond'], true)) {
				$ticket->update(['status' => 'in_behandeling', 'closed_at' => null]);
			} else {
				$ticket->touch();
			}
			return $message;
		});

		$this->notifyStaff($ticket, 'Reactie van klant', $body);

		return $message;
	}

	/** Antwoord van een medewerker. Niet-interne berichten gaan ook per mail naar de klant. */
	public function addStaffReply(Ticket $ticket, string $author, string $body, bool $internal = false, ?string $newStatus = null): TicketMessage
	{
		$message = $ticket->messages()->create([
			'author_type' => 'medewerker',
			'author_name' => $author,
			'body' => $body,
			'internal' => $internal,
		]);

		if ($newStatus && array_key_exists($newStatus, Ticket::STATUSES)) {
			$ticket->update(['status' => $newStatus, 'closed_at' => $newStatus === 'afgerond' ? now() : null]);
		} else {
			$ticket->touch();
		}

		if (! $internal) {
			$this->mailCustomer(
				$ticket,
				"Nieuwe reactie op ticket {$ticket->number}",
				[
					"Beste {$ticket->name},",
					'',
					"{$author} heeft gereageerd op uw ticket {$ticket->number} ({$ticket->subject}):",
					'',
					$body,
					'',
					'U kunt reageren via het klantportaal: ' . url('/nl/portaal'),
					'of door deze mail te beantwoorden.',
					'',
					'Met vriendelijke groet,',
					'Beter Geregeld ICT',
					'088 254 5101',
				]
			);
		}

		return $message;
	}

	private function storeAttachment(Ticket $ticket, TicketMessage $message, UploadedFile $file): void
	{
		$name = Str::limit(preg_replace('/[^\w.\- ]+/u', '_', $file->getClientOriginalName()), 180, '');
		$path = $file->storeAs('tickets/' . $ticket->id, Str::random(8) . '-' . $name, 'local');
		TicketAttachment::create([
			'ticket_id' => $ticket->id,
			'ticket_message_id' => $message->id,
			'path' => $path,
			'original_name' => $name,
			'mime' => $file->getClientMimeType(),
			'size' => (int) $file->getSize(),
		]);
	}

	private function notifyStaff(Ticket $ticket, string $what, ?string $body = null): void
	{
		try {
			$to = (string) config('contact.ticket_email');
			if ($to === '') {
				return;
			}
			$first = $body ?? optional($ticket->messages()->first())->body;
			$lines = [
				"{$what} via " . ($ticket->source === 'portaal' ? 'het klantportaal' : 'de website') . '.',
				'',
				'Ticket: ' . $ticket->number,
				'Van: ' . $ticket->name . ($ticket->company ? " ({$ticket->company})" : ''),
				'E-mail: ' . $ticket->email,
				'Telefoon: ' . ($ticket->phone ?: '-'),
				'Soort: ' . $ticket->kindLabel() . ', prioriteit ' . $ticket->priorityLabel(),
				'Betreft: ' . ($ticket->subject_system ?: '-'),
				'Bekende portaalklant: ' . ($ticket->portal_client_id ? 'ja' : 'nee'),
				'Bijlagen: ' . $ticket->attachments()->count(),
				'',
				(string) $first,
				'',
				'Behandelen in de admin onder Tickets.',
			];
			$prefix = $ticket->priority === 'hoog' ? '[TICKET][SPOED]' : '[TICKET]';
			Mail::raw(implode("\n", $lines), function ($m) use ($to, $ticket, $prefix) {
				$m->to($to)
					->replyTo($ticket->email, $ticket->name)
					->subject("{$prefix} {$ticket->number}: " . Str::limit($ticket->subject, 120));
			});
		} catch (\Throwable $e) {
			Log::error("ticket_notify_mail ({$ticket->number}): " . $e->getMessage());
			report($e);
		}
	}

	private function confirmCustomer(Ticket $ticket): void
	{
		$this->mailCustomer(
			$ticket,
			"Uw ticket {$ticket->number} is ontvangen",
			[
				"Beste {$ticket->name},",
				'',
				"We hebben uw melding ontvangen onder nummer {$ticket->number}: {$ticket->subject}.",
				'Maarten wijst de melding toe aan de juiste collega. U hoort van ons zodra iemand ermee bezig is.',
				'',
				'Ligt uw werk stil? Bel dan direct 088 254 5101 en noem uw ticketnummer.',
				$ticket->portal_client_id ? 'U kunt de voortgang volgen in het klantportaal: ' . url('/nl/portaal') : '',
				'',
				'Met vriendelijke groet,',
				'Beter Geregeld ICT',
			]
		);
	}

	/** @param list<string> $lines */
	private function mailCustomer(Ticket $ticket, string $subject, array $lines): void
	{
		try {
			Mail::raw(implode("\n", $lines), function ($m) use ($ticket, $subject) {
				$m->to($ticket->email, $ticket->name)->subject($subject);
				$reply = (string) config('contact.ticket_email');
				if ($reply !== '') {
					$m->replyTo($reply, 'Beter Geregeld ICT');
				}
			});
		} catch (\Throwable $e) {
			Log::error("ticket_customer_mail ({$ticket->number}): " . $e->getMessage());
			report($e);
		}
	}
}
