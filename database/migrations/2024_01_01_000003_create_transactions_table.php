<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['income', 'expense']); // دخل / خرج
            $table->string('category')->nullable(); // مثلاً: معاش کارگر، خرید مواد، کرایه، فروش و ...
            $table->decimal('amount', 12, 2); // مبلغ به افغانی
            $table->string('description')->nullable(); // توضیحات
            $table->date('date'); // تاریخ تراکنش
            $table->foreignId('worker_id')->nullable()->constrained()->onDelete('set null'); // اگر مربوط به معاش کارگر باشد
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
