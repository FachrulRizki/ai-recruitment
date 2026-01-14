<?php

namespace App\Filament\Resources\Tests\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class TestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->helperText('Contoh: kraepelin, disc, papi, color-blind'),

                Forms\Components\TextInput::make('duration')
                    ->numeric()
                    ->required()
                    ->label('Duration (minutes)'),

                Forms\Components\Textarea::make('description'),

                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
