<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('cup_size', 20)->nullable()->default(null)->change();
        });

        DB::transaction(function () {
            $makananMenuIds = DB::table('menus')
                ->join('categories', 'categories.id', '=', 'menus.category_id')
                ->where('categories.name', 'Makanan')
                ->pluck('menus.id');

            if ($makananMenuIds->isNotEmpty()) {
                DB::table('order_items')
                    ->whereIn('menu_id', $makananMenuIds)
                    ->update(['cup_size' => null]);
            }

            DB::table('order_items')
                ->whereIn('cup_size', ['Small', 'Reguler'])
                ->update(['cup_size' => 'Regular']);

            DB::table('order_items')
                ->where('cup_size', 'Large')
                ->update(['cup_size' => 'Jumbo']);

            DB::table('raw_materials')->where('name', 'Cup Reguler')->update(['name' => 'Cup Regular']);
            DB::table('raw_materials')->where('name', 'Cup Large')->update(['name' => 'Cup Jumbo']);

            $cupSmallId = DB::table('raw_materials')->where('name', 'Cup Small')->value('id');
            if ($cupSmallId) {
                DB::table('stock_movements')->where('raw_material_id', $cupSmallId)->delete();
                DB::table('raw_materials')->where('id', $cupSmallId)->delete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('cup_size', 20)->default('Reguler')->nullable(false)->change();
        });
    }
};
