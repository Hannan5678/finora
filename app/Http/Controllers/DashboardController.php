<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Hitung total income & expense (agregasi SUM)
        $totalIncome  = $user->transactions()->where('type', 'income')->sum('amount');
        $totalExpense = $user->transactions()->where('type', 'expense')->sum('amount');

        // Balance = income - expense
        $balance = $totalIncome - $totalExpense;

        // Savings rate (%) — berapa persen income yang tidak habis
        $savingsRate = $totalIncome > 0
            ? round((($totalIncome - $totalExpense) / $totalIncome) * 100, 1)
            : 0;

        // 5 transaksi terbaru (dengan kategori)
        $recentTransactions = $user->transactions()
            ->with('category')
            ->latest('date')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'savingsRate',
            'recentTransactions'
        ));
    }
}