<?php

namespace App\Http\Controllers;

use App\Exports\TransactionsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function excel()
    {
        $transactions = auth()->user()->transactions()
            ->with('category')
            ->latest('date')
            ->get();

        $filename = 'transaksi-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new TransactionsExport($transactions), $filename);
    }

    public function pdf()
    {
        $user = auth()->user();

        $transactions = $user->transactions()
            ->with('category')
            ->latest('date')
            ->get();

        $totalIncome  = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');

        $pdf = Pdf::loadView('exports.transactions-pdf', compact(
            'transactions', 'totalIncome', 'totalExpense', 'user'
        ));

        return $pdf->download('transaksi-' . now()->format('Y-m-d') . '.pdf');
    }
}