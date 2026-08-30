@extends('layouts.dashboard')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan</h1>
            <p class="text-gray-500">Analisis keuanganmu.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('export.excel') }}"
                class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                Export Excel
            </a>
            <a href="{{ route('export.pdf') }}"
                class="bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                Export PDF
            </a>
        </div>
    </div>

    {{-- Filter periode --}}
    <form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6">
        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Periode</label>
                <select name="period" onchange="this.form.submit()"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="all"        {{ $period === 'all' ? 'selected' : '' }}>Semua</option>
                    <option value="this_week"  {{ $period === 'this_week' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="this_month" {{ $period === 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="last_month" {{ $period === 'last_month' ? 'selected' : '' }}>Bulan Lalu</option>
                    <option value="this_year"  {{ $period === 'this_year' ? 'selected' : '' }}>Tahun Ini</option>
                    <option value="custom"     {{ $period === 'custom' ? 'selected' : '' }}>Custom (Dari - Sampai)</option>
                </select>
            </div>

            {{-- Input tanggal custom, muncul hanya kalau period = custom --}}
            <div id="customRange" class="flex flex-wrap items-end gap-3 {{ $period === 'custom' ? '' : 'hidden' }}">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Dari</label>
                    <input type="date" name="start" value="{{ request('start', $start->format('Y-m-d')) }}"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Sampai</label>
                    <input type="date" name="end" value="{{ request('end', $end->format('Y-m-d')) }}"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white text-sm rounded-lg px-4 py-2">Terapkan</button>
            </div>

            @if ($period !== 'all' && $period !== 'custom')
                <p class="text-sm text-gray-400">{{ $start->format('d M Y') }} — {{ $end->format('d M Y') }}</p>
            @elseif ($period === 'all')
                <p class="text-sm text-gray-400">Semua transaksi</p>
            @endif
        </div>
    </form>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Income</p>
            <p class="text-xl font-bold text-brand-600 mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Expenses</p>
            <p class="text-xl font-bold text-red-500 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Net Income</p>
            <p class="text-xl font-bold mt-1 {{ $netIncome >= 0 ? 'text-gray-900' : 'text-red-500' }}">
                Rp {{ number_format($netIncome, 0, ',', '.') }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-semibold text-gray-900 mb-4">Expense Breakdown</h2>
            @if ($breakdown->count() > 0)
                <div class="relative mx-auto" style="height: 260px;">
                    <canvas id="breakdownChart"></canvas>
                </div>
            @else
                <p class="text-center text-gray-400 text-sm py-10">Belum ada pengeluaran berkategori di periode ini.</p>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-semibold text-gray-900 mb-4">Rincian per Kategori</h2>
            @forelse ($breakdown as $item)
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <span class="flex items-center gap-2 text-sm text-gray-700">
                        <span class="w-3 h-3 rounded-full" style="background-color: {{ $item['color'] }}"></span>
                        {{ $item['name'] }}
                    </span>
                    <span class="text-sm font-medium text-gray-900">Rp {{ number_format($item['total'], 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="text-gray-400 text-sm">Tidak ada data.</p>
            @endforelse
        </div>
    </div>

</div>

<script>
    // Tampilkan/sembunyikan input tanggal custom saat dropdown berubah
    document.addEventListener('DOMContentLoaded', function () {
        const periodSelect = document.querySelector('select[name="period"]');
        const customRange = document.getElementById('customRange');
        if (periodSelect && customRange) {
            periodSelect.addEventListener('change', function () {
                if (this.value === 'custom') {
                    customRange.classList.remove('hidden');
                }
            });
        }
    });
</script>

@if ($breakdown->count() > 0)
<script>
    const breakdownData = {
        labels: @json($breakdown->pluck('name')),
        colors: @json($breakdown->pluck('color')),
        totals: @json($breakdown->pluck('total')),
    };

    window.addEventListener('load', function () {
        const ctx = document.getElementById('breakdownChart');
        if (ctx && window.Chart) {
            new window.Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: breakdownData.labels,
                    datasets: [{ data: breakdownData.totals, backgroundColor: breakdownData.colors, borderWidth: 0 }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
            });
        }
    });
</script>
@endif
@endsection