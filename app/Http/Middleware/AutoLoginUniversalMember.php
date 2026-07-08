<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AutoLoginUniversalMember
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            // If logged in as universal guest but trying to log in/register/etc., log out first
            if (Auth::user()->email === 'universal@ldkcafe.com') {
                if ($request->is('login') || $request->is('register') || $request->is('api/login') || $request->is('logout') || $request->is('login/*')) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }
            }
        } else {
            // Auto login guest as universal member for normal browsing / ordering
            if (!$request->is('login') && !$request->is('register') && !$request->is('api/login') && !$request->is('logout') && !$request->is('login/*')) {
                if ($request->hasSession()) {
                    $universalUser = User::firstOrCreate(
                        ['email' => 'universal@ldkcafe.com'],
                        [
                            'name' => 'Guest Customer',
                            'role' => 'member',
                            'password' => bcrypt('universal_pass_123')
                        ]
                    );
                    Auth::login($universalUser);
                }
            }
        }

        return $next($request);
    }
}
