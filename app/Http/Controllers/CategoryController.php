<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $rows = Category::withCount('items')->orderBy('nama')->paginate(10);

        return view('kategori.index', compact('rows'));
    }

    public function create()
    {
        return view('kategori.form', ['category' => new Category()]);
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('kategori.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diubah.');
    }

    public function destroy(Category $category)
    {
        // tidak boleh dihapus kalau masih dipakai
        if ($category->items()->exists()) {
            return back()->withErrors(['hapus' => 'Kategori masih dipakai, tidak bisa dihapus.']);
        }

        $category->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category)],
        ]);
    }
}
