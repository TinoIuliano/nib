<?php

namespace App\Filament\Resources\MeetingPoints;

use App\Filament\Resources\MeetingPoints\Pages\CreateMeetingPoint;
use App\Filament\Resources\MeetingPoints\Pages\EditMeetingPoint;
use App\Filament\Resources\MeetingPoints\Pages\ListMeetingPoints;
use App\Filament\Resources\MeetingPoints\Schemas\MeetingPointForm;
use App\Filament\Resources\MeetingPoints\Tables\MeetingPointsTable;
use App\Models\MeetingPoint;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MeetingPointResource extends Resource
{
    protected static ?string $model = MeetingPoint::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?string $modelLabel = 'punto di incontro';

    protected static ?string $pluralModelLabel = 'punti di incontro';

    protected static ?string $navigationLabel = 'Punti di incontro';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MeetingPointForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MeetingPointsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMeetingPoints::route('/'),
            'create' => CreateMeetingPoint::route('/create'),
            'edit' => EditMeetingPoint::route('/{record}/edit'),
        ];
    }
}
