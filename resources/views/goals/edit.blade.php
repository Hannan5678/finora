@extends('layouts.dashboard')

@section('content')
<div class="max-w-lg mx-auto p-6">

    <a href="{{ route('goals.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Kembali</a>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mt-3">
        <h1 class="text-xl font-bold text-gray-900 mb-6">Edit Goal</h1>

        <form method="POST" action="{{ route('goals.update', $goal) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Goal</label>
                <input type="text" name="name" value="{{ old('name', $goal->name) }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Target (Rp)</label>
                <input type="text" name="target_amount" value="{{ old('target_amount', (int) $goal->target_amount) }}" inputmode="numeric"
                    class="rupiah-input w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                @error('target_amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Terkumpul (Rp)</label>
                <input type="text" name="current_amount" value="{{ old('current_amount', (int) $goal->current_amount) }}" inputmode="numeric"
                    class="rupiah-input w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                @error('current_amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
                <select name="priority" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="high" {{ old('priority', $goal->priority) === 'high' ? 'selected' : '' }}>Tinggi</option>
                    <option value="medium" {{ old('priority', $goal->priority) === 'medium' ? 'selected' : '' }}>Sedang</option>
                    <option value="low" {{ old('priority', $goal->priority) === 'low' ? 'selected' : '' }}>Rendah</option>
                </select>
                @error('priority') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Target Tanggal — opsional</label>
                <input type="date" name="target_date" value="{{ old('target_date', optional($goal->target_date)->format('Y-m-d')) }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                @error('target_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white font-medium px-5 py-2.5 rounded-lg transition">
                    Perbarui
                </button>
                <a href="{{ route('goals.index') }}" class="border border-gray-200 text-gray-600 px-5 py-2.5 rounded-lg hover:bg-gray-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection