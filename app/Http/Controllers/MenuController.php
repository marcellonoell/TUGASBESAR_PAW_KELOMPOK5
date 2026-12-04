<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Menampilkan daftar seluruh menu minuman dan makanan beserta filter kategori
    public function index(Request $request)
    {
        $query = Menu::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $sort = $request->get('sort', 'name_asc');
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_desc' => $query->orderByDesc('name'),
            default => $query->orderBy('name'),
        };

        $menus = $query->get();
        $categories = Category::orderBy('name')->get();

        return view('menus.index', compact('menus', 'categories', 'sort'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:500'],
            'recipe_note' => ['nullable', 'string'],
            'is_available' => ['nullable', 'boolean'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'name.required' => 'Nama menu wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.min' => 'Harga minimal Rp 500.',
        ]);

        $validated['is_available'] = $request->boolean('is_available');

        Menu::create($validated);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:500'],
            'recipe_note' => ['nullable', 'string'],
            'is_available' => ['nullable', 'boolean'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'name.required' => 'Nama menu wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.min' => 'Harga minimal Rp 500.',
        ]);

        $validated['is_available'] = $request->boolean('is_available');

        $menu->update($validated);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->orderItems()->exists()) {
            return redirect()->route('menus.index')
                ->with('error', "Menu '{$menu->name}' sudah pernah dipesan dalam transaksi, tidak bisa dihapus.");
        }

        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus.');
    }
}
