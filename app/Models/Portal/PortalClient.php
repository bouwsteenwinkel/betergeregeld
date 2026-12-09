<?php

namespace App\Models\Portal;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Klantbedrijf van de ICT-dienstverlening, met toegang tot het klantportaal. */
class PortalClient extends Model
{
	protected $fillable = ['name', 'address', 'invoice_email', 'bookkeeping_relation_id', 'notes', 'active'];
	protected $casts = ['active' => 'boolean'];

	public function contacts(): HasMany { return $this->hasMany(PortalContact::class); }
	public function tickets(): HasMany { return $this->hasMany(Ticket::class); }
	public function services(): HasMany { return $this->hasMany(PortalService::class); }
}
