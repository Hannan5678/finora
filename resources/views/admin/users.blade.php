@extends('layouts.dashboard')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    <div class="flex items-center gap-2 mb-1">
        <h1 class="text-2xl font-bold text-gray-900">User Management</h1>
        <span class="text-xs bg-brand-100 text-brand-700 px-2 py-0.5 rounded-full">Admin</span>
    </div>
    <p class="text-gray-500 mb-6">Kelola semua pengguna Finora.</p>

    @if (session('success'))
        <div class="bg-green-50 text-green-700 text-sm rounded-lg px-4 py-3 mb-4 border border-green-100">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search & filter --}}
    <form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
                class="sm:col-span-2 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            <div class="flex gap-2">
                <select name="role" class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                </select>
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white text-sm rounded-lg px-4 py-2">Cari</button>
            </div>
        </div>
    </form>

    {{-- Tabel user --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b border-gray-100">
                        <th class="px-5 py-3 font-medium">Nama</th>
                        <th class="px-5 py-3 font-medium">Email</th>
                        <th class="px-5 py-3 font-medium">Role</th>
                        <th class="px-5 py-3 font-medium">Bergabung</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center font-semibold text-xs">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-gray-900">{{ $user->name }}</span>
                                    @if ($user->id === auth()->id())
                                        <span class="text-xs text-gray-400">(kamu)</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3 text-gray-600">{{ $user->email }}</td>
                            <td class="px-5 py-3">
                                <span class="text-xs px-2 py-0.5 rounded-full {{ $user->isAdmin() ? 'bg-brand-100 text-brand-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $user->isAdmin() ? 'Admin' : 'User' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-gray-500 whitespace-nowrap">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                @if ($user->id !== auth()->id())
                                    {{-- Ubah role --}}
                                    <form method="POST" action="{{ route('admin.users.role', $user) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="role" value="{{ $user->isAdmin() ? 'user' : 'admin' }}">
                                        <button type="submit" class="text-gray-500 hover:text-brand-600 text-xs">
                                            Jadikan {{ $user->isAdmin() ? 'User' : 'Admin' }}
                                        </button>
                                    </form>
                                    {{-- Hapus --}}
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline ml-2"
                                        onsubmit="return confirm('Hapus user {{ $user->name }}? Semua datanya ikut terhapus.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-gray-500 hover:text-red-500 text-xs">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-300">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-400">Tidak ada user ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>

</div>
@endsection