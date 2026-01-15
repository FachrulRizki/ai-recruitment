<?php

namespace App\Filament\Resources\Questions\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class QuestionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('order')
                    ->label('No')
                    ->sortable()
                    ->width('60px'),

                TextColumn::make('question_text')
                    ->label('Pertanyaan')
                    ->limit(50)
                    ->searchable(),

                TextColumn::make('test.name')
                    ->label('Test')
                    ->sortable(),

                TextColumn::make('correct_answer')
                    ->label('Jawaban Benar')
                    ->badge()
                    ->color('success'),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y'),

            ])
            ->defaultSort('order');
    }
}
