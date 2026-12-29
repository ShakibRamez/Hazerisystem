<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProjectTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_usd_project_transactions_require_a_rate_and_project_totals_use_afghani_equivalents(): void
    {
        $user = User::create([
            'name' => 'مدیر',
            'email' => 'project-admin@example.test',
            'password' => Hash::make('A-long-test-password'),
            'role' => 'admin',
        ]);
        $project = Project::create(['name' => 'پروژه آزمایشی', 'status' => 'active']);
        $this->actingAs($user);

        $payload = [
            'project_id' => $project->id,
            'type' => 'income',
            'currency' => 'USD',
            'amount' => 10,
            'jalali_date' => '1405/01/01',
        ];

        $this->post(route('accounting.store'), $payload)
            ->assertSessionHasErrors('exchange_rate');
        $this->assertDatabaseCount('transactions', 0);

        $this->post(route('accounting.store'), $payload + ['exchange_rate' => 70])
            ->assertRedirect(route('projects.show', $project));

        Transaction::create([
            'type' => 'expense',
            'amount' => 100,
            'currency' => 'AFN',
            'date' => '2026-03-22',
            'project_id' => $project->id,
        ]);

        $project = Project::withFinancialTotals()->findOrFail($project->id);
        $this->assertSame(700.0, $project->total_income);
        $this->assertSame(100.0, $project->total_expense);
        $this->assertSame(600.0, $project->profit);
    }
}
