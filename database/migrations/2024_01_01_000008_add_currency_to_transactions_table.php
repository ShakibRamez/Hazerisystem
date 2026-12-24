<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->enum('currency', ['AFN', 'USD'])->default('AFN')->after('amount');
            // نرخ تبدیل دالر به افغانی در لحظه ثبت (فقط وقتی ارز USD باشد پر می‌شود)
            $table->decimal('exchange_rate', 10, 2)->nullable()->after('currency');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['currency', 'exchange_rate']);
        });
    }
};
