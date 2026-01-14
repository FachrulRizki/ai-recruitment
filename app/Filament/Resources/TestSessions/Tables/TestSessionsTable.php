<?php

namespace App\Filament\Resources\TestSessions\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

class TestSessionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('candidate_name')->searchable(),
                TextColumn::make('client.name')->label('Client'),
                TextColumn::make('test.name')->label('Test'),

                TextColumn::make('public_url')
                    ->label('Exam Link')
                    ->copyable()
                    ->toggleable(),

                TextColumn::make('status')->badge(),

                TextColumn::make('created_at')->dateTime('d M Y'),
            ]);
    }
}
