<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Een voorbeeldsite voor een klant, te bekijken op {naam}-{code}.betergeregeld.com.
 *
 * @property int $id
 * @property string $naam
 * @property string $map
 * @property string $subdomein
 * @property bool $actief
 * @property \Illuminate\Support\Carbon|null $geldig_tot
 */
class Voorbeeldsite extends Model
{
	public const CODE_LENGTE = 12;

	/** Zonder tekens die op elkaar lijken (0/o, 1/i/l), zodat de link ook over te typen is. */
	private const TEKENS = 'abcdefghjkmnpqrstuvwxyz23456789';

	protected $table = 'voorbeeldsites';

	protected $fillable = ['naam', 'map', 'actief', 'geldig_tot'];

	protected $attributes = ['actief' => true];

	protected $casts = [
		'actief' => 'bool',
		'geldig_tot' => 'date',
	];

	protected static function booted(): void
	{
		static::creating(function (self $v): void {
			$v->subdomein = $v->subdomein ?: self::nieuwSubdomein($v->naam);
		});
	}

	public static function nieuwSubdomein(string $naam): string
	{
		$code = '';
		for ($i = 0; $i < self::CODE_LENGTE; $i++) {
			$code .= self::TEKENS[random_int(0, strlen(self::TEKENS) - 1)];
		}
		$slug = trim(substr(Str::slug($naam), 0, 40), '-') ?: 'voorbeeld';

		return $slug . '-' . $code;
	}

	/** Geeft een nieuwe link; de oude werkt daarna direct niet meer. */
	public function vernieuwCode(): void
	{
		$this->subdomein = self::nieuwSubdomein($this->naam);
		$this->save();
	}

	/** Actief en niet verlopen. De einddatum zelf telt nog mee. */
	public function isZichtbaar(): bool
	{
		return $this->actief && ($this->geldig_tot === null || $this->geldig_tot->copy()->endOfDay()->isFuture());
	}

	public function url(): string
	{
		return 'https://' . $this->subdomein . '.' . config('voorbeelden.domein') . '/';
	}

	/** @return array<string, string> De beschikbare mappen in voorbeelden/. */
	public static function mappen(): array
	{
		$namen = array_map('basename', glob(config('voorbeelden.map') . '/*', GLOB_ONLYDIR) ?: []);

		return array_combine($namen, $namen);
	}
}
