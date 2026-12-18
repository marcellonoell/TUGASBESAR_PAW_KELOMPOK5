<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    public const CUP_SIZES = ['Regular', 'Jumbo'];
    public const JUMBO_EXTRA_PRICE = 2000;

    protected $fillable = ['category_id', 'name', 'image', 'price', 'description', 'recipe_note', 'is_available'];

    protected function casts(): array
    {
        return ['is_available' => 'boolean'];
    }

    // Kategori induk dari menu ini
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Bahan baku penyusun menu yang otomatis dipotong saat transaksi
    public function rawMaterials()
    {
        return $this->belongsToMany(RawMaterial::class)
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function isDrink(): bool
    {
        return ($this->category?->name ?? '') === 'Minuman';
    }

    public function priceForSize(?string $cupSize): int
    {
        if ($this->isDrink() && $cupSize === 'Jumbo') {
            return $this->price + self::JUMBO_EXTRA_PRICE;
        }

        return $this->price;
    }
}
