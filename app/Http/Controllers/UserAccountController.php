<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserAccountController extends Controller
{
    public function index()
    {
        $users = User::orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        return view('user-accounts.index', compact('users'));
    }

    public function create()
    {
        return view('user-accounts.form', ['user' => new User]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => ['required', Rule::in(['admin', 'manager'])],
            'password' => 'required|string|min:12|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('user-accounts.index')->with('success', 'حساب کاربری ساخته شد.');
    }

    public function edit(User $user)
    {
        return view('user-accounts.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'manager'])],
            'password' => 'nullable|string|min:12|confirmed',
        ]);

        $password = $data['password'] ?? null;
        unset($data['password']);

        DB::transaction(function () use ($user, $data, $password) {
            $user = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $this->preventSelfRoleChange($user, $data['role']);
            $this->protectLastAdmin($user, $data['role'], $user->is_active);

            $user->fill($data);
            if ($password !== null) {
                $user->password = Hash::make($password);
                $user->remember_token = Str::random(60);
            }
            $user->save();

            if ($password !== null) {
                DB::table('sessions')->where('user_id', $user->id)->delete();
                if ($user->is(auth()->user())) {
                    request()->session()->put('account_password_hash_web', $user->getAuthPassword());
                }
                Log::info('User password reset by an administrator.', [
                    'user_id' => $user->id,
                    'actor_id' => auth()->id(),
                ]);
            }
        });

        return redirect()->route('user-accounts.index')->with('success', 'اطلاعات حساب ذخیره شد.');
    }

    public function toggleStatus(User $user)
    {
        $willBeActive = ! $user->is_active;
        if (! $willBeActive && $user->is(auth()->user())) {
            throw ValidationException::withMessages(['account' => 'نمی‌توانی حسابی را که با آن وارد شده‌ای غیرفعال کنی.']);
        }

        DB::transaction(function () use ($user, $willBeActive) {
            $user = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $this->protectLastAdmin($user, $user->role, $willBeActive);
            $user->is_active = $willBeActive;
            $user->save();

            if (! $user->is_active) {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            }
        });

        return redirect()->route('user-accounts.index')
            ->with('success', $willBeActive ? 'حساب فعال شد.' : 'حساب غیرفعال شد.');
    }

    public function destroy(User $user)
    {
        abort_if($user->is(auth()->user()), 403, 'حسابی را که با آن وارد شده‌ای نمی‌توانی حذف کنی.');

        DB::transaction(function () use ($user) {
            $user = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $this->protectLastAdmin($user, $user->role, false);
            DB::table('sessions')->where('user_id', $user->id)->delete();
            $user->delete();
        });

        return redirect()->route('user-accounts.index')->with('success', 'حساب حذف شد.');
    }

    private function preventSelfRoleChange(User $user, string $newRole): void
    {
        if ($user->is(auth()->user()) && $user->role !== $newRole) {
            throw ValidationException::withMessages(['role' => 'نقش حسابی را که با آن وارد شده‌ای نمی‌توانی تغییر بدهی.']);
        }
    }

    private function protectLastAdmin(User $user, string $newRole, bool $willBeActive): void
    {
        if ($user->role === 'admin' && $user->is_active
            && ($newRole !== 'admin' || ! $willBeActive)
            && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            throw ValidationException::withMessages(['account' => 'حداقل یک مدیر فعال باید در سیستم باقی بماند.']);
        }
    }
}
