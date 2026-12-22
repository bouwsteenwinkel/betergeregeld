<?php

namespace App\Filament\Resources\Voorbeelden;

use App\Models\Voorbeeldsite;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** Voorbeeldsites voor klanten, elk op een eigen link met een code. */
class VoorbeeldsiteResource extends Resource
{
	protected static ?string $model = Voorbeeldsite::class;

	protected static ?string $slug = 'voorbeeldsites';

	protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

	protected static string|\UnitEnum|null $navigationGroup = 'Sales';

	protected static ?string $navigationLabel = 'Voorbeeldsites';

	protected static ?string $modelLabel = 'voorbeeldsite';

	protected static ?string $pluralModelLabel = 'voorbeeldsites';

	public static function canAccess(): bool
	{
		return auth()->user()?->isSuperAdmin() ?? false;
	}

	public static function form(Schema $schema): Schema
	{
		return $schema->components([
			TextInput::make('naam')
				->label('Klant')
				->required()
				->maxLength(120)
				->helperText('Komt vooraan in de link te staan. De code erachter wordt automatisch gemaakt.'),
			Select::make('map')
				->label('Voorbeeld')
				->options(fn () => Voorbeeldsite::mappen())
				->required()
				->helperText('De map in voorbeelden/ met de bestanden van de site.'),
			DatePicker::make('geldig_tot')
				->label('Geldig tot en met')
				->helperText('Leeg = blijft werken tot je de link intrekt.'),
			Toggle::make('actief')
				->label('Link werkt')
				->default(true),
		]);
	}

	public static function table(Table $table): Table
	{
		return $table
			->defaultSort('created_at', 'desc')
			->columns([
				TextColumn::make('naam')
					->label('Klant')
					->searchable()
					->weight('bold'),
				TextColumn::make('link')
					->label('Link')
					->state(fn (Voorbeeldsite $r) => $r->url())
					->copyable()
					->copyMessage('Link gekopieerd'),
				TextColumn::make('status')
					->label('Status')
					->state(fn (Voorbeeldsite $r) => $r->isZichtbaar() ? 'Zichtbaar' : ($r->actief ? 'Verlopen' : 'Ingetrokken'))
					->badge()
					->color(fn (string $state) => $state === 'Zichtbaar' ? 'success' : 'gray'),
				TextColumn::make('geldig_tot')
					->label('Geldig t/m')
					->date('d-m-Y')
					->placeholder('Geen einddatum'),
			])
			->recordActions([
				Action::make('openen')
					->label('Openen')
					->icon('heroicon-m-arrow-top-right-on-square')
					->url(fn (Voorbeeldsite $r) => $r->url(), shouldOpenInNewTab: true)
					->visible(fn (Voorbeeldsite $r) => $r->isZichtbaar()),
				Action::make('intrekken')
					->label(fn (Voorbeeldsite $r) => $r->actief ? 'Intrekken' : 'Weer aanzetten')
					->icon(fn (Voorbeeldsite $r) => $r->actief ? 'heroicon-m-eye-slash' : 'heroicon-m-eye')
					->color('gray')
					->action(fn (Voorbeeldsite $record) => $record->update(['actief' => ! $record->actief])),
				Action::make('nieuwe_code')
					->label('Nieuwe code')
					->icon('heroicon-m-arrow-path')
					->color('warning')
					->requiresConfirmation()
					->modalHeading('Nieuwe code maken?')
					->modalDescription('De huidige link werkt daarna niet meer. Stuur de klant de nieuwe link.')
					->modalSubmitActionLabel('Nieuwe code maken')
					->action(function (Voorbeeldsite $record): void {
						$record->vernieuwCode();
						Notification::make()->title('Nieuwe link gemaakt')->body($record->url())->success()->send();
					}),
				EditAction::make(),
				DeleteAction::make(),
			]);
	}

	public static function getPages(): array
	{
		return ['index' => Pages\ManageVoorbeeldsites::route('/')];
	}
}
