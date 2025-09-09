<?php

namespace App\Filament\Resources\BillResource\Pages;

use App\Models\Bill;
use Filament\Actions;
use App\Models\StudentProfile;
use App\Filament\Resources\BillResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBill extends CreateRecord
{
    protected static string $resource = BillResource::class;

    protected function handleRecordCreation(array $data): Bill
    {
        $studentIds = [];

        if ($data['target'] === 'individual') {
            $studentIds = [$data['student_profile_id']];
        } elseif ($data['target'] === 'class') {
            $studentIds = StudentProfile::where('classroom_id', $data['classroom_id'])->pluck('id')->toArray();
        } elseif ($data['target'] === 'all') {
            $studentIds = StudentProfile::pluck('id')->toArray();
        }

        $bills = [];

        foreach ($studentIds as $studentId) {
            $bills[] = Bill::create([
                'nama_tagihan' => $data['nama_tagihan'],
                'student_profile_id' => $studentId,
                'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
                'category_ids' => $data['category_ids'],
                'amount' => $data['amount'],
                'status' => $data['status'],
            ]);
        }

        // return satu record saja supaya tidak error di Filament
        return $bills[0];
    }
}
