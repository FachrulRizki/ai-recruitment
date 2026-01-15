<?php

namespace App\Filament\Resources\TestSessions\Pages;

use App\Filament\Resources\TestSessions\TestSessionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use App\Models\Test;

class ListTestSessions extends ListRecords
{
    protected static string $resource = TestSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->schema([
                    Select::make('test_id')
                        ->label('Pilih Tes')
                        ->options(Test::pluck('name', 'id'))
                        ->searchable(),

                    DatePicker::make('start_date')
                        ->requiredWith('end_date'),

                    DatePicker::make('end_date')
                        ->requiredWith('start_date'),
                ])
                ->action(function (array $data) {
                    return redirect()->to(
                        route('test-sessions.excel') . '?' . http_build_query($data)
                    );
                }),
            CreateAction::make(),
        ];
    }
}
