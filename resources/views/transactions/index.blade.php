@extends('layouts.dashboard')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Transaksi</h1>
            <p class="text-gray-500 text-sm">Kelola pemasukan & pengeluaran.</p>
        </div>
        <a href="{{ route('transactions.create') }}"
            class="bg-brand-600 hover:bg-brand-700 text-white font-medium px-4 py-2 rounded-lg transition">
            + Tambah
        </a>
    </div>

    {{-- Flash message --}}
    @if (session('success'))
        <div class="bg-green-50 text-green-700 text-sm rounded-lg px-4 py-3 mb-4 border border-green-100">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter & Search --}}
    <form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-4">
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari deskripsi..."
                class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">

            <select name="type" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                <option value="">Semua Tipe</option>
                <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
            </select>

            <select name="category" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-gray-800 hover:bg-gray-900 text-white text-sm rounded-lg px-3 py-2">Filter</button>
                <a href="{{ route('transactions.index') }}" class="flex-1 text-center border border-gray-200 text-gray-600 text-sm rounded-lg px-3 py-2 hover:bg-gray-50">Reset</a>
            </div>
        </div>
    </form>

    {{-- Tabel transaksi --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b border-gray-100">
                        <th class="px-5 py-3 font-medium">Tanggal</th>
                        <th class="px-5 py-3 font-medium">Deskripsi</th>
                        <th class="px-5 py-3 font-medium">Kategori</th>
                        <th class="px-5 py-3 font-medium text-right">Jumlah</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $trx)
                        <tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50">
                            <td class="px-5 py-3 text-gray-600 whitespace-nowrap">{{ $trx->date->format('d M Y') }}</td>
                            <td class="px-5 py-3 font-medium text-gray-900">{{ $trx->description }}</td>
                            <td class="px-5 py-3">
                                @if ($trx->category)
                                    <span class="inline-flex items-center gap-1.5 text-gray-600">
                                        <span class="w-2 h-2 rounded-full" style="background-color: {{ $trx->category->color }}"></span>
                                        {{ $trx->category->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right font-semibold whitespace-nowrap {{ $trx->type === 'income' ? 'text-brand-600' : 'text-red-500' }}">
                                {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('transactions.edit', $trx) }}" class="text-gray-500 hover:text-brand-600">Edit</a>
                                <form method="POST" action="{{ route('transactions.destroy', $trx) }}" class="inline"
                                    onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-gray-500 hover:text-red-500 ml-1">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-400">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $transactions->links() }}
    </div>

</div>
@endsection