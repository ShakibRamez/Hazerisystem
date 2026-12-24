<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            // fixed = حقوق ثابت ماهانه | daily = روزمزد بر اساس حاضری
            $table->enum('salary_type', ['fixed', 'daily'])->default('fixed')->after('daily_wage');
            $table->decimal('monthly_salary', 10, 2)->nullable()->after('salary_type');
        });
    }

    public function down(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            $table->dropColumn(['salary_type', 'monthly_salary']);
        });
    }
};
