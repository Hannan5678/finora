@extends('layouts.dashboard')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    <div class="flex items-center justify-between mb-1">
        <div class="flex items-center gap-2">
            <h1 class="text-2xl font-bold text-gray-900">Admin Panel</h1>
            <span class="text-xs bg-brand-100 text-brand-700 px-2 py-0.5 rounded-full">Admin</span>
        </div>
        <a href="{{ route('admin.users') }}"
            class="bg-brand-600 hover:bg-brand-700 text-white font-medium px-4 py-2 rounded-lg transition text-sm">
            Kelola User
        </a>
    </div>
    <p class="text-gray-500 mb-6">Statistik seluruh sistem Finora.</p>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Users</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalUsers }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $totalAdmins }} admin · {{ $totalRegular }} user</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Transaksi</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalTransactions }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Net (semua user)</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalIncome - $totalExpense, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Income (sistem)</p>
            <p class="text-xl font-bold text-brand-600 mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Expense (sistem)</p>
            <p class="text-xl font-bold text-red-500 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-50">
            <h2 class="font-semibold text-gray-900">User Terbaru</h2>
        </div>
        @forelse ($recentUsers as $user)
            <div class="flex items-center justify-between px-5 py-3 border-b border-gray-50 last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center font-semibold text-sm">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 text-sm">{{ $user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $user->email }}</p>
                    </div>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $user->isAdmin() ? 'bg-brand-100 text-brand-700' : 'bg-gray-100 text-gray-500' }}">
                    {{ $user->isAdmin() ? 'Admin' : 'User' }}
                </span>
            </div>
        @empty
            <div class="px-5 py-8 text-center text-gray-400 text-sm">Belum ada user.</div>
        @endforelse
    </div>

</div>
@endsection