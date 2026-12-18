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

    // Daftar menu yang menggunakan bahan baku ini
    public function menus()
    {
        return $this->belongsToMany(Menu::class)
            ->withPivot('quantity')
            ->withTimestamps();
    }
}
