@extends('layouts.dashboard')

@section('content')
<div class="max-w-lg mx-auto p-6">

    <a href="{{ route('categories.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Kembali</a>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mt-3">
        <h1 class="text-xl font-bold text-gray-900 mb-6">Edit Kategori</h1>

        <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                <select name="type"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="income" {{ old('type', $category->type) === 'income' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="expense" {{ old('type', $category->type) === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
                @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-medium px-5 py-2.5 rounded-lg transition">
                    Perbarui
                </button>
                <a href="{{ route('categories.index') }}"
                    class="border border-gray-200 text-gray-600 px-5 py-2.5 rounded-lg hover:bg-gray-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection