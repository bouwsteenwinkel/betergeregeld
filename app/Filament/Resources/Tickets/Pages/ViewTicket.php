<?php

namespace App\Filament\Resources\Tickets\Pages;

use App\Filament\Resources\Tickets\TicketResource;
use App\Models\Ticket;
use App\Services\Tickets\TicketService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewTicket extends ViewRecord
{
	protected static string $resource = TicketResource::class;

	protected function getHeaderActions(): array
	{
		return [
			Action::make('beantwoorden')
				->label('Beantwoorden')
				->icon('heroicon-o-chat-bubble-left-right')
				->modalHeading(fn (Ticket $record) => 'Reageren op ' . $record->number)
				->schema([
					Textarea::make('body')->label('Bericht')->rows(8)->required()->maxLength(10000),
					Toggle::make('internal')->label('Interne notitie (klant ziet dit niet en krijgt geen mail)')->default(false),
					Select::make('status')->label('Status daarna')->options(Ticket::STATUSES)
						->default(fn (Ticket $record) => $record->status === 'nieuw' ? 'in_behandeling' : $record->status),
				])
				->action(function (array $data, Ticket $record) {
					app(TicketService::class)->addStaffReply(
						$record,
						auth()->user()?->name ?? 'Beter Geregeld',
						$data['body'],
						(bool) ($data['internal'] ?? false),
						$data['status'] ?? null,
					);
					Notification::make()->title(($data['internal'] ?? false) ? 'Notitie opgeslagen' : 'Reactie verstuurd naar ' . $record->email)->success()->send();
					$this->record->refresh();
				}),
			Action::make('status')
				->label('Status wijzigen')
				->color('gray')
				->schema([
					Select::make('status')->label('Status')->options(Ticket::STATUSES)->required()
						->default(fn (Ticket $record) => $record->status),
				])
				->action(function (array $data, Ticket $record) {
					$record->update(['status' => $data['status'], 'closed_at' => $data['status'] === 'afgerond' ? now() : null]);
					Notification::make()->title('Status bijgewerkt')->success()->send();
				}),
		];
	}
}
