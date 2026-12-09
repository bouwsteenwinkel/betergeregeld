<?php

namespace App\Filament\Resources\PortalClients\RelationManagers;

use App\Models\Portal\PortalContact;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** Contactpersonen met toegang tot het portaal. Uitzetten in plaats van verwijderen (tickets blijven gekoppeld). */
class ContactsRelationManager extends RelationManager
{
	protected static string $relationship = 'contacts';
	protected static ?string $title = 'Contactpersonen';

	public function form(Schema $schema): Schema
	{
		return $schema->columns(2)->components([
			TextInput::make('name')->label('Naam')->required()->maxLength(120),
			TextInput::make('email')->label('E-mailadres (inlognaam)')->email()->required()->maxLength(190)
				->unique('portal_contacts', 'email', ignoreRecord: true)
				->dehydrateStateUsing(fn (?string $state) => $state ? mb_strtolower(trim($state)) : $state),
			TextInput::make('phone')->label('Telefoon')->maxLength(40),
			Select::make('role')->label('Rol')->options(PortalContact::ROLES)->default('meldingen')->required(),
			Toggle::make('active')->label('Mag inloggen')->default(true),
		]);
	}

	public function table(Table $table): Table
	{
		return $table
			->recordTitleAttribute('name')
			->columns([
				TextColumn::make('name')->label('Naam')->weight('bold'),
				TextColumn::make('email')->label('E-mail'),
				TextColumn::make('role')->label('Rol')->formatStateUsing(fn (?string $state) => PortalContact::ROLES[$state] ?? $state),
				TextColumn::make('last_login_at')->label('Laatst ingelogd')->dateTime('d-m-Y H:i')->placeholder('Nog niet'),
				IconColumn::make('active')->label('Actief')->boolean(),
			])
			->headerActions([CreateAction::make()->label('Contactpersoon toevoegen')])
			->recordActions([EditAction::make()]);
	}
}
