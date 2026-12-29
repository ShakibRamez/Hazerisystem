<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerAuthController extends Controller
{
    public function showLogin()
    {
        return view('owner.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('owner')->attempt($credentials + ['is_active' => true])) {
            $request->session()->regenerate();
            $request->session()->put(
                'account_password_hash_owner',
                Auth::guard('owner')->user()->getAuthPassword()
            );

            return redirect()->route('owner.dashboard');
        }

        return back()->withErrors(['username' => 'نام کاربری یا رمز عبور اشتباه است.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('owner')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('owner.login');
    }
}
