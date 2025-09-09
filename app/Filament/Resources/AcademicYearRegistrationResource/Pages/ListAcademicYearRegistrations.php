<?php

namespace App\Filament\Resources\AcademicYearRegistrationResource\Pages;

use App\Filament\Resources\AcademicYearRegistrationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAcademicYearRegistrations extends ListRecords
{
    protected static string $resource = AcademicYearRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
