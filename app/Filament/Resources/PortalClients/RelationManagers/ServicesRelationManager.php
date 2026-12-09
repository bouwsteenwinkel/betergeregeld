<?php

namespace App\Filament\Resources\PortalClients\RelationManagers;

use App\Models\Portal\PortalService;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** Diensten die de klant in het portaal ziet (overzicht, geen facturatie). */
class ServicesRelationManager extends RelationManager
{
	protected static string $relationship = 'services';
	protected static ?string $title = 'Diensten';

	public function form(Schema $schema): Schema
	{
		return $schema->columns(2)->components([
			TextInput::make('name')->label('Dienst')->required()->maxLength(190)->placeholder('Website + hosting'),
			Select::make('kind')->label('Soort')->options([
				'maatwerk' => 'Maatwerksoftware', 'website' => 'Website', 'koppeling' => 'Koppeling',
				'ai' => 'AI-toepassing', 'beheer' => 'Beheer en hosting', 'overig' => 'Overig',
			])->default('beheer'),
			TextInput::make('note')->label('Toelichting voor de klant')->maxLength(255)->columnSpanFull(),
			DatePicker::make('since')->label('Sinds'),
			DatePicker::make('renews_on')->label('Verlengt op'),
			Select::make('status')->label('Status')->options(PortalService::STATUSES)->default('actief')->required(),
		]);
	}

	public function table(Table $table): Table
	{
		return $table
			->recordTitleAttribute('name')
			->columns([
				TextColumn::make('name')->label('Dienst')->weight('bold')->description(fn ($record) => $record->note),
				TextColumn::make('since')->label('Sinds')->date('d-m-Y'),
				TextColumn::make('renews_on')->label('Verlengt op')->date('d-m-Y'),
				TextColumn::make('status')->label('Status')->formatStateUsing(fn (?string $state) => PortalService::STATUSES[$state] ?? $state),
			])
			->headerActions([CreateAction::make()->label('Dienst toevoegen')])
			->recordActions([EditAction::make(), DeleteAction::make()]);
	}
}
