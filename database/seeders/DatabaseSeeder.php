<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\RawMaterial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Owner Celoteh',
            'email' => 'owner@celoteh.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        User::create([
            'name' => 'Rayen',
            'email' => 'kasir@celoteh.test',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);

        Category::create([
            'name' => 'Minuman Lainnya',
            'description' => null,
        ]);

        $tehCup = Category::create([
            'name' => 'Varian Teh (Cup)',
            'description' => 'Teh dalam gelas cup',
        ]);

        $tehPlastik = Category::create([
            'name' => 'Varian Teh (Plastik)',
            'description' => 'Teh dalam kantong plastik',
        ]);

        Menu::create([
            'category_id' => $tehCup->id,
            'name' => 'Teh Original Regular',
            'price' => 3000,
            'recipe_note' => 'Teh 150ml + Gula cair 30ml + Es penuh',
        ]);

        Menu::create([
            'category_id' => $tehCup->id,
            'name' => 'Teh Original Jumbo',
            'price' => 4000,
            'recipe_note' => 'Teh 250ml + Gula cair 45ml + Es penuh',
        ]);

        Menu::create([
            'category_id' => $tehCup->id,
            'name' => 'Teh Leci Cup',
            'price' => 5000,
            'recipe_note' => 'Teh 150ml + Sirup leci 25ml + Gula 15ml',
        ]);

        Menu::create([
            'category_id' => $tehPlastik->id,
            'name' => 'Teh Original Plastik',
            'price' => 2000,
            'recipe_note' => 'Teh 150ml + Gula cair 30ml + Es batu',
        ]);

        RawMaterial::create([
            'name' => 'Daun Teh Celoteh',
            'unit' => 'gram',
            'stock' => 2000,
            'min_stock' => 500,
        ]);

        RawMaterial::create([
            'name' => 'Gula Cair',
            'unit' => 'ml',
            'stock' => 500,
            'min_stock' => 1000,
        ]);

        RawMaterial::create([
            'name' => 'Cup Regular',
            'unit' => 'pcs',
            'stock' => 15,
            'min_stock' => 50,
        ]);
    }
}
