@extends('layouts.app')

@section('content')
    <table>
        <thead>
            <tr>
                <th colspan="3">Laporan Pemasukan</th>
            </tr>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($incomes as $income)
                <tr>
                    <td>{{ $income->income_date }}</td>
                    <td>{{ $income->description ?? '-' }}</td>
                    <td>{{ $income->amount }}</td>
                </tr>
            @endforeach

            @foreach ($payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date }}</td>
                    <td>Pembayaran Siswa</td>
                    <td>{{ $payment->total_amount }}</td>
                </tr>
            @endforeach
        </tbody>
        

        <thead>
            <tr>
                <th colspan="3">Laporan Pengeluaran</th>
            </tr>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($expenses as $expense)
                <tr>
                    <td>{{ $expense->expense_date }}</td>
                    <td>{{ $expense->note }}</td>
                    <td>{{ $expense->amount }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
