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

        $catTeh = Category::create([
            'name' => 'Varian Teh',
            'description' => 'Aneka minuman teh segar pilihan ukuran Small, Reguler, dan Large',
        ]);

        $catSusu = Category::create([
            'name' => 'Minuman Susu',
            'description' => 'Varian milk tea dan minuman creamy',
        ]);

        $catCemilan = Category::create([
            'name' => 'Cemilan',
            'description' => 'Makanan ringan pendamping minuman',
        ]);

        $m1 = Menu::create([
            'category_id' => $catTeh->id,
            'name' => 'Teh Original',
            'price' => 3000,
            'recipe_note' => 'Teh 150ml + Gula cair 30ml + Es penuh',
        ]);

        $m2 = Menu::create([
            'category_id' => $catTeh->id,
            'name' => 'Teh Leci',
            'price' => 5000,
            'recipe_note' => 'Teh 150ml + Sirup leci 25ml + Gula 15ml',
        ]);

        $m3 = Menu::create([
            'category_id' => $catTeh->id,
            'name' => 'Teh Lemon',
            'price' => 5000,
            'recipe_note' => 'Teh 150ml + Perasan lemon 20ml + Gula 20ml',
        ]);

        $m4 = Menu::create([
            'category_id' => $catSusu->id,
            'name' => 'Milk Tea',
            'price' => 7000,
            'recipe_note' => 'Teh pekat 120ml + Susu kental manis 40ml + Es',
        ]);

        $m5 = Menu::create([
            'category_id' => $catSusu->id,
            'name' => 'Thai Tea',
            'price' => 8000,
            'recipe_note' => 'Thai tea 150ml + Susu evaporasi 35ml + Gula 20ml',
        ]);

        $m6 = Menu::create([
            'category_id' => $catCemilan->id,
            'name' => 'Kentang Goreng',
            'price' => 10000,
            'recipe_note' => 'Kentang 150gr + Saus sambal/tomat',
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
            'name' => 'Cup Reguler',
            'unit' => 'pcs',
            'stock' => 15,
            'min_stock' => 50,
        ]);

        RawMaterial::create([
            'name' => 'Cup Large',
            'unit' => 'pcs',
            'stock' => 60,
            'min_stock' => 30,
        ]);

        RawMaterial::create([
            'name' => 'Cup Small',
            'unit' => 'pcs',
            'stock' => 45,
            'min_stock' => 30,
        ]);

        RawMaterial::create([
            'name' => 'Susu Kental Manis',
            'unit' => 'ml',
            'stock' => 1200,
            'min_stock' => 500,
        ]);

        StockMovement::create([
            'raw_material_id' => $rm1->id,
            'user_id' => $owner->id,
            'type' => 'in',
            'quantity' => 2000,
            'notes' => 'Stok awal pembukaan',
        ]);

        StockMovement::create([
            'raw_material_id' => $rm2->id,
            'user_id' => $kasir->id,
            'type' => 'out',
            'quantity' => 500,
            'notes' => 'Pemakaian shift pagi',
        ]);

        // Order 1: Hari ini (Tunai, Selesai)
        $order1 = Order::create([
            'invoice_code' => 'CLT-' . now()->format('Ymd') . '-001',
            'user_id' => $kasir->id,
            'customer_name' => 'Budi',
            'payment_method' => 'tunai',
            'total_amount' => 11000,
            'cash_received' => 20000,
            'change_amount' => 9000,
            'status' => 'selesai',
        ]);
        OrderItem::create(['order_id' => $order1->id, 'menu_id' => $m1->id, 'cup_size' => 'Reguler', 'quantity' => 2, 'unit_price' => 3000, 'subtotal' => 6000]);
        OrderItem::create(['order_id' => $order1->id, 'menu_id' => $m2->id, 'cup_size' => 'Large', 'quantity' => 1, 'unit_price' => 5000, 'subtotal' => 5000]);

        // Order 2: Hari ini (QRIS, Selesai)
        $order2 = Order::create([
            'invoice_code' => 'CLT-' . now()->format('Ymd') . '-002',
            'user_id' => $kasir->id,
            'customer_name' => 'Sinta',
            'payment_method' => 'qris',
            'total_amount' => 26000,
            'cash_received' => 26000,
            'change_amount' => 0,
            'status' => 'selesai',
        ]);
        OrderItem::create(['order_id' => $order2->id, 'menu_id' => $m5->id, 'cup_size' => 'Large', 'quantity' => 2, 'unit_price' => 8000, 'subtotal' => 16000]);
        OrderItem::create(['order_id' => $order2->id, 'menu_id' => $m6->id, 'cup_size' => 'Reguler', 'quantity' => 1, 'unit_price' => 10000, 'subtotal' => 10000]);

        // Order 3: Kemarin (QRIS, Selesai)
        $yesterday = now()->subDay();
        $order3 = Order::create([
            'invoice_code' => 'CLT-' . $yesterday->format('Ymd') . '-001',
            'user_id' => $kasir->id,
            'customer_name' => 'Andi',
            'payment_method' => 'qris',
            'total_amount' => 16000,
            'cash_received' => 16000,
            'change_amount' => 0,
            'status' => 'selesai',
            'created_at' => $yesterday,
            'updated_at' => $yesterday,
        ]);
        OrderItem::create(['order_id' => $order3->id, 'menu_id' => $m1->id, 'cup_size' => 'Small', 'quantity' => 3, 'unit_price' => 3000, 'subtotal' => 9000, 'created_at' => $yesterday, 'updated_at' => $yesterday]);
        OrderItem::create(['order_id' => $order3->id, 'menu_id' => $m4->id, 'cup_size' => 'Reguler', 'quantity' => 1, 'unit_price' => 7000, 'subtotal' => 7000, 'created_at' => $yesterday, 'updated_at' => $yesterday]);

        // Order 4: 2 hari lalu (Tunai, Selesai)
        $twoDaysAgo = now()->subDays(2);
        $order4 = Order::create([
            'invoice_code' => 'CLT-' . $twoDaysAgo->format('Ymd') . '-001',
            'user_id' => $owner->id,
            'customer_name' => 'Rina',
            'payment_method' => 'tunai',
            'total_amount' => 16000,
            'cash_received' => 20000,
            'change_amount' => 4000,
            'status' => 'selesai',
            'created_at' => $twoDaysAgo,
            'updated_at' => $twoDaysAgo,
        ]);
        OrderItem::create(['order_id' => $order4->id, 'menu_id' => $m3->id, 'cup_size' => 'Large', 'quantity' => 2, 'unit_price' => 5000, 'subtotal' => 10000, 'created_at' => $twoDaysAgo, 'updated_at' => $twoDaysAgo]);
        OrderItem::create(['order_id' => $order4->id, 'menu_id' => $m1->id, 'cup_size' => 'Reguler', 'quantity' => 2, 'unit_price' => 3000, 'subtotal' => 6000, 'created_at' => $twoDaysAgo, 'updated_at' => $twoDaysAgo]);

        // Order 5: Hari ini (Tunai, Diproses - antrean aktif)
        $order5 = Order::create([
            'invoice_code' => 'CLT-' . now()->format('Ymd') . '-003',
            'user_id' => $kasir->id,
            'customer_name' => 'Pelanggan Umum',
            'payment_method' => 'tunai',
            'total_amount' => 7000,
            'cash_received' => 10000,
            'change_amount' => 3000,
            'status' => 'diproses',
        ]);
        OrderItem::create(['order_id' => $order5->id, 'menu_id' => $m4->id, 'cup_size' => 'Large', 'quantity' => 1, 'unit_price' => 7000, 'subtotal' => 7000]);
    }
}
