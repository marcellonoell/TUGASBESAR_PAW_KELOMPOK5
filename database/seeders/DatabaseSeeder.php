<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RawMaterial;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::create([
            'name' => 'Owner Celoteh',
            'email' => 'owner@celoteh.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        $kasir = User::create([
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

        $m1 = Menu::create([
            'category_id' => $tehCup->id,
            'name' => 'Teh Original Regular',
            'price' => 3000,
            'recipe_note' => 'Teh 150ml + Gula cair 30ml + Es penuh',
        ]);

        $m2 = Menu::create([
            'category_id' => $tehCup->id,
            'name' => 'Teh Original Jumbo',
            'price' => 4000,
            'recipe_note' => 'Teh 250ml + Gula cair 45ml + Es penuh',
        ]);

        $m3 = Menu::create([
            'category_id' => $tehCup->id,
            'name' => 'Teh Leci Cup',
            'price' => 5000,
            'recipe_note' => 'Teh 150ml + Sirup leci 25ml + Gula 15ml',
        ]);

        $m4 = Menu::create([
            'category_id' => $tehPlastik->id,
            'name' => 'Teh Original Plastik',
            'price' => 2000,
            'recipe_note' => 'Teh 150ml + Gula cair 30ml + Es batu',
        ]);

        $rm1 = RawMaterial::create([
            'name' => 'Daun Teh Celoteh',
            'unit' => 'gram',
            'stock' => 2000,
            'min_stock' => 500,
        ]);

        $rm2 = RawMaterial::create([
            'name' => 'Gula Cair',
            'unit' => 'ml',
            'stock' => 500,
            'min_stock' => 1000,
        ]);

        $rm3 = RawMaterial::create([
            'name' => 'Cup Regular',
            'unit' => 'pcs',
            'stock' => 15,
            'min_stock' => 50,
        ]);

        StockMovement::create([
            'raw_material_id' => $rm1->id,
            'user_id' => $owner->id,
            'type' => 'in',
            'quantity' => 2000,
            'notes' => 'Stok awal pembukaan',
        ]);

        $order = Order::create([
            'invoice_code' => 'CLT-' . now()->format('Ymd') . '-001',
            'user_id' => $kasir->id,
            'customer_name' => 'Budi',
            'total_amount' => 11000,
            'cash_received' => 20000,
            'change_amount' => 9000,
            'status' => 'selesai',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $m1->id,
            'quantity' => 2,
            'unit_price' => 3000,
            'subtotal' => 6000,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $m3->id,
            'quantity' => 1,
            'unit_price' => 5000,
            'subtotal' => 5000,
        ]);
    }
}
