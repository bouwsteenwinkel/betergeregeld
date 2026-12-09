<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Bijlage bij een ticket. Staat op de private disk (storage/app/private/tickets), nooit publiek. */
class TicketAttachment extends Model
{
	protected $fillable = ['ticket_id', 'ticket_message_id', 'path', 'original_name', 'mime', 'size'];

	public function ticket(): BelongsTo { return $this->belongsTo(Ticket::class); }
}
