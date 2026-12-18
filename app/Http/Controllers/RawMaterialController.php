<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use Illuminate\Http\Request;

class RawMaterialController extends Controller
{
    // Menampilkan daftar bahan baku beserta filter status stok menipis
    public function index(Request $request)
    {
        $query = RawMaterial::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->get('status') === 'low') {
            $query->whereColumn('stock', '<=', 'min_stock');
        }

        $sort = $request->get('sort', 'name_asc');
        match ($sort) {
            'stock_asc' => $query->orderBy('stock'),
            'stock_desc' => $query->orderByDesc('stock'),
            default => $query->orderBy('name'),
        };

        $materials = $query->get();

        return view('raw_materials.index', compact('materials', 'sort'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:20'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
        ], [
            'name.required' => 'Nama bahan baku wajib diisi.',
            'unit.required' => 'Satuan wajib diisi (contoh: gram, ml, pcs).',
            'stock.min' => 'Stok tidak boleh negatif.',
        ]);

        RawMaterial::create($validated);

        return redirect()->route('raw-materials.index')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function update(Request $request, RawMaterial $rawMaterial)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:20'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
        ]);

        $rawMaterial->update($validated);

        return redirect()->route('raw-materials.index')->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(RawMaterial $rawMaterial)
    {
        $rawMaterial->delete();

        return redirect()->route('raw-materials.index')->with('success', 'Bahan baku berhasil dihapus.');
    }
}
