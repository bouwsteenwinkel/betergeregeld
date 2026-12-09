<?php

namespace App\Filament\Resources\Tickets;

use App\Filament\Resources\Tickets\Pages\ListTickets;
use App\Filament\Resources\Tickets\Pages\ViewTicket;
use App\Models\Ticket;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Tickets van de website en het klantportaal (december 2026). Medewerkers lezen hier alle
 * berichten, ook interne notities, en reageren via de knop Beantwoorden op de detailpagina.
 */
class TicketResource extends Resource
{
	protected static ?string $model = Ticket::class;
	protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLifebuoy;
	protected static string|\UnitEnum|null $navigationGroup = 'Communicatie';
	protected static ?int $navigationSort = 5;
	protected static ?string $modelLabel = 'ticket';
	protected static ?string $pluralModelLabel = 'tickets';
	protected static ?string $recordTitleAttribute = 'number';

	public static function getNavigationBadge(): ?string
	{
		$open = Ticket::whereIn('status', ['nieuw'])->count();
		return $open > 0 ? (string) $open : null;
	}

	public static function statusColor(?string $s): string
	{
		return match ($s) {
			'nieuw' => 'danger',
			'in_behandeling', 'gepland' => 'warning',
			'wacht_op_klant' => 'info',
			default => 'gray',
		};
	}

	public static function table(Table $table): Table
	{
		return $table
			->defaultSort('updated_at', 'desc')
			->modifyQueryUsing(fn (Builder $query) => $query->with('client'))
			->columns([
				TextColumn::make('number')->label('Nummer')->weight('bold')->searchable(),
				TextColumn::make('subject')->label('Onderwerp')->searchable()->limit(60)
					->description(fn (Ticket $t) => trim(($t->client?->name ?? $t->company ?? '') . ' · ' . $t->name, ' ·')),
				TextColumn::make('priority')->label('Prioriteit')->badge()
					->formatStateUsing(fn (?string $s) => Ticket::PRIORITIES[$s] ?? $s)
					->color(fn (?string $s) => $s === 'hoog' ? 'danger' : 'gray'),
				TextColumn::make('status')->label('Status')->badge()
					->formatStateUsing(fn (?string $s) => Ticket::STATUSES[$s] ?? $s)
					->color(fn (?string $s) => self::statusColor($s)),
				TextColumn::make('source')->label('Via')->toggleable(isToggledHiddenByDefault: true),
				TextColumn::make('updated_at')->label('Bijgewerkt')->dateTime('d-m-Y H:i')->sortable(),
			])
			->filters([
				SelectFilter::make('status')->options(Ticket::STATUSES)->multiple()
					->default(['nieuw', 'in_behandeling', 'wacht_op_klant', 'gepland']),
				SelectFilter::make('priority')->label('Prioriteit')->options(Ticket::PRIORITIES),
			])
			->recordActions([ViewAction::make()]);
	}

	public static function infolist(Schema $schema): Schema
	{
		return $schema->columns(3)->components([
			Section::make('Berichten')->columnSpan(2)->components([
				RepeatableEntry::make('messages')->hiddenLabel()->contained(false)->schema([
					TextEntry::make('author_name')->hiddenLabel()->weight('bold')
						->formatStateUsing(fn ($state, $record) => $state
							. ($record->author_type === 'medewerker' ? ' (Beter Geregeld)' : '')
							. ($record->internal ? ' · INTERNE NOTITIE' : '')
							. ' · ' . $record->created_at->format('d-m-Y H:i')),
					TextEntry::make('body')->hiddenLabel()->extraAttributes(['style' => 'white-space:pre-line']),
					TextEntry::make('bijlagen')->hiddenLabel()->html()
						->state(fn ($record) => $record->attachments->map(fn ($a) => '<a href="' . e(route('admin.tickets.attachment', $a->id)) . '" style="text-decoration:underline">'
							. e($a->original_name) . '</a> (' . max(1, (int) ceil($a->size / 1024)) . ' kB)')->implode(' · ') ?: null)
						->placeholder(''),
				]),
			]),
			Section::make('Gegevens')->columnSpan(1)->components([
				TextEntry::make('number')->label('Nummer'),
				TextEntry::make('status')->label('Status')->badge()
					->formatStateUsing(fn (?string $s) => Ticket::STATUSES[$s] ?? $s)
					->color(fn (?string $s) => self::statusColor($s)),
				TextEntry::make('kind')->label('Soort')->formatStateUsing(fn (?string $s) => Ticket::KINDS[$s] ?? $s),
				TextEntry::make('priority')->label('Prioriteit')->formatStateUsing(fn (?string $s) => Ticket::PRIORITIES[$s] ?? $s),
				TextEntry::make('subject_system')->label('Dienst of systeem')->placeholder('-'),
				TextEntry::make('client.name')->label('Portaalklant')->placeholder('Niet gekoppeld'),
				TextEntry::make('name')->label('Melder'),
				TextEntry::make('email')->label('E-mail')->copyable(),
				TextEntry::make('phone')->label('Telefoon')->placeholder('-'),
				TextEntry::make('company')->label('Bedrijf')->placeholder('-'),
				TextEntry::make('source')->label('Binnengekomen via'),
				TextEntry::make('created_at')->label('Aangemaakt')->dateTime('d-m-Y H:i'),
			]),
		]);
	}

	public static function getPages(): array
	{
		return [
			'index' => ListTickets::route('/'),
			'view' => ViewTicket::route('/{record}'),
		];
	}

	public static function canCreate(): bool
	{
		return false;
	}
}
