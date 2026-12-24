<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);      // مبلغ پیش‌پرداخت/قرض
            $table->date('date');                  // تاریخ دریافت
            $table->string('note')->nullable();
            $table->boolean('is_settled')->default(false); // آیا از معاش کسر شده یا نه
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advances');
    }
};
