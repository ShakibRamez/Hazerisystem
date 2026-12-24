<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workers', function (Blueprint $table) {
            $table->id(); // آیدی خودکار
            $table->string('full_name');       // نام کارگر
            $table->string('nickname')->nullable(); // تخلص
            $table->decimal('daily_wage', 10, 2)->default(0); // مزد روزانه (افغانی)
            $table->string('phone')->nullable();
            $table->boolean('is_active')->default(true); // کارگر فعال / غیرفعال
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workers');
    }
};
