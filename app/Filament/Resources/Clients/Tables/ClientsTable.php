<?php

namespace App\Filament\Resources\Clients\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class ClientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('contact_email'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y'),
            ]);
    }
}
