<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawMaterial extends Model
{
    protected $fillable = ['name', 'unit', 'stock', 'min_stock'];

    // Riwayat mutasi stok masuk/keluar untuk bahan baku ini
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
