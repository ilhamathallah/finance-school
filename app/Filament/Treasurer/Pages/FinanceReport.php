<?php

namespace App\Filament\Treasurer\Pages;

use Carbon\Carbon;
use App\Models\Expense;
use Filament\Pages\Page;
use App\Models\GeneralIncome;
use App\Models\StudentPayment;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Style\Cell;
use PhpOffice\PhpWord\Style\Font;
use PhpOffice\PhpWord\Style\Table;
use App\Exports\FinanceReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Filament\Widgets\FinanceChart;

class FinanceReport extends Page
{
    protected static ?string $navigationIcon = 'heroicon-s-chart-bar';
    protected static ?string $navigationGroup = 'Keuangan Sekolah';
    protected static string $view = 'filament.pages.finance-report';
    protected static ?string $title = 'Laporan Keuangan';
    protected static ?int $navigationSort = 7;

    public $startDate;
    public $endDate;

    public $incomeTotal;
    public $expenseTotal;
    public $balance;

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->toDateString();
        $this->endDate = now()->endOfMonth()->toDateString();
        $this->generateReport();
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['startDate', 'endDate'])) {
            $this->generateReport();
        }
    }

    public function generateReport()
    {
        $studentPaymentQuery = StudentPayment::query();
        $generalIncomeQuery = GeneralIncome::query();
        $expenseQuery = Expense::query();

        if ($this->startDate) {
            $studentPaymentQuery->whereDate('created_at', '>=', $this->startDate);
            $generalIncomeQuery->whereDate('created_at', '>=', $this->startDate);
            $expenseQuery->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $studentPaymentQuery->whereDate('created_at', '<=', $this->endDate);
            $generalIncomeQuery->whereDate('created_at', '<=', $this->endDate);
            $expenseQuery->whereDate('created_at', '<=', $this->endDate);
        }

        // ✅ Ambil total yang SUDAH dibayar, bukan total tagihan
        $incomeFromPayments = $studentPaymentQuery->sum('paid_amount');
        $incomeFromGeneral = $generalIncomeQuery->sum('amount');

        $this->incomeTotal = $incomeFromPayments + $incomeFromGeneral;
        $this->expenseTotal = $expenseQuery->sum('amount');
        $this->balance = $this->incomeTotal - $this->expenseTotal;
    }


    protected function getHeaderWidgets(): array
    {
        return [
            FinanceChart::class,
        ];
    }

    public function export()
    {
        return Excel::download(
            new FinanceReport($this->startDate, $this->endDate),
            'laporan_keuangan_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    public function exportWord()
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText('Laporan Keuangan');
        $section->addText("Periode: {$this->startDate} s.d. {$this->endDate}");
        $section->addTextBreak(1);

        // Total Ringkasan
        $section->addText("Total Pemasukan: Rp " . number_format($this->incomeTotal, 0, ',', '.'));
        $section->addText("Total Pengeluaran: Rp " . number_format($this->expenseTotal, 0, ',', '.'));
        $section->addText("Saldo: Rp " . number_format($this->balance, 0, ',', '.'));
        $section->addTextBreak(1);

        // Tabel Rincian
        $section->addText('Rincian Pemasukan (General Income)');
        $incomeTable = $section->addTable();

        $incomeTable->addRow();
        $incomeTable->addCell()->addText('Nama');
        $incomeTable->addCell()->addText('Tanggal');
        $incomeTable->addCell()->addText('Jumlah');

        $incomes = GeneralIncome::whereBetween('created_at', [$this->startDate, $this->endDate])->get();

        foreach ($incomes as $income) {
            $incomeTable->addRow();
            $incomeTable->addCell()->addText($income->name);
            $incomeTable->addCell()->addText($income->income_date->format('d-m-Y'));
            $incomeTable->addCell()->addText('Rp ' . number_format($income->amount, 0, ',', '.'));
        }

        $section->addTextBreak(1);
        $section->addText('Rincian Pengeluaran');
        $expenseTable = $section->addTable();

        $expenseTable->addRow();
        $expenseTable->addCell()->addText('Kategori');
        $expenseTable->addCell()->addText('Tanggal');
        $expenseTable->addCell()->addText('Jumlah');

        $expenses = Expense::whereBetween('created_at', [$this->startDate, $this->endDate])->get();

        foreach ($expenses as $expense) {
            $kategori = $expense->financeCategory?->name ?? $expense->custom_category_name ?? '-';
            $expenseTable->addRow();
            $expenseTable->addCell()->addText($kategori);
            $expenseTable->addCell()->addText(Carbon::parse($expense->expense_date)->format('d-m-Y'));
            $expenseTable->addCell()->addText('Rp ' . number_format($expense->amount, 0, ',', '.'));
        }

        $section->addTextBreak(1);
        $section->addText('Rincian Pembayaran Siswa');
        $paymentTable = $section->addTable();

        $paymentTable->addRow();
        $paymentTable->addCell()->addText('Siswa');
        $paymentTable->addCell()->addText('Tanggal Bayar');
        $paymentTable->addCell()->addText('Jumlah Dibayar');

        $payments = StudentPayment::with('student')
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->get();

        foreach ($payments as $payment) {
            $paymentTable->addRow();
            $paymentTable->addCell()->addText($payment->student->name ?? '-');
            $paymentTable->addCell()->addText($payment->payment_date->format('d-m-Y'));
            $paymentTable->addCell()->addText('Rp ' . number_format($payment->paid_amount, 0, ',', '.'));
        }

        $fileName = 'laporan_keuangan_' . now()->format('Ymd_His') . '.docx';
        $path = storage_path('app/' . $fileName);

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($path);

        return response()->download($path)->deleteFileAfterSend(true);
    }
}
