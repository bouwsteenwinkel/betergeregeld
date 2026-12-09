<?php

namespace App\Models;

use App\Models\Portal\PortalClient;
use App\Models\Portal\PortalContact;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Een melding van een klant (storing, vraag of wijzigingsverzoek), via het contactformulier
 * of het klantportaal. Nummer BG-1001 en verder; zie nextNumber().
 */
class Ticket extends Model
{
	public const KINDS = [
		'storing' => 'Storing',
		'vraag' => 'Vraag',
		'wijziging' => 'Wijzigingsverzoek',
	];

	public const PRIORITIES = [
		'normaal' => 'Normaal',
		'laag' => 'Laag',
		'hoog' => 'Hoog, werk ligt stil',
	];

	public const STATUSES = [
		'nieuw' => 'Nieuw',
		'in_behandeling' => 'In behandeling',
		'wacht_op_klant' => 'Wacht op u',
		'gepland' => 'Gepland',
		'afgerond' => 'Afgerond',
	];

	protected $fillable = [
		'number', 'portal_client_id', 'portal_contact_id', 'name', 'email', 'company', 'phone',
		'kind', 'priority', 'subject', 'subject_system', 'status', 'assigned_to', 'source',
		'ip', 'user_agent', 'closed_at',
	];

	protected $casts = ['closed_at' => 'datetime'];

	public function client(): BelongsTo { return $this->belongsTo(PortalClient::class, 'portal_client_id'); }
	public function contact(): BelongsTo { return $this->belongsTo(PortalContact::class, 'portal_contact_id'); }
	public function messages(): HasMany { return $this->hasMany(TicketMessage::class)->orderBy('created_at'); }
	public function publicMessages(): HasMany { return $this->messages()->where('internal', false); }
	public function attachments(): HasMany { return $this->hasMany(TicketAttachment::class); }

	public function statusLabel(): string { return self::STATUSES[$this->status] ?? $this->status; }
	public function kindLabel(): string { return self::KINDS[$this->kind] ?? $this->kind; }
	public function priorityLabel(): string { return self::PRIORITIES[$this->priority] ?? $this->priority; }
	public function isOpen(): bool { return $this->status !== 'afgerond'; }

	/** Volgend ticketnummer. Onder een lock, zodat twee gelijktijdige meldingen geen dubbel nummer krijgen. */
	public static function nextNumber(): string
	{
		return DB::transaction(function () {
			$last = static::query()->lockForUpdate()->orderByDesc('id')->value('number');
			$n = $last ? ((int) substr($last, 3)) + 1 : 1001;
			return 'BG-' . $n;
		});
	}
}
