<?php

namespace App\Models\Portal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortalLoginCode extends Model
{
	protected $fillable = ['portal_contact_id', 'code_hash', 'attempts', 'expires_at', 'used_at', 'ip'];
	protected $casts = ['expires_at' => 'datetime', 'used_at' => 'datetime'];

	public function contact(): BelongsTo { return $this->belongsTo(PortalContact::class, 'portal_contact_id'); }
}
