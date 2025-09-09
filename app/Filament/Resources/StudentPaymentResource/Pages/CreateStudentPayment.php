<?php

namespace App\Filament\Resources\StudentPaymentResource\Pages;

use App\Filament\Resources\StudentPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentPayment extends CreateRecord
{
    protected static string $resource = StudentPaymentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
{
    $bill = \App\Models\Bill::find($data['bill_id']);
    $discount = \App\Models\StudentDiscount::find($data['discount_id']);
    $paidSoFar = \App\Models\StudentPayment::where('bill_id', $data['bill_id'])->sum('paid_amount');

    $baseAmount = max($bill->amount - $paidSoFar, 0);
    $discountAmount = ($discount?->percentage ?? 0) / 100 * $baseAmount;
    $data['total_amount'] = max($baseAmount - $discountAmount, 0);

    // Set sum status juga sekalian
    $data['sum'] = match (true) {
        $data['paid_amount'] > $data['total_amount'] => 'lebih',
        $data['paid_amount'] < $data['total_amount'] => 'kurang',
        default => 'lunas',
    };

    return $data;
}
}
