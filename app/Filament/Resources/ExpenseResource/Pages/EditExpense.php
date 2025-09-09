<?php

namespace App\Filament\Resources\ExpenseResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\ExpenseResource;
use Illuminate\Validation\ValidationException;

class EditExpense extends EditRecord
{
    protected static string $resource = ExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['finance_category_id']) && empty($data['custom_category_name'])) {
            throw ValidationException::withMessages([
                'custom_category_name' => 'Isi salah satu: kategori yang tersedia atau nama kategori manual.',
            ]);
        }

        return $data;
    }
}
