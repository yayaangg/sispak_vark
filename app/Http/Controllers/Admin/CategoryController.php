<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount(['pilihanJawaban', 'diagnosisResults'])
            ->orderBy('id')
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:10', 'unique:categories,kode'],
            'nama_kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
        ]);

        Category::query()->create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori gaya belajar berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:10', Rule::unique('categories', 'kode')->ignore($category->id)],
            'nama_kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori gaya belajar berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->isUsedInHistory() || $category->pilihanJawaban()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan pada pilihan jawaban atau riwayat diagnosis.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori gaya belajar berhasil dihapus.');
    }
}
