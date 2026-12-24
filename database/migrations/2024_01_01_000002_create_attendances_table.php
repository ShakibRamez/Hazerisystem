<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->constrained()->onDelete('cascade');
            $table->date('date'); // تاریخ حاضری
            $table->enum('status', ['present', 'absent', 'half'])->default('present');
            // present = حاضر (درست) | absent = غایب (غلط) | half = نیم روز
            $table->string('note')->nullable();
            $table->timestamps();

            $table->unique(['worker_id', 'date']); // برای هر کارگر یک بار در روز
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
