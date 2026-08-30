<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $transactions;

    public function __construct($transactions)
    {
        $this->transactions = $transactions;
    }

    public function collection(): Collection
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return ['Tanggal', 'Deskripsi', 'Kategori', 'Tipe', 'Jumlah'];
    }

    public function map($trx): array
    {
        return [
            $trx->date->format('Y-m-d'),
            $trx->description,
            $trx->category->name ?? '-',
            $trx->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
            $trx->amount,
        ];
    }
}