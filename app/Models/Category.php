<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public const ALLOWED_NAMES = ['Makanan', 'Minuman'];

    // Mengatur data kategori yang dapat disimpan dan relasi dengan menu
    protected $fillable = ['name', 'description'];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}
