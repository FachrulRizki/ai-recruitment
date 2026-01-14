<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('contact_email')
                ->email()
                ->maxLength(255),
        ]);
    }
}
