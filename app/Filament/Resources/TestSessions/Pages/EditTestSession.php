<?php

namespace App\Filament\Resources\TestSessions\Pages;

use App\Filament\Resources\TestSessions\TestSessionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTestSession extends EditRecord
{
    protected static string $resource = TestSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
