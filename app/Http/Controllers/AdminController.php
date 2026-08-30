<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers    = User::count();
        $totalAdmins   = User::where('role', 'admin')->count();
        $totalRegular  = User::where('role', 'user')->count();

        $totalTransactions = Transaction::count();
        $totalIncome  = Transaction::where('type', 'income')->sum('amount');
        $totalExpense = Transaction::where('type', 'expense')->sum('amount');

        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalAdmins', 'totalRegular',
            'totalTransactions', 'totalIncome', 'totalExpense',
            'recentUsers'
        ));
    }

    // Daftar user + search + filter role
    public function users(Request $request)
    {
        $query = User::query();

        $query->when($request->search, function ($q, $search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });

        $query->when($request->role, function ($q, $role) {
            $q->where('role', $role);
        });

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users', compact('users'));
    }

    // Ubah role user
    public function updateRole(Request $request, User $user)
    {
        // Admin tidak boleh mengubah role dirinya sendiri
        abort_if($user->id === auth()->id(), 403, 'Tidak bisa mengubah role sendiri.');

        $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', "Role {$user->name} berhasil diubah.");
    }

    // Hapus user
    public function destroyUser(User $user)
    {
        // Admin tidak boleh menghapus dirinya sendiri
        abort_if($user->id === auth()->id(), 403, 'Tidak bisa menghapus akun sendiri.');

        $user->delete();

        return back()->with('success', "User {$user->name} berhasil dihapus.");
    }
}