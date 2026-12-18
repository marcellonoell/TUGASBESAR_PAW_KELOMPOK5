<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::transaction(function () use ($now) {
            $makananId = DB::table('categories')->where('name', 'Makanan')->value('id');
            if (!$makananId) {
                $makananId = DB::table('categories')->insertGetId([
                    'name' => 'Makanan',
                    'description' => 'Aneka makanan dan cemilan pendamping minuman',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $minumanId = DB::table('categories')->where('name', 'Minuman')->value('id');
            if (!$minumanId) {
                $minumanId = DB::table('categories')->insertGetId([
                    'name' => 'Minuman',
                    'description' => 'Aneka minuman teh segar, milk tea, dan varian minuman lainnya',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $otherCategories = DB::table('categories')
                ->whereNotIn('id', [$makananId, $minumanId])
                ->get();

            foreach ($otherCategories as $cat) {
                $lower = strtolower($cat->name);
                $isFood = str_contains($lower, 'makan')
                    || str_contains($lower, 'cemil')
                    || str_contains($lower, 'snack')
                    || str_contains($lower, 'food');

                DB::table('menus')
                    ->where('category_id', $cat->id)
                    ->update(['category_id' => $isFood ? $makananId : $minumanId]);
            }

            DB::table('categories')
                ->whereNotIn('id', [$makananId, $minumanId])
                ->delete();
        });
    }

    public function down(): void
    {
        // Data migration standardization is intentionally irreversible
    }
};
