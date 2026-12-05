<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->text('description')->nullable()->after('recipe_note');
        });

        $descriptions = [
            'Teh Original' => 'Minuman teh seduh klasik yang segar dengan perpaduan daun teh pilihan, gula cair, dan es batu.',
            'Teh Leci' => 'Minuman teh segar berpadu dengan sirup leci manis harum, potongan buah leci, dan es batu.',
            'Teh Lemon' => 'Minuman teh segar dengan perasan lemon asli yang asam-manis menyegarkan dan es batu.',
            'Milk Tea' => 'Minuman teh susu creamy dari perpaduan teh hitam pekat, susu kental manis, dan es batu.',
            'Thai Tea' => 'Minuman teh khas Thailand dengan racikan teh Thai aromatik, susu evaporasi creamy, gula, dan es batu.',
            'Kentang Goreng' => 'Cemilan kentang goreng renyah dan gurih yang disajikan hangat bersama saus sambal dan saus tomat.',
            'Ketoprak' => 'Hidangan khas Indonesia berisi lontong, bihun, tahu goreng, dan tauge yang disiram bumbu kacang gurih, kecap manis, bawang goreng, serta kerupuk.',
            'Nasi Goreng' => 'Nasi goreng bumbu spesial dengan kecap manis, disajikan lengkap dengan telur mata sapi, bawang goreng, irisan timun, dan kerupuk.',
        ];

        foreach ($descriptions as $name => $desc) {
            DB::table('menus')->where('name', $name)->update(['description' => $desc]);
        }
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
