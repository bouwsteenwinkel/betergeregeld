<?php

namespace App\Models\Portal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Dienst of contract van een klant zoals die in het portaal staat (hosting, onderhoud, beheer). */
class PortalService extends Model
{
	public const STATUSES = ['actief' => 'Actief', 'opgezegd' => 'Opgezegd', 'beeindigd' => 'Beëindigd'];

	protected $fillable = ['portal_client_id', 'name', 'note', 'kind', 'since', 'renews_on', 'status'];
	protected $casts = ['since' => 'date', 'renews_on' => 'date'];

	public function client(): BelongsTo { return $this->belongsTo(PortalClient::class, 'portal_client_id'); }
	public function statusLabel(): string { return self::STATUSES[$this->status] ?? $this->status; }
}
