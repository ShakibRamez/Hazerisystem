<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('advances', function (Blueprint $table) {
            $table->decimal('remaining_amount', 10, 2)->nullable();
        });

        DB::table('advances')->update([
            'remaining_amount' => DB::raw('CASE WHEN is_settled = 1 THEN 0 ELSE amount END'),
        ]);
    }

    public function down(): void
    {
        Schema::table('advances', function (Blueprint $table) {
            $table->dropColumn('remaining_amount');
        });
    }
};
