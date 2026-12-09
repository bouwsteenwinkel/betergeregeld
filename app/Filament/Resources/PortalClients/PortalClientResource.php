<?php

namespace App\Filament\Resources\PortalClients;

use App\Filament\Resources\PortalClients\Pages\CreatePortalClient;
use App\Filament\Resources\PortalClients\Pages\EditPortalClient;
use App\Filament\Resources\PortalClients\Pages\ListPortalClients;
use App\Filament\Resources\PortalClients\RelationManagers\ContactsRelationManager;
use App\Filament\Resources\PortalClients\RelationManagers\ServicesRelationManager;
use App\Models\BookkeepingRelation;
use App\Models\Portal\PortalClient;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Klanten met toegang tot het klantportaal (december 2026): contactpersonen, diensten en de
 * koppeling met de relatie in onze boekhouding (voor de facturen in het portaal).
 */
class PortalClientResource extends Resource
{
	protected static ?string $model = PortalClient::class;
	protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;
	protected static string|\UnitEnum|null $navigationGroup = 'Communicatie';
	protected static ?int $navigationSort = 6;
	protected static ?string $modelLabel = 'portaalklant';
	protected static ?string $pluralModelLabel = 'portaalklanten';
	protected static ?string $recordTitleAttribute = 'name';

	private static function relatieLabel(BookkeepingRelation $r): string
	{
		return trim($r->name . ' · ' . ($r->city ?: '') . ($r->kvk_number ? ' · KvK ' . $r->kvk_number : ''), ' ·');
	}

	public static function form(Schema $schema): Schema
	{
		return $schema->columns(2)->components([
			TextInput::make('name')->label('Bedrijfsnaam')->required()->maxLength(190),
			TextInput::make('invoice_email')->label('Factuur-e-mail')->email()->maxLength(190),
			Textarea::make('address')->label('Adres')->rows(3),
			Select::make('bookkeeping_relation_id')->label('Relatie in de boekhouding')
				->helperText('Bepaalt welke facturen de klant in het portaal ziet (alleen verstuurd of betaald).')
				->searchable()
				->getSearchResultsUsing(fn (string $search) => BookkeepingRelation::query()
					->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('kvk_number', 'like', "%{$search}%"))
					->orderBy('name')->limit(30)->get()
					->mapWithKeys(fn ($r) => [$r->id => self::relatieLabel($r)]))
				->getOptionLabelUsing(fn ($value) => ($r = BookkeepingRelation::find($value)) ? self::relatieLabel($r) : null),
			Textarea::make('notes')->label('Interne notities')->rows(3)->columnSpanFull(),
			Toggle::make('active')->label('Actief (uit = niemand van deze klant kan inloggen)')->default(true),
		]);
	}

	public static function table(Table $table): Table
	{
		return $table
			->defaultSort('name')
			->columns([
				TextColumn::make('name')->label('Klant')->weight('bold')->searchable(),
				TextColumn::make('contacts_count')->counts('contacts')->label('Contactpersonen'),
				TextColumn::make('services_count')->counts('services')->label('Diensten'),
				TextColumn::make('tickets_count')->counts('tickets')->label('Tickets'),
				IconColumn::make('facturen')->label('Facturen gekoppeld')->boolean()
					->state(fn (PortalClient $c) => (bool) $c->bookkeeping_relation_id),
				IconColumn::make('active')->label('Actief')->boolean(),
			])
			->recordActions([EditAction::make()]);
	}

	public static function getRelations(): array
	{
		return [ContactsRelationManager::class, ServicesRelationManager::class];
	}

	public static function getPages(): array
	{
		return [
			'index' => ListPortalClients::route('/'),
			'create' => CreatePortalClient::route('/create'),
			'edit' => EditPortalClient::route('/{record}/edit'),
		];
	}
}
