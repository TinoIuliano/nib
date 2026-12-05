<?php

namespace App\Filament\Resources\Rides;

use App\Filament\Resources\Rides\Pages\EditRide;
use App\Filament\Resources\Rides\Pages\ListRides;
use App\Filament\Resources\Rides\RelationManagers\CommentsRelationManager;
use App\Filament\Resources\Rides\RelationManagers\ParticipantsRelationManager;
use App\Filament\Resources\Rides\RelationManagers\PhotosRelationManager;
use App\Models\Ride;
use App\Enums\Difficulty;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

// Solo l'admin può modificare o eliminare i giri già conclusi
class RideResource extends Resource
{
    protected static ?string $model = Ride::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static ?string $modelLabel = 'giro';

    protected static ?string $pluralModelLabel = 'giri';

    protected static ?string $navigationLabel = 'Giri';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nome')->required()->maxLength(255),
            Select::make('user_id')->label('Organizzatore')->relationship('organizer', 'name')->searchable()->preload()->required(),
            DateTimePicker::make('starts_at')->label('Inizio')->seconds(false)->required(),
            DateTimePicker::make('ends_at')->label('Fine')->seconds(false)->required()->after('starts_at'),
            Select::make('difficulty')->label('Difficoltà')
                ->options(collect(Difficulty::cases())->mapWithKeys(fn (Difficulty $d) => [$d->value => $d->label()]))
                ->required(),
            Textarea::make('description')->label('Descrizione')->rows(4)->maxLength(2000)->columnSpanFull(),
            TextInput::make('meeting_lat')->label('Latitudine')->numeric()->required()->minValue(-90)->maxValue(90),
            TextInput::make('meeting_lng')->label('Longitudine')->numeric()->required()->minValue(-180)->maxValue(180),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Nome')->searchable(),
                TextColumn::make('organizer.name')->label('Organizzatore'),
                TextColumn::make('starts_at')->label('Inizio')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('difficulty')->label('Difficoltà')->formatStateUsing(fn ($state) => $state->label()),
                TextColumn::make('participants_count')->label('Partecipanti')->counts('participants'),
                TextColumn::make('comments_count')->label('Commenti')->counts('comments'),
                TextColumn::make('photos_count')->label('Foto')->counts('photos'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getRelations(): array
    {
        return [
            ParticipantsRelationManager::class,
            CommentsRelationManager::class,
            PhotosRelationManager::class,
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRides::route('/'),
            'edit' => EditRide::route('/{record}/edit'),
        ];
    }
}
