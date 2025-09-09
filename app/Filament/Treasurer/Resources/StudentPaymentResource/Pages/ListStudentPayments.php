<?php

namespace App\Filament\Treasurer\Resources\StudentPaymentResource\Pages;

use App\Filament\Treasurer\Resources\StudentPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStudentPayments extends ListRecords
{
    protected static string $resource = StudentPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Pembayaran')
            ->icon('heroicon-o-plus'),
        ];
    }
}
