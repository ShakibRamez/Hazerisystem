<?php

namespace Tests\Feature;

use App\Helpers\JalaliHelper;
use App\Models\Advance;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Worker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PayrollPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payroll_is_recomputed_once_and_advance_balance_is_carried_forward(): void
    {
        $user = User::create([
            'name' => 'مدیر',
            'email' => 'admin@example.test',
            'password' => Hash::make('A-long-test-password'),
            'role' => 'admin',
        ]);
        $worker = Worker::create([
            'full_name' => 'کارگر آزمایشی',
            'salary_type' => 'fixed',
            'monthly_salary' => 1000,
            'daily_wage' => 0,
            'is_active' => true,
        ]);
        $advance = Advance::create([
            'worker_id' => $worker->id,
            'amount' => 1200,
            'remaining_amount' => 1200,
            'date' => JalaliHelper::toGregorian('1405/01/01')->format('Y-m-d'),
            'is_settled' => false,
        ]);

        $this->actingAs($user)
            ->post(route('attendance.pay-salary'), [
                'worker_id' => $worker->id,
                'jy' => 1405,
                'jm' => 1,
                'amount' => 1,
            ])
            ->assertRedirect();

        $period = JalaliHelper::monthRange(1405, 1)[0]->format('Y-m-d');
        $this->assertDatabaseHas('transactions', [
            'worker_id' => $worker->id,
            'payroll_period' => $period.' 00:00:00',
            'amount' => 0,
            'payroll_gross' => 1000,
            'payroll_advance_deduction' => 1000,
        ]);
        $this->assertDatabaseHas('advances', [
            'id' => $advance->id,
            'remaining_amount' => 200,
            'is_settled' => false,
        ]);

        $this->post(route('attendance.pay-salary'), [
            'worker_id' => $worker->id,
            'jy' => 1405,
            'jm' => 1,
        ])->assertSessionHasErrors('payroll');

        $payment = Transaction::where('worker_id', $worker->id)->firstOrFail();
        $this->delete(route('accounting.destroy', $payment))->assertForbidden();
        $this->assertDatabaseCount('transactions', 1);
    }
}
