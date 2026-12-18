<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_raw_material', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->timestamps();

            $table->unique(['menu_id', 'raw_material_id']);
        });

        $recipes = [
            'Teh Original' => ['Daun Teh Celoteh' => 10, 'Gula Cair' => 30],
            'Teh Leci' => ['Daun Teh Celoteh' => 10, 'Gula Cair' => 15],
            'Teh Lemon' => ['Daun Teh Celoteh' => 10, 'Gula Cair' => 20],
            'Milk Tea' => ['Daun Teh Celoteh' => 12, 'Susu Kental Manis' => 40],
            'Thai Tea' => ['Daun Teh Celoteh' => 12, 'Gula Cair' => 20, 'Susu Kental Manis' => 35],
            'Kentang Goreng' => ['Kentang Beku' => 150],
            'Ketoprak' => ['Bumbu Kacang Ketoprak' => 100],
            'Nasi Goreng' => ['Beras & Bumbu Nasi Goreng' => 220],
        ];

        $menuIds = DB::table('menus')->pluck('id', 'name');
        $materialIds = DB::table('raw_materials')->pluck('id', 'name');
        $now = now();
        $rows = [];

        foreach ($recipes as $menuName => $ingredients) {
            $menuId = $menuIds->get($menuName);
            if (!$menuId) {
                continue;
            }

            foreach ($ingredients as $materialName => $quantity) {
                $materialId = $materialIds->get($materialName);
                if (!$materialId) {
                    continue;
                }

                $rows[] = [
                    'menu_id' => $menuId,
                    'raw_material_id' => $materialId,
                    'quantity' => $quantity,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (!empty($rows)) {
            DB::table('menu_raw_material')->insert($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_raw_material');
    }
};
