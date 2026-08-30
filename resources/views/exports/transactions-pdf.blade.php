<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { color: #1f2937; font-size: 12px; }
        h1 { font-size: 20px; margin-bottom: 2px; color: #16a34a; }
        .meta { color: #6b7280; font-size: 11px; margin-bottom: 16px; }
        .summary { width: 100%; margin-bottom: 16px; border-collapse: collapse; }
        .summary td { padding: 8px 12px; border: 1px solid #e5e7eb; }
        .summary .label { color: #6b7280; font-size: 10px; }
        .summary .value { font-size: 14px; font-weight: bold; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #f3f4f6; text-align: left; padding: 8px; font-size: 11px; border-bottom: 2px solid #e5e7eb; }
        table.data td { padding: 8px; border-bottom: 1px solid #f3f4f6; }
        .income { color: #16a34a; }
        .expense { color: #ef4444; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

    <h1>Laporan Transaksi Finora</h1>
    <p class="meta">
        {{ $user->name }} ({{ $user->email }})<br>
        Dicetak: {{ now()->format('d M Y H:i') }}
    </p>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total Income</div>
                <div class="value income">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Total Expense</div>
                <div class="value expense">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Net</div>
                <div class="value">Rp {{ number_format($totalIncome - $totalExpense, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Deskripsi</th>
                <th>Kategori</th>
                <th>Tipe</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $trx)
                <tr>
                    <td>{{ $trx->date->format('d M Y') }}</td>
                    <td>{{ $trx->description }}</td>
                    <td>{{ $trx->category->name ?? '-' }}</td>
                    <td>{{ $trx->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td>
                    <td class="text-right {{ $trx->type === 'income' ? 'income' : 'expense' }}">
                        {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; color:#9ca3af; padding:20px;">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>