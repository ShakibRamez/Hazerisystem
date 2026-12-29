<?php

namespace Tests\Feature;

use App\Helpers\JalaliHelper;
use App\Models\Attendance;
use App\Models\User;
use App\Models\Worker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AttendanceAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_record_initial_daily_attendance_but_cannot_change_or_clear_it(): void
    {
        $manager = $this->createUser('manager');
        $worker = $this->createWorker();
        $this->actingAs($manager);

        $this->post(route('attendance.store'), [
            'jalali_date' => '1404/01/01',
            'status' => [$worker->id => 'absent'],
        ])->assertRedirect();

        $attendance = Attendance::where('worker_id', $worker->id)->firstOrFail();
        $this->assertSame('absent', $attendance->status);

        $this->post(route('attendance.store'), [
            'jalali_date' => '1404/01/01',
            'status' => [$worker->id => 'present'],
        ])->assertForbidden();

        $this->post(route('attendance.store'), [
            'jalali_date' => '1404/01/01',
            'status' => [$worker->id => 'clear'],
        ])->assertForbidden();

        $this->get(route('attendance.index', ['date' => '1404/01/01']))
            ->assertOk()
            ->assertSee('value="absent"', false)
            ->assertSee('disabled', false);
        $this->assertSame('absent', DB::table('attendances')
            ->where('worker_id', $worker->id)
            ->value('status'));
    }

    public function test_manager_can_record_an_empty_calendar_cell_but_cannot_correct_it(): void
    {
        $manager = $this->createUser('manager');
        $worker = $this->createWorker();
        $date = JalaliHelper::toGregorian('1404/01/01')->format('Y-m-d');
        $this->actingAs($manager);

        $this->postJson(route('attendance.toggle'), [
            'worker_id' => $worker->id,
            'gregorian_date' => $date,
            'status' => 'absent',
        ])->assertOk()->assertJson(['success' => true]);

        $this->postJson(route('attendance.toggle'), [
            'worker_id' => $worker->id,
            'gregorian_date' => $date,
            'status' => 'present',
        ])->assertForbidden();

        $this->postJson(route('attendance.toggle'), [
            'worker_id' => $worker->id,
            'gregorian_date' => $date,
            'status' => 'clear',
        ])->assertForbidden();

        $this->get(route('attendance.calendar', ['jy' => 1404, 'jm' => 1]))
            ->assertOk()
            ->assertSee('data-saved-status="absent"', false)
            ->assertSee('disabled', false);
        $this->assertSame('absent', DB::table('attendances')
            ->where('worker_id', $worker->id)
            ->value('status'));
    }

    public function test_admin_can_correct_existing_attendance_through_both_paths(): void
    {
        $admin = $this->createUser('admin');
        $worker = $this->createWorker();
        $date = JalaliHelper::toGregorian('1404/01/01')->format('Y-m-d');
        $attendance = Attendance::create([
            'worker_id' => $worker->id,
            'date' => $date,
            'status' => 'absent',
        ]);
        $this->actingAs($admin);

        $this->post(route('attendance.store'), [
            'jalali_date' => '1404/01/01',
            'status' => [$worker->id => 'present'],
        ])->assertRedirect();
        $this->assertSame('present', $attendance->fresh()->status);

        $this->postJson(route('attendance.toggle'), [
            'worker_id' => $worker->id,
            'gregorian_date' => $date,
            'status' => 'half',
        ])->assertOk()->assertJson(['success' => true]);
        $this->assertSame('half', $attendance->fresh()->status);

        $this->postJson(route('attendance.toggle'), [
            'worker_id' => $worker->id,
            'gregorian_date' => $date,
            'status' => 'clear',
        ])->assertOk()->assertJson(['success' => true, 'cleared' => true]);
        $this->assertDatabaseMissing('attendances', ['id' => $attendance->id]);
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $role.'@example.test',
            'password' => Hash::make('A-long-password-123'),
            'role' => $role,
            'is_active' => true,
        ]);
    }

    private function createWorker(): Worker
    {
        return Worker::create([
            'full_name' => 'کارگر آزمایشی',
            'daily_wage' => 100,
            'is_active' => true,
        ]);
    }
}
