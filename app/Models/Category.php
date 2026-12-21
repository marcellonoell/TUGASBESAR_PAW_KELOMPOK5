<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /**
     * Daftar nama kategori standar yang diperbolehkan dalam sistem.
     *
     * @var array<int, string>
     */
    public const ALLOWED_NAMES = ['Makanan', 'Minuman'];

    /**
     * Atribut yang dapat diisi secara massal (mass assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Relasi one-to-many ke model Menu.
     */
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    /**
     * Scope query untuk memfilter hanya kategori standar yang diizinkan.
     */
    public function scopeAllowed(Builder $query): Builder
    {
        return $query->whereIn('name', self::ALLOWED_NAMES);
    }
}