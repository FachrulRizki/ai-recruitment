<?php

namespace App\Filament\Resources\TestSessions\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;

class TestSessionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('candidate_name')->searchable(),

                TextColumn::make('client.name')
                    ->label('Client'),

                TextColumn::make('test.name')
                    ->label('Test'),

                TextColumn::make('public_url')
                    ->label('Exam Link')
                    ->copyable()
                    ->icon('heroicon-o-link'),

                TextColumn::make('score')
                    ->label('Skor')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->icons([
                        'pending' => 'heroicon-o-clock',
                        'running' => 'heroicon-o-play',
                        'finished' => 'heroicon-o-check-circle',
                    ]),

                TextColumn::make('created_at')
                    ->dateTime('d M Y'),
            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])

            ->defaultSort('created_at', 'desc');
    }
}
