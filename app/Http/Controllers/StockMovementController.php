<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $materials = RawMaterial::orderBy('name')->get();

        $query = StockMovement::with(['rawMaterial', 'user'])->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('raw_material_id')) {
            $query->where('raw_material_id', $request->raw_material_id);
        }

        $movements = $query->limit(150)->get();

        return view('stock_movements.index', compact('materials', 'movements'));
    }

    // Mencatat mutasi masuk/keluar dan memperbarui stok bahan baku otomatis
    public function store(Request $request)
    {
        $validated = $request->validate([
            'raw_material_id' => ['required', 'exists:raw_materials,id'],
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'raw_material_id.required' => 'Bahan baku wajib dipilih.',
            'quantity.min' => 'Jumlah minimal 1.',
        ]);

        $material = RawMaterial::findOrFail($validated['raw_material_id']);

        if ($validated['type'] === 'out' && $material->stock < $validated['quantity']) {
            return back()->with('error', "Stok '{$material->name}' tidak mencukupi (tersedia: {$material->stock} {$material->unit}).");
        }

        DB::transaction(function () use ($validated, $material, $request) {
            StockMovement::create([
                'raw_material_id' => $material->id,
                'user_id' => $request->user()->id,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($validated['type'] === 'in') {
                $material->increment('stock', $validated['quantity']);
            } else {
                $material->decrement('stock', $validated['quantity']);
            }
        });

        return redirect()->route('stock-movements.index')->with('success', 'Mutasi stok berhasil dicatat.');
    }
}
