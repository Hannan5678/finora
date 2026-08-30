@extends('layouts.dashboard')

@section('content')
<div class="max-w-4xl mx-auto p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kategori</h1>
            <p class="text-gray-500 text-sm">Kelola kategori pemasukan & pengeluaran.</p>
        </div>
        <a href="{{ route('categories.create') }}"
            class="bg-brand-600 hover:bg-brand-700 text-white font-medium px-4 py-2 rounded-lg transition">
            + Tambah
        </a>
    </div>

    {{-- Flash message sukses --}}
    @if (session('success'))
        <div class="bg-green-50 text-green-700 text-sm rounded-lg px-4 py-3 mb-4 border border-green-100">
            {{ session('success') }}
        </div>
    @endif

    {{-- Daftar kategori --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        @forelse ($categories as $category)
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 last:border-0">
                <div class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full" style="background-color: {{ $category->color }}"></span>
                    <span class="font-medium text-gray-900">{{ $category->name }}</span>
                    <span class="text-xs px-2 py-0.5 rounded-full
                        {{ $category->type === 'income' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                        {{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('categories.edit', $category) }}"
                        class="text-sm text-gray-500 hover:text-brand-600">Edit</a>

                    <form method="POST" action="{{ route('categories.destroy', $category) }}"
                        onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-gray-500 hover:text-red-500">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="px-5 py-10 text-center text-gray-400 text-sm">
                Belum ada kategori. Klik "+ Tambah" untuk membuat.
            </div>
        @endforelse
    </div>

</div>
@endsection