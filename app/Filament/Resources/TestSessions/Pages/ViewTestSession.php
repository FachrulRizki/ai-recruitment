<?php

namespace App\Filament\Resources\TestSessions\Pages;

use App\Filament\Resources\TestSessions\TestSessionResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewTestSession extends ViewRecord
{
    protected static string $resource = TestSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn() => route('test-session.pdf', $this->record))
                ->openUrlInNewTab()
        ];
    }
}
