<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureProfileIsComplete
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Cek hanya untuk role member
        if ($user && $user->role === 'member') {
            if (!$user->profile || !$user->profile->is_profile_complete) {
                return redirect()->route('member.profile.complete');
            }
        }

        return $next($request);
    }
}
