<?php

namespace App\Filament\Resources\AcademicYearRegistrationResource\Pages;

use App\Filament\Resources\AcademicYearRegistrationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAcademicYearRegistration extends EditRecord
{
    protected static string $resource = AcademicYearRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
