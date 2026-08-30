@extends('layouts.dashboard')

@section('content')
<div class="max-w-4xl mx-auto p-6">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tabungan</h1>
            <p class="text-gray-500 text-sm">Kumpulkan dana untuk targetmu.</p>
        </div>
        <a href="{{ route('savings.create') }}"
            class="bg-brand-600 hover:bg-brand-700 text-white font-medium px-4 py-2 rounded-lg transition">
            + Tambah
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-50 text-green-700 text-sm rounded-lg px-4 py-3 mb-4 border border-green-100">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @forelse ($savings as $saving)
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $saving->name }}</h3>
                        @if ($saving->status === 'completed')
                            <span class="text-xs bg-brand-100 text-brand-700 px-2 py-0.5 rounded-full">Tercapai 🎉</span>
                        @else
                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Aktif</span>
                        @endif
                    </div>
                    <div class="flex gap-2 text-sm">
                        <a href="{{ route('savings.edit', $saving) }}" class="text-gray-400 hover:text-brand-600">Edit</a>
                        <form method="POST" action="{{ route('savings.destroy', $saving) }}"
                            onsubmit="return confirm('Hapus tabungan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-500">Hapus</button>
                        </form>
                    </div>
                </div>

                {{-- Progress bar --}}
                <div class="mb-2">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-500">Rp {{ number_format($saving->current_amount, 0, ',', '.') }}</span>
                        <span class="text-gray-400">Rp {{ number_format($saving->target_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-brand-500 h-2.5 rounded-full transition-all" style="width: {{ $saving->progress() }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">{{ $saving->progress() }}% tercapai</p>
                </div>

                {{-- Tambah dana --}}
                <form method="POST" action="{{ route('savings.add-money', $saving) }}" class="flex gap-2 mt-3">
                    @csrf
                    <input type="text" name="amount" inputmode="numeric" placeholder="Nominal"
                        class="rupiah-input flex-1 rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white text-sm px-3 py-1.5 rounded-lg whitespace-nowrap">
                        + Dana
                    </button>
                </form>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-gray-100 px-5 py-10 text-center text-gray-400 text-sm">
                Belum ada tabungan. Klik "+ Tambah" untuk mulai menabung.
            </div>
        @endforelse
    </div>

</div>
@endsection