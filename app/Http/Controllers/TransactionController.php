<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // READ — daftar transaksi + search, filter, sorting, pagination
    public function index(Request $request)
    {
        $query = auth()->user()->transactions()->with('category');

        // Search berdasarkan deskripsi
        $query->when($request->search, function ($q, $search) {
            $q->where('description', 'like', "%{$search}%");
        });

        // Filter berdasarkan tipe
        $query->when($request->type, function ($q, $type) {
            $q->where('type', $type);
        });

        // Filter berdasarkan kategori
        $query->when($request->category, function ($q, $categoryId) {
            $q->where('category_id', $categoryId);
        });

        // Sorting (default: terbaru)
        $sort = $request->sort === 'oldest' ? 'asc' : 'desc';
        $query->orderBy('date', $sort);

        $transactions = $query->paginate(10)->withQueryString();

        // Kategori untuk dropdown filter
        $categories = auth()->user()->categories()->orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    // CREATE — form tambah
    public function create()
    {
        $categories = auth()->user()->categories()->orderBy('name')->get();
        return view('transactions.create', compact('categories'));
    }

    // CREATE — simpan
    public function store(Request $request)
    {
        $validated = $this->validateData($request);
        auth()->user()->transactions()->create($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    // UPDATE — form edit
    public function edit(Transaction $transaction)
    {
        $this->authorizeOwner($transaction);
        $categories = auth()->user()->categories()->orderBy('name')->get();
        return view('transactions.edit', compact('transaction', 'categories'));
    }

    // UPDATE — simpan
    public function update(Request $request, Transaction $transaction)
    {
        $this->authorizeOwner($transaction);
        $validated = $this->validateData($request);
        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    // DELETE
    public function destroy(Transaction $transaction)
    {
        $this->authorizeOwner($transaction);
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    // Validasi (dipakai store & update)
    private function validateData(Request $request): array
    {
        return $request->validate([
            'type'           => ['required', 'in:income,expense'],
            'amount'         => ['required', 'numeric', 'min:0'],
            'description'    => ['required', 'string', 'max:255'],
            'category_id'    => ['nullable', 'exists:categories,id'],
            'date'           => ['required', 'date'],
            'payment_method' => ['nullable', 'string', 'max:255'],
            'notes'          => ['nullable', 'string'],
        ]);
    }

    // Pastikan transaksi milik user login
    private function authorizeOwner(Transaction $transaction): void
    {
        abort_if($transaction->user_id !== auth()->id(), 403);
    }
}