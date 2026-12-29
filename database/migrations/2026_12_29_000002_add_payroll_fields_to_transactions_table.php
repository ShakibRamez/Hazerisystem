<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->date('payroll_period')->nullable();
            $table->decimal('payroll_gross', 12, 2)->nullable();
            $table->decimal('payroll_advance_deduction', 12, 2)->nullable();
            $table->unique(['worker_id', 'payroll_period']);
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropUnique(['worker_id', 'payroll_period']);
            $table->dropColumn(['payroll_period', 'payroll_gross', 'payroll_advance_deduction']);
        });
    }
};
