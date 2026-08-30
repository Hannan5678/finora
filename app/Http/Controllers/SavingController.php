<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use Illuminate\Http\Request;

class SavingController extends Controller
{
    public function index()
    {
        $savings = auth()->user()->savings()->latest()->get();
        return view('savings.index', compact('savings'));
    }

    public function create()
    {
        return view('savings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'target_amount'  => ['required', 'numeric', 'min:1'],
            'current_amount' => ['nullable', 'numeric', 'min:0'],
            'target_date'    => ['nullable', 'date'],
            'description'    => ['nullable', 'string'],
        ]);

        $validated['current_amount'] = $validated['current_amount'] ?? 0;

        auth()->user()->savings()->create($validated);

        return redirect()->route('savings.index')
            ->with('success', 'Tabungan berhasil dibuat.');
    }

    public function edit(Saving $saving)
    {
        $this->authorizeOwner($saving);
        return view('savings.edit', compact('saving'));
    }

    public function update(Request $request, Saving $saving)
    {
        $this->authorizeOwner($saving);

        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'target_amount'  => ['required', 'numeric', 'min:1'],
            'current_amount' => ['nullable', 'numeric', 'min:0'],
            'target_date'    => ['nullable', 'date'],
            'description'    => ['nullable', 'string'],
        ]);

        $validated['current_amount'] = $validated['current_amount'] ?? 0;

        // Update status otomatis: completed kalau target tercapai
        $validated['status'] = $validated['current_amount'] >= $validated['target_amount']
            ? 'completed' : 'active';

        $saving->update($validated);

        return redirect()->route('savings.index')
            ->with('success', 'Tabungan berhasil diperbarui.');
    }

    public function destroy(Saving $saving)
    {
        $this->authorizeOwner($saving);
        $saving->delete();

        return redirect()->route('savings.index')
            ->with('success', 'Tabungan berhasil dihapus.');
    }

    // Custom: tambah dana ke tabungan
    public function addMoney(Request $request, Saving $saving)
    {
        $this->authorizeOwner($saving);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $saving->current_amount += $validated['amount'];

        if ($saving->current_amount >= $saving->target_amount) {
            $saving->status = 'completed';
        }

        $saving->save();

        return redirect()->route('savings.index')
            ->with('success', 'Dana berhasil ditambahkan.');
    }

    private function authorizeOwner(Saving $saving): void
    {
        abort_if($saving->user_id !== auth()->id(), 403);
    }
}