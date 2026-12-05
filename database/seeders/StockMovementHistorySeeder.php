<?php

namespace Database\Seeders;

use App\Models\RawMaterial;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class StockMovementHistorySeeder extends Seeder
{
    public function run(): void
    {
        $materials = RawMaterial::all()->keyBy('name');
        $users = User::all();

        if ($materials->isEmpty() || $users->isEmpty()) {
            return;
        }

        $owner = $users->firstWhere('role', 'owner') ?? $users->first();
        $kasir = $users->firstWhere('role', 'kasir') ?? $users->first();

        $outNotes = [
            'Pemakaian shift pagi',
            'Pemakaian shift siang',
            'Pemakaian shift sore',
            'Operasional harian kasir',
            'Penyiapan bahan dapur & bar',
        ];

        $inNotes = [
            'Restok dari supplier',
            'Belanja stok mingguan',
            'Penambahan stok gudang',
            'Restok bahan baku',
        ];

        $qtyRanges = [
            'Daun Teh Celoteh' => ['in' => [800, 1500], 'out' => [120, 320]],
            'Gula Cair' => ['in' => [1000, 2000], 'out' => [180, 420]],
            'Cup Regular' => ['in' => [100, 200], 'out' => [15, 40]],
            'Cup Jumbo' => ['in' => [50, 120], 'out' => [8, 25]],
            'Susu Kental Manis' => ['in' => [800, 1500], 'out' => [120, 300]],
            'Kentang Beku' => ['in' => [1500, 3000], 'out' => [300, 600]],
            'Bumbu Kacang Ketoprak' => ['in' => [1000, 2000], 'out' => [200, 450]],
            'Beras & Bumbu Nasi Goreng' => ['in' => [2000, 4000], 'out' => [350, 750]],
        ];

        $materialList = $materials->values();
        mt_srand(20261206);
        $now = now();

        for ($daysAgo = 30; $daysAgo >= 0; $daysAgo--) {
            $date = $now->copy()->subDays($daysAgo);
            $isToday = $daysAgo === 0;

            if (StockMovement::whereDate('created_at', $date->toDateString())->exists()) {
                continue;
            }

            $dailyCount = $isToday ? 3 : mt_rand(2, 4);
            $maxMinute = $isToday
                ? max(9 * 60, min(20 * 60, ($now->hour * 60) + $now->minute - 5))
                : (20 * 60);
            $minMinute = 8 * 60 + 30;

            $minutesPool = [];
            for ($i = 0; $i < $dailyCount; $i++) {
                $minutesPool[] = mt_rand($minMinute, max($minMinute, $maxMinute));
            }
            sort($minutesPool);

            foreach ($minutesPool as $idx => $minuteOfDay) {
                $material = $materialList->random();
                $range = $qtyRanges[$material->name] ?? ['in' => [100, 300], 'out' => [20, 80]];

                // Restok berkala (~28% masuk, ~72% pemakaian harian)
                $isIn = ($daysAgo === 30 && $idx === 0) || mt_rand(1, 100) <= 28;
                $type = $isIn ? 'in' : 'out';
                $quantity = $isIn
                    ? mt_rand($range['in'][0], $range['in'][1])
                    : mt_rand($range['out'][0], $range['out'][1]);

                $notes = $isIn
                    ? $inNotes[mt_rand(0, count($inNotes) - 1)]
                    : $outNotes[mt_rand(0, count($outNotes) - 1)];

                $actor = $isIn ? $owner : (mt_rand(1, 100) <= 80 ? $kasir : $owner);
                $timestamp = $date->copy()->startOfDay()->addMinutes($minuteOfDay);

                $movement = new StockMovement([
                    'raw_material_id' => $material->id,
                    'user_id' => $actor->id,
                    'type' => $type,
                    'quantity' => $quantity,
                    'notes' => $notes,
                ]);
                $movement->created_at = $timestamp;
                $movement->updated_at = $timestamp;
                $movement->save();
            }
        }
    }
}
