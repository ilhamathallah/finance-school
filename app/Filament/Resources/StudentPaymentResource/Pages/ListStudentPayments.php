<?php

namespace App\Filament\Resources\StudentPaymentResource\Pages;

use Filament\Forms;
use Filament\Actions;
use App\Models\Classroom;
use App\Models\FinanceCategory;
use App\Exports\FinanceReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\StudentPaymentResource;

class ListStudentPayments extends ListRecords
{
    protected static string $resource = StudentPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Pembayaran')
                ->icon('heroicon-s-wallet'),

            Actions\Action::make('export_excel')
                ->label('Export ke Excel')
                ->color('success')
                ->icon('heroicon-o-document-arrow-down')
                ->form([
                    Forms\Components\DatePicker::make('startDate')
                        ->label('Tanggal Mulai')
                        ->required(),

                    Forms\Components\DatePicker::make('endDate')
                        ->label('Tanggal Selesai')
                        ->required(),

                    Forms\Components\Select::make('categories')
                        ->label('Kategori Pembayaran')
                        ->multiple()
                        ->searchable()
                        ->options(FinanceCategory::pluck('name', 'id')),

                    Forms\Components\Select::make('classroom_id')
                        ->label('Pilih Kelas')
                        ->searchable()
                        ->options(
                            \App\Models\Classroom::all()->mapWithKeys(function ($classroom) {
                                return [
                                    $classroom->id => "{$classroom->kelas} {$classroom->jenjang} {$classroom->name}",
                                ];
                            })->toArray()
                        )
                        ->required(),
                ])
                ->action(function (array $data) {
                    $startDate   = $data['startDate'];
                    $endDate     = $data['endDate'];
                    $categories  = $data['categories'] ?? [];
                    $classroomId = $data['classroom_id'];

                    // Ambil nama kelas
                    $classroom = \App\Models\Classroom::find($classroomId);
                    $classroomName = $classroom
                        ? "{$classroom->kelas}_{$classroom->jenjang}_{$classroom->name}"
                        : 'semua_kelas';

                    // Format tanggal
                    $start = \Carbon\Carbon::parse($startDate)->format('d-m-Y');
                    $end   = \Carbon\Carbon::parse($endDate)->format('d-m-Y');

                    // Bersihkan spasi dan karakter khusus di nama file
                    $classroomName = str_replace([' ', '/'], '_', strtolower($classroomName));

                    // Nama file akhir
                    $fileName = "rekap_pembayaran_{$classroomName}_{$start}_sd_{$end}.xlsx";

                    return \Maatwebsite\Excel\Facades\Excel::download(
                        new \App\Exports\FinanceReportExport($startDate, $endDate, $categories, $classroomId),
                        $fileName
                    );
                })
        ];
    }
}
