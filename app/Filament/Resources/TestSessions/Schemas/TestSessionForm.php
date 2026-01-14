<?php

namespace App\Filament\Resources\TestSessions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestSessionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Select::make('client_id')
                ->relationship('client', 'name')
                ->required(),

            Select::make('test_id')
                ->relationship('test', 'name')
                ->required(),

            TextInput::make('candidate_name')
                ->required(),

            DateTimePicker::make('started_at'),
            DateTimePicker::make('finished_at'),

            Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'running' => 'Running',
                    'finished' => 'Finished',
                ])
                ->default('pending'),
        ]);
    }
}
