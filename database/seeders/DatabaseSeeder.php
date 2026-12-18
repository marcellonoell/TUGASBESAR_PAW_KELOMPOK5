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
        User::updateOrCreate(
            ['email' => 'owner@celoteh.test'],
            [
                'name' => 'Owner Celoteh',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@celoteh.test'],
            [
                'name' => 'Rayen',
                'password' => Hash::make('password123'),
                'role' => 'kasir',
            ]
        );

        $catMinuman = Category::updateOrCreate(
            ['name' => 'Minuman'],
            ['description' => 'Aneka minuman teh segar, milk tea, dan varian minuman lainnya']
        );

        $catMakanan = Category::updateOrCreate(
            ['name' => 'Makanan'],
            ['description' => 'Aneka makanan berat dan cemilan pendamping minuman']
        );

        $menus = [
            [
                'category_id' => $catMinuman->id,
                'name' => 'Teh Original',
                'price' => 3000,
                'description' => 'Minuman teh seduh klasik yang segar dengan perpaduan daun teh pilihan, gula cair, dan es batu.',
                'recipe_note' => 'Teh 150ml + Gula cair 30ml + Es penuh',
                'image' => 'menus/teh-original.jpg',
            ],
            [
                'category_id' => $catMinuman->id,
                'name' => 'Teh Leci',
                'price' => 5000,
                'description' => 'Minuman teh segar berpadu dengan sirup leci manis harum, potongan buah leci, dan es batu.',
                'recipe_note' => 'Teh 150ml + Sirup leci 25ml + Gula 15ml',
                'image' => 'menus/teh-leci.jpg',
            ],
            [
                'category_id' => $catMinuman->id,
                'name' => 'Teh Lemon',
                'price' => 5000,
                'description' => 'Minuman teh segar dengan perasan lemon asli yang asam-manis menyegarkan dan es batu.',
                'recipe_note' => 'Teh 150ml + Perasan lemon 20ml + Gula 20ml',
                'image' => 'menus/teh-lemon.jpg',
            ],
            [
                'category_id' => $catMinuman->id,
                'name' => 'Milk Tea',
                'price' => 7000,
                'description' => 'Minuman teh susu creamy dari perpaduan teh hitam pekat, susu kental manis, dan es batu.',
                'recipe_note' => 'Teh pekat 120ml + Susu kental manis 40ml + Es',
                'image' => 'menus/milk-tea.jpg',
            ],
            [
                'category_id' => $catMinuman->id,
                'name' => 'Thai Tea',
                'price' => 8000,
                'description' => 'Minuman teh khas Thailand dengan racikan teh Thai aromatik, susu evaporasi creamy, gula, dan es batu.',
                'recipe_note' => 'Thai tea 150ml + Susu evaporasi 35ml + Gula 20ml',
                'image' => 'menus/thai-tea.jpg',
            ],
            [
                'category_id' => $catMakanan->id,
                'name' => 'Kentang Goreng',
                'price' => 10000,
                'description' => 'Cemilan kentang goreng renyah dan gurih yang disajikan hangat bersama saus sambal dan saus tomat.',
                'recipe_note' => 'Kentang 150gr + Saus sambal/tomat',
                'image' => 'menus/kentang-goreng.jpg',
            ],
            [
                'category_id' => $catMakanan->id,
                'name' => 'Ketoprak',
                'price' => 15000,
                'description' => 'Hidangan khas Indonesia berisi lontong, bihun, tahu goreng, dan tauge yang disiram bumbu kacang gurih, kecap manis, bawang goreng, serta kerupuk.',
                'recipe_note' => 'Lontong + Bihun + Tahu goreng + Tauge + Bumbu kacang + Kecap manis + Kerupuk',
                'image' => 'menus/ketoprak.jpg',
            ],
            [
                'category_id' => $catMakanan->id,
                'name' => 'Nasi Goreng',
                'price' => 18000,
                'description' => 'Nasi goreng bumbu spesial dengan kecap manis, disajikan lengkap dengan telur mata sapi, bawang goreng, irisan timun, dan kerupuk.',
                'recipe_note' => 'Nasi 220gr + Telur mata sapi + Kecap manis + Bawang goreng + Kerupuk + Acar',
                'image' => 'menus/nasi-goreng.jpg',
            ],
        ];

        foreach ($menus as $menuData) {
            Menu::updateOrCreate(
                ['name' => $menuData['name']],
                array_merge($menuData, ['is_available' => true])
            );
        }

        $rawMaterials = [
            ['name' => 'Daun Teh Celoteh', 'unit' => 'gram', 'stock' => 2000, 'min_stock' => 500],
            ['name' => 'Gula Cair', 'unit' => 'ml', 'stock' => 500, 'min_stock' => 1000],
            ['name' => 'Cup Regular', 'unit' => 'pcs', 'stock' => 15, 'min_stock' => 50],
            ['name' => 'Cup Jumbo', 'unit' => 'pcs', 'stock' => 60, 'min_stock' => 30],
            ['name' => 'Susu Kental Manis', 'unit' => 'ml', 'stock' => 1200, 'min_stock' => 500],
            ['name' => 'Kentang Beku', 'unit' => 'gram', 'stock' => 2400, 'min_stock' => 800],
            ['name' => 'Bumbu Kacang Ketoprak', 'unit' => 'gram', 'stock' => 1800, 'min_stock' => 600],
            ['name' => 'Beras & Bumbu Nasi Goreng', 'unit' => 'gram', 'stock' => 3500, 'min_stock' => 1000],
        ];

        foreach ($rawMaterials as $rm) {
            RawMaterial::updateOrCreate(
                ['name' => $rm['name']],
                $rm
            );
        }

        $menuRecipes = [
            'Teh Original' => ['Daun Teh Celoteh' => 10, 'Gula Cair' => 30],
            'Teh Leci' => ['Daun Teh Celoteh' => 10, 'Gula Cair' => 15],
            'Teh Lemon' => ['Daun Teh Celoteh' => 10, 'Gula Cair' => 20],
            'Milk Tea' => ['Daun Teh Celoteh' => 12, 'Susu Kental Manis' => 40],
            'Thai Tea' => ['Daun Teh Celoteh' => 12, 'Gula Cair' => 20, 'Susu Kental Manis' => 35],
            'Kentang Goreng' => ['Kentang Beku' => 150],
            'Ketoprak' => ['Bumbu Kacang Ketoprak' => 100],
            'Nasi Goreng' => ['Beras & Bumbu Nasi Goreng' => 220],
        ];

        $materialsByName = RawMaterial::all()->keyBy('name');
        $menusByName = Menu::all()->keyBy('name');

        foreach ($menuRecipes as $menuName => $ingredients) {
            $menu = $menusByName->get($menuName);
            if (!$menu) {
                continue;
            }

            $syncData = [];
            foreach ($ingredients as $materialName => $quantity) {
                $material = $materialsByName->get($materialName);
                if ($material) {
                    $syncData[$material->id] = ['quantity' => $quantity];
                }
            }

            $menu->rawMaterials()->sync($syncData);
        }

        $this->call([
            OrderHistorySeeder::class,
            StockMovementHistorySeeder::class,
        ]);
    }
}
