<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OwnerAccountController extends Controller
{
    public function index()
    {
        $owners = Owner::orderBy('username')->get();

        return view('owner.accounts.index', compact('owners'));
    }

    public function create()
    {
        return view('owner.accounts.form', ['owner' => new Owner]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:255|unique:owners,username',
            'password' => 'required|string|min:12|confirmed',
        ]);
        $data['password'] = Hash::make($data['password']);
        Owner::create($data);

        return redirect()->route('owner.accounts.index')->with('success', 'حساب مالک ساخته شد.');
    }

    public function edit(Owner $owner)
    {
        return view('owner.accounts.form', compact('owner'));
    }

    public function update(Request $request, Owner $owner)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('owners', 'username')->ignore($owner->id)],
            'password' => 'nullable|string|min:12|confirmed',
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $owner->update($data);
        if (isset($data['password']) && $owner->is(auth('owner')->user())) {
            request()->session()->put('account_password_hash_owner', $owner->getAuthPassword());
        }

        return redirect()->route('owner.accounts.index')->with('success', 'اطلاعات حساب ذخیره شد.');
    }

    public function toggleStatus(Owner $owner)
    {
        $willBeActive = ! $owner->is_active;
        if (! $willBeActive && $owner->is(auth('owner')->user())) {
            throw ValidationException::withMessages(['account' => 'نمی‌توانی حسابی را که با آن وارد شده‌ای غیرفعال کنی.']);
        }

        DB::transaction(function () use ($owner, $willBeActive) {
            $owner = Owner::whereKey($owner->id)->lockForUpdate()->firstOrFail();
            $this->protectLastOwner($owner, $willBeActive);
            $owner->is_active = $willBeActive;
            $owner->save();
        });

        return redirect()->route('owner.accounts.index')
            ->with('success', $willBeActive ? 'حساب مالک فعال شد.' : 'حساب مالک غیرفعال شد.');
    }

    public function destroy(Owner $owner)
    {
        abort_if($owner->is(auth('owner')->user()), 403, 'حسابی را که با آن وارد شده‌ای نمی‌توانی حذف کنی.');

        DB::transaction(function () use ($owner) {
            $owner = Owner::whereKey($owner->id)->lockForUpdate()->firstOrFail();
            $this->protectLastOwner($owner, false);
            $owner->delete();
        });

        return redirect()->route('owner.accounts.index')->with('success', 'حساب مالک حذف شد.');
    }

    private function protectLastOwner(Owner $owner, bool $willBeActive): void
    {
        if ($owner->is_active && ! $willBeActive
            && Owner::where('is_active', true)->count() <= 1) {
            throw ValidationException::withMessages(['account' => 'حداقل یک حساب مالک فعال باید باقی بماند.']);
        }
    }
}
