<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // READ — tampilkan daftar kategori milik user login
    public function index()
    {
        $categories = auth()->user()->categories()->latest()->get();
        return view('categories.index', compact('categories'));
    }

    // CREATE — tampilkan form tambah
    public function create()
    {
        return view('categories.create');
    }

    // CREATE — simpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:income,expense'],
        ]);

        // Warna otomatis: income = hijau, expense = merah
        $validated['color'] = $validated['type'] === 'income' ? '#22c55e' : '#ef4444';

        auth()->user()->categories()->create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // UPDATE — tampilkan form edit
    public function edit(Category $category)
    {
        $this->authorizeOwner($category);
        return view('categories.edit', compact('category'));
    }

    // UPDATE — simpan perubahan
    public function update(Request $request, Category $category)
    {
        $this->authorizeOwner($category);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:income,expense'],
        ]);

        // Warna otomatis mengikuti tipe
        $validated['color'] = $validated['type'] === 'income' ? '#22c55e' : '#ef4444';

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // DELETE — hapus kategori
    public function destroy(Category $category)
    {
        $this->authorizeOwner($category);
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    // Helper: pastikan kategori ini milik user yang login
    private function authorizeOwner(Category $category): void
    {
        abort_if($category->user_id !== auth()->id(), 403);
    }
}