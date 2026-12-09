<?php

namespace App\Filament\Resources\PortalClients\Pages;

use App\Filament\Resources\PortalClients\PortalClientResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPortalClients extends ListRecords
{
	protected static string $resource = PortalClientResource::class;

	protected function getHeaderActions(): array
	{
		return [CreateAction::make()];
	}
}
