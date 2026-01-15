<?php

namespace App\Filament\Resources\Questions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class QuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            Select::make('test_id')
                ->relationship('test', 'name')
                ->required()
                ->label('Test'),

            Textarea::make('question_text')
                ->required()
                ->label('Pertanyaan'),

            Repeater::make('options')
                ->schema([
                    TextInput::make('value')
                        ->required()
                        ->label('Opsi Jawaban'),
                ])
                ->minItems(2)
                ->required()
                ->label('Daftar Opsi')
                ->columnSpanFull(),

            TextInput::make('correct_answer')
                ->required()
                ->label('Jawaban Benar')
                ->helperText('Isi harus sama dengan salah satu opsi'),

            TextInput::make('order')
                ->numeric()
                ->default(1)
                ->label('Urutan Soal'),

        ]);
    }
}
