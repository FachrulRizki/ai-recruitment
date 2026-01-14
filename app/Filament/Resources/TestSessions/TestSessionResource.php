<?php

namespace App\Filament\Resources\TestSessions;

use App\Filament\Resources\TestSessions\Pages\CreateTestSession;
use App\Filament\Resources\TestSessions\Pages\EditTestSession;
use App\Filament\Resources\TestSessions\Pages\ListTestSessions;
use App\Filament\Resources\TestSessions\Schemas\TestSessionForm;
use App\Filament\Resources\TestSessions\Tables\TestSessionsTable;
use App\Models\TestSession;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TestSessionResource extends Resource
{
    protected static ?string $model = TestSession::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'TestSession';

    public static function form(Schema $schema): Schema
    {
        return TestSessionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TestSessionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTestSessions::route('/'),
            'create' => CreateTestSession::route('/create'),
            'edit' => EditTestSession::route('/{record}/edit'),
        ];
    }
}
