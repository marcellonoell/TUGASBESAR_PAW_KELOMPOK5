<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //Menampilkan daftar seluruh kategori menu beserta jumlah menu di dalamnya
    public function index(Request $request)
    {
        $query = Category::whereIn('name', Category::ALLOWED_NAMES)->withCount('menus');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $sort = $request->get('sort', 'name_asc');
        match ($sort) {
            'name_desc' => $query->orderByDesc('name'),
            'menus_desc' => $query->orderByDesc('menus_count'),
            default => $query->orderBy('name'),
        };

        $categories = $query->get();

        return view('categories.index', compact('categories', 'sort'));
    }

    public function store(Request $request)
    {
        return redirect()->route('categories.index')
            ->with('error', 'Kategori sudah dikunci hanya untuk Makanan dan Minuman.');
    }

    public function update(Request $request, Category $category)
    {
        return redirect()->route('categories.index')
            ->with('error', 'Kategori sudah dikunci hanya untuk Makanan dan Minuman.');
    }

    public function destroy(Category $category)
    {
        return redirect()->route('categories.index')
            ->with('error', 'Kategori Makanan dan Minuman tidak dapat dihapus.');
    }
}
