@extends('layouts.dashboard')
@section('title', 'Dashboard')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    <h1 class="text-2xl font-bold text-gray-900 mb-1">Dashboard</h1>
    <p class="text-gray-500 mb-6">Halo, {{ auth()->user()->name }}! Ringkasan keuanganmu.</p>

    {{-- Kartu ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Balance</p>
            <p class="text-2xl font-bold mt-1 {{ $balance >= 0 ? 'text-gray-900' : 'text-red-500' }}">
                Rp {{ number_format($balance, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Income</p>
            <p class="text-2xl font-bold text-brand-600 mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Expenses</p>
            <p class="text-2xl font-bold text-red-500 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Savings Rate</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $savingsRate }}%</p>
        </div>
    </div>

    {{-- Transaksi terbaru --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50">
            <h2 class="font-semibold text-gray-900">Transaksi Terbaru</h2>
            <a href="{{ route('transactions.index') }}" class="text-sm text-brand-600 hover:underline">Lihat semua</a>
        </div>

        @forelse ($recentTransactions as $trx)
            <div class="flex items-center justify-between px-5 py-3 border-b border-gray-50 last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm"
                        style="background-color: {{ $trx->category->color ?? '#9ca3af' }}">
                        {{ strtoupper(substr($trx->description, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 text-sm">{{ $trx->description }}</p>
                        <p class="text-xs text-gray-400">
                            {{ $trx->date->format('d M Y') }}
                            @if ($trx->category) · {{ $trx->category->name }} @endif
                        </p>
                    </div>
                </div>
                <p class="font-semibold text-sm whitespace-nowrap {{ $trx->type === 'income' ? 'text-brand-600' : 'text-red-500' }}">
                    {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                </p>
            </div>
        @empty
            <div class="px-5 py-10 text-center text-gray-400 text-sm">
                Belum ada transaksi. <a href="{{ route('transactions.create') }}" class="text-brand-600">Tambah sekarang</a>
            </div>
        @endforelse
    </div>

</div>
@endsection