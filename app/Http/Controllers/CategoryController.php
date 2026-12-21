<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori menu beserta jumlah menu di dalamnya.
     */
    public function index(Request $request): View
    {
        $query = Category::whereIn('name', Category::ALLOWED_NAMES)
            ->withCount('menus');

        $search = $request->string('search')->trim()->value();
        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $sort = (string) $request->get('sort', 'name_asc');
        match ($sort) {
            'name_desc' => $query->orderByDesc('name'),
            'menus_desc' => $query->orderByDesc('menus_count'),
            default => $query->orderBy('name'),
        };

        $categories = $query->get();

        return view('categories.index', compact('categories', 'sort'));
    }

    /**
     * Menolak penambahan kategori baru karena kategori sistem sudah dikunci.
     */
    public function store(Request $request): RedirectResponse
    {
        return $this->lockedResponse('Kategori sudah dikunci hanya untuk Makanan dan Minuman.');
    }

    /**
     * Menolak perubahan kategori karena kategori sistem sudah dikunci.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        return $this->lockedResponse('Kategori sudah dikunci hanya untuk Makanan dan Minuman.');
    }

    /**
     * Menolak penghapusan kategori utama (Makanan dan Minuman).
     */
    public function destroy(Category $category): RedirectResponse
    {
        return $this->lockedResponse('Kategori Makanan dan Minuman tidak dapat dihapus.');
    }

    /**
     * Mengembalikan redirect standar beserta pesan error untuk kategori yang dikunci.
     */
    private function lockedResponse(string $message): RedirectResponse
    {
        return redirect()
            ->route('categories.index')
            ->with('error', $message);
    }
}