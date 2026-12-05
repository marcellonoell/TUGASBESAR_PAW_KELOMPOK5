<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderHistorySeeder extends Seeder
{
    public function run(): void
    {
        $menus = Menu::with('category')->get();
        $users = User::all();

        if ($menus->isEmpty() || $users->isEmpty()) {
            return;
        }

        $drinkMenus = $menus->filter(fn ($m) => ($m->category->name ?? '') === 'Minuman')->values();
        $foodMenus = $menus->filter(fn ($m) => ($m->category->name ?? '') === 'Makanan')->values();

        $kasir = $users->firstWhere('role', 'kasir') ?? $users->first();
        $owner = $users->firstWhere('role', 'owner') ?? $users->first();

        $customerNames = [
            'Pelanggan Umum', 'Dina', 'Raka', 'Putri', 'Bagas', 'Nadia',
            'Fajar', 'Citra', 'Dimas', 'Ayu', 'Reza', 'Tia', 'Ilham',
            'Laras', 'Galih', 'Salsa', 'Yoga', 'Vina', 'Rama', 'Hana',
            'Eko', 'Dewi', 'Kevin', 'Nisa', 'Bayu', 'Mila', 'Budi', 'Sinta',
        ];

        $cupSizePool = ['Regular', 'Regular', 'Regular', 'Jumbo', 'Jumbo'];

        mt_srand(20261205);
        $now = now();

        for ($daysAgo = 30; $daysAgo >= 0; $daysAgo--) {
            $date = $now->copy()->subDays($daysAgo);
            $isToday = $daysAgo === 0;
            $isWeekend = in_array($date->dayOfWeek, [0, 6], true);

            $targetOrders = $isToday
                ? 5
                : ($isWeekend ? mt_rand(4, 5) : mt_rand(2, 4));

            $existingCount = Order::whereDate('created_at', $date->toDateString())->count();
            if ($existingCount >= $targetOrders) {
                continue;
            }

            $toCreate = $targetOrders - $existingCount;
            $maxMinute = $isToday
                ? max(9 * 60 + 20, min(20 * 60 + 45, ($now->hour * 60) + $now->minute - 10))
                : (20 * 60 + 45);
            $minMinute = 9 * 60 + 15;

            $minutesPool = [];
            for ($i = 0; $i < $toCreate; $i++) {
                $minutesPool[] = mt_rand($minMinute, max($minMinute, $maxMinute));
            }
            sort($minutesPool);

            $seq = $existingCount;

            foreach ($minutesPool as $idx => $minuteOfDay) {
                $seq++;
                $invoiceCode = 'CLT-' . $date->format('Ymd') . '-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
                while (Order::where('invoice_code', $invoiceCode)->exists()) {
                    $seq++;
                    $invoiceCode = 'CLT-' . $date->format('Ymd') . '-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
                }

                $timestamp = $date->copy()->startOfDay()->addMinutes($minuteOfDay);

                // Campuran menu minuman & makanan agar laporan menampilkan keduanya
                $pickedMenus = collect();
                if ($drinkMenus->isNotEmpty()) {
                    $pickedMenus = $pickedMenus->merge($drinkMenus->shuffle()->take(mt_rand(1, 2)));
                }
                if ($foodMenus->isNotEmpty() && ($isToday || mt_rand(1, 100) <= 70)) {
                    $pickedMenus = $pickedMenus->merge($foodMenus->shuffle()->take(mt_rand(1, 2)));
                }
                if ($pickedMenus->isEmpty()) {
                    $pickedMenus = $menus->shuffle()->take(1);
                }

                $totalAmount = 0;
                $preparedItems = [];

                foreach ($pickedMenus as $menu) {
                    $qty = mt_rand(1, 2);
                    $isFood = ($menu->category->name ?? '') === 'Makanan';
                    $cupSize = $isFood
                        ? null
                        : $cupSizePool[mt_rand(0, count($cupSizePool) - 1)];
                    $unitPrice = $menu->priceForSize($cupSize);
                    $subtotal = $unitPrice * $qty;
                    $totalAmount += $subtotal;

                    $preparedItems[] = [
                        'menu_id' => $menu->id,
                        'cup_size' => $cupSize,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                        'subtotal' => $subtotal,
                    ];
                }

                $paymentMethod = mt_rand(1, 100) <= 52 ? 'tunai' : 'qris';
                if ($paymentMethod === 'qris') {
                    $cashReceived = $totalAmount;
                    $changeAmount = 0;
                } else {
                    $step = $totalAmount > 25000 ? 10000 : 5000;
                    $cashReceived = (int) (ceil($totalAmount / $step) * $step);
                    if ($cashReceived === $totalAmount && mt_rand(0, 1) === 1) {
                        $cashReceived += $step;
                    }
                    $changeAmount = $cashReceived - $totalAmount;
                }

                if ($isToday && $idx === count($minutesPool) - 1) {
                    $status = 'diproses';
                } elseif ($isToday) {
                    $status = 'selesai';
                } else {
                    $status = mt_rand(1, 100) <= 93 ? 'selesai' : 'dibatalkan';
                }

                $cashier = mt_rand(1, 100) <= 80 ? $kasir : $owner;
                $customer = $customerNames[mt_rand(0, count($customerNames) - 1)];

                $order = new Order([
                    'invoice_code' => $invoiceCode,
                    'user_id' => $cashier->id,
                    'customer_name' => $customer,
                    'payment_method' => $paymentMethod,
                    'total_amount' => $totalAmount,
                    'cash_received' => $cashReceived,
                    'change_amount' => $changeAmount,
                    'status' => $status,
                ]);
                $order->created_at = $timestamp;
                $order->updated_at = $timestamp;
                $order->save();

                foreach ($preparedItems as $itemData) {
                    $item = new OrderItem(array_merge(['order_id' => $order->id], $itemData));
                    $item->created_at = $timestamp;
                    $item->updated_at = $timestamp;
                    $item->save();
                }
            }
        }
    }
}
