<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class FinanceChart extends ChartWidget
{
    protected static ?string $heading = 'Statistik Keuangan';

    // atur lebar card statistik
    // protected int | string | array $columnSpan = 2;

    public $startDate;
    public $endDate;

    public $incomeTotal;
    public $expenseTotal;
    public $balance;

    protected function getData(): array
    {
        // Buat label bulan (1–12)
        $labels = [
            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'May',
            'Jun',
            'Jul',
            'Aug',
            'Sep',
            'Oct',
            'Nov',
            'Dec'
        ];

        // Ambil pemasukan dari student_payments
        $studentIncomes = DB::table('student_payments')
            ->selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
            ->whereNotNull('created_at')
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        // Ambil pemasukan dari general_incomes
        $generalIncomes = DB::table('general_incomes')
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->whereNotNull('created_at')
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        // Ambil pengeluaran dari expenses
        $expenses = DB::table('expenses')
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->whereNotNull('created_at')
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        // Inisialisasi array data
        $incomeData = [];
        $expenseData = [];

        for ($i = 1; $i <= 12; $i++) {
            $income = ($studentIncomes[$i] ?? 0) + ($generalIncomes[$i] ?? 0);
            $expense = $expenses[$i] ?? 0;

            $incomeData[] = $income;
            $expenseData[] = $expense;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pemasukan',
                    'fill' => true,
                    'tension' => 0.4,
                    'data' => $incomeData,
                    'pointRadius' => 0,
                    'pointHoverRadius' => 0,
                    'backgroundColor' => 'rgba(22, 163, 74, 0.3)',
                ],
                [
                    'label' => 'Pengeluaran',
                    'fill' => true,
                    'tension' => 0.4,
                    'data' => $expenseData,
                    'pointRadius' => 0,
                    'pointHoverRadius' => 0,
                    'backgroundColor' => 'rgba(220, 38, 38, 0.3)',
                ],
            ],
            'labels' => $labels,
        ];
    }


    protected function getType(): string
    {
        return 'line';
    }

}
