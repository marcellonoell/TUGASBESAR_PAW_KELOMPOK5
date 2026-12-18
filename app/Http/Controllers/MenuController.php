<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\RawMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    // Menampilkan daftar seluruh menu minuman dan makanan beserta filter kategori
    public function index(Request $request)
    {
        $query = Menu::with(['category', 'rawMaterials']);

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
        $categories = Category::whereIn('name', Category::ALLOWED_NAMES)->orderBy('name')->get();
        $rawMaterials = RawMaterial::whereNotIn('name', ['Cup Regular', 'Cup Jumbo'])->orderBy('name')->get();

        return view('menus.index', compact('menus', 'categories', 'rawMaterials', 'sort'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateMenu($request);
        $ingredients = $this->validateIngredients($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        DB::transaction(function () use ($validated, $ingredients) {
            $menu = Menu::create($validated);
            $menu->rawMaterials()->sync($ingredients);
        });

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $this->validateMenu($request);
        $ingredients = $this->validateIngredients($request);

        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->file('image')->store('menus', 'public');
        } elseif ($request->boolean('remove_image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = null;
        }

        DB::transaction(function () use ($menu, $validated, $ingredients) {
            $menu->update($validated);
            $menu->rawMaterials()->sync($ingredients);
        });

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->orderItems()->exists()) {
            return redirect()->route('menus.index')
                ->with('error', "Menu '{$menu->name}' sudah pernah dipesan dalam transaksi, tidak bisa dihapus.");
        }

        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus.');
    }

    private function validateMenu(Request $request): array
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->whereIn('name', Category::ALLOWED_NAMES),
            ],
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:500'],
            'description' => ['nullable', 'string'],
            'recipe_note' => ['nullable', 'string'],
            'is_available' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'name.required' => 'Nama menu wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.min' => 'Harga minimal Rp 500.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        unset($validated['image']);
        $validated['is_available'] = $request->boolean('is_available');

        return $validated;
    }

    private function validateIngredients(Request $request): array
    {
        $rawRows = collect($request->input('ingredients', []))
            ->filter(fn ($row) => is_array($row) && (!empty($row['raw_material_id']) || !empty($row['quantity'])))
            ->values()
            ->all();

        if (empty($rawRows)) {
            return [];
        }

        $validated = validator(['ingredients' => $rawRows], [
            'ingredients' => ['array'],
            'ingredients.*.raw_material_id' => ['required', 'exists:raw_materials,id'],
            'ingredients.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'ingredients.*.raw_material_id.required' => 'Bahan baku pada komposisi wajib dipilih.',
            'ingredients.*.quantity.required' => 'Jumlah pemakaian bahan baku wajib diisi.',
            'ingredients.*.quantity.min' => 'Jumlah pemakaian bahan baku minimal 1.',
        ])->validate();

        $syncData = [];
        foreach ($validated['ingredients'] as $row) {
            $id = (int) $row['raw_material_id'];
            $qty = (int) $row['quantity'];
            $syncData[$id] = ['quantity' => ($syncData[$id]['quantity'] ?? 0) + $qty];
        }

        return $syncData;
    }
}
