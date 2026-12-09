<?php

namespace App\Models\Portal;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Persoon bij een klant die in het portaal mag inloggen. Rol bepaalt wat hij ziet. */
class PortalContact extends Model
{
	public const ROLES = [
		'beheerder' => 'Beheerder',
		'meldingen' => 'Meldingen',
		'facturen' => 'Alleen facturen',
	];

	protected $fillable = ['portal_client_id', 'name', 'email', 'phone', 'role', 'active', 'last_login_at'];
	protected $casts = ['active' => 'boolean', 'last_login_at' => 'datetime'];

	public function client(): BelongsTo { return $this->belongsTo(PortalClient::class, 'portal_client_id'); }
	public function tickets(): HasMany { return $this->hasMany(Ticket::class); }

	public function canSeeTickets(): bool { return $this->role !== 'facturen'; }
	public function canSeeInvoices(): bool { return in_array($this->role, ['beheerder', 'facturen'], true); }
	public function roleLabel(): string { return self::ROLES[$this->role] ?? $this->role; }
}
