<?php

namespace App\Http\Controllers;

use App\Models\FinancialGoal;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    public function index()
    {
        $goals = auth()->user()->financialGoals()->latest()->get();
        return view('goals.index', compact('goals'));
    }

    public function create()
    {
        return view('goals.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'target_amount'  => ['required', 'numeric', 'min:1'],
            'current_amount' => ['nullable', 'numeric', 'min:0'],
            'target_date'    => ['nullable', 'date'],
            'priority'       => ['required', 'in:low,medium,high'],
        ]);

        $validated['current_amount'] = $validated['current_amount'] ?? 0;

        auth()->user()->financialGoals()->create($validated);

        return redirect()->route('goals.index')
            ->with('success', 'Goal berhasil dibuat.');
    }

    public function edit(FinancialGoal $goal)
    {
        $this->authorizeOwner($goal);
        return view('goals.edit', compact('goal'));
    }

    public function update(Request $request, FinancialGoal $goal)
    {
        $this->authorizeOwner($goal);

        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'target_amount'  => ['required', 'numeric', 'min:1'],
            'current_amount' => ['nullable', 'numeric', 'min:0'],
            'target_date'    => ['nullable', 'date'],
            'priority'       => ['required', 'in:low,medium,high'],
        ]);

        $validated['current_amount'] = $validated['current_amount'] ?? 0;
        $validated['status'] = $validated['current_amount'] >= $validated['target_amount']
            ? 'completed' : 'active';

        $goal->update($validated);

        return redirect()->route('goals.index')
            ->with('success', 'Goal berhasil diperbarui.');
    }

    public function destroy(FinancialGoal $goal)
    {
        $this->authorizeOwner($goal);
        $goal->delete();

        return redirect()->route('goals.index')
            ->with('success', 'Goal berhasil dihapus.');
    }

    public function addMoney(Request $request, FinancialGoal $goal)
    {
        $this->authorizeOwner($goal);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $goal->current_amount += $validated['amount'];

        if ($goal->current_amount >= $goal->target_amount) {
            $goal->status = 'completed';
        }

        $goal->save();

        return redirect()->route('goals.index')
            ->with('success', 'Dana berhasil ditambahkan.');
    }

    private function authorizeOwner(FinancialGoal $goal): void
    {
        abort_if($goal->user_id !== auth()->id(), 403);
    }
}