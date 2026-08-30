<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $period = $request->get('period', 'this_month');
        [$start, $end] = $this->resolvePeriod($period, $request);

        $baseQuery = $user->transactions();
        if ($period !== 'all') {
            $baseQuery->whereBetween('date', [$start, $end]);
        }

        $totalIncome  = (clone $baseQuery)->where('type', 'income')->sum('amount');
        $totalExpense = (clone $baseQuery)->where('type', 'expense')->sum('amount');
        $netIncome    = $totalIncome - $totalExpense;

        $breakdown = (clone $baseQuery)
            ->where('type', 'expense')
            ->whereNotNull('category_id')
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->with('category')
            ->get()
            ->map(function ($row) {
                return [
                    'name'  => $row->category->name ?? 'Lainnya',
                    'color' => $row->category->color ?? '#9ca3af',
                    'total' => (float) $row->total,
                ];
            });

        return view('reports.index', compact(
            'totalIncome', 'totalExpense', 'netIncome', 'breakdown', 'period', 'start', 'end'
        ));
    }

    private function resolvePeriod(string $period, Request $request): array
    {
        $now = Carbon::now();

        return match ($period) {
            'this_week'  => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
            'last_month' => [$now->copy()->subMonth()->startOfMonth(), $now->copy()->subMonth()->endOfMonth()],
            'this_year'  => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            'all'        => [Carbon::createFromTimestamp(0), $now->copy()->endOfDay()],
            'custom'     => [
                $request->filled('start')
                    ? Carbon::parse($request->get('start'))->startOfDay()
                    : $now->copy()->startOfMonth(),
                $request->filled('end')
                    ? Carbon::parse($request->get('end'))->endOfDay()
                    : $now->copy()->endOfDay(),
            ],
            default      => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
        };
    }
}