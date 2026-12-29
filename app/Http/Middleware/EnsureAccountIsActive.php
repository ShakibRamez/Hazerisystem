<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next, string $guard): Response
    {
        $account = Auth::guard($guard)->user();

        if ($account && ! $account->is_active) {
            Auth::guard($guard)->logout();

            return redirect()->route($guard === 'owner' ? 'owner.login' : 'login')
                ->withErrors(['account' => 'این حساب غیرفعال شده است.']);
        }

        if ($account) {
            $sessionKey = 'account_password_hash_'.$guard;
            $passwordHash = $account->getAuthPassword();
            $knownHash = $request->session()->get($sessionKey);

            if (($guard === 'owner' && $knownHash === null)
                || ($knownHash !== null && (! is_string($knownHash) || ! hash_equals($knownHash, $passwordHash)))) {
                Auth::guard($guard)->logout();
                $request->session()->forget($sessionKey);

                return redirect()->route($guard === 'owner' ? 'owner.login' : 'login')
                    ->withErrors(['account' => 'رمز این حساب تغییر کرده است؛ دوباره وارد شوید.']);
            }

            $request->session()->put($sessionKey, $passwordHash);
        }

        return $next($request);
    }
}
