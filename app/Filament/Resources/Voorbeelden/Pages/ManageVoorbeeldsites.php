<?php

namespace App\Filament\Resources\Voorbeelden\Pages;

use App\Filament\Resources\Voorbeelden\VoorbeeldsiteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageVoorbeeldsites extends ManageRecords
{
	protected static string $resource = VoorbeeldsiteResource::class;

	protected function getHeaderActions(): array
	{
		return [CreateAction::make()->label('Nieuwe voorbeeldsite')];
	}
}
