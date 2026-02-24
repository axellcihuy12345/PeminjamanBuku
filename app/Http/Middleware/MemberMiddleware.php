<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Member;

class MemberMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        $member = Member::where('user_id', $user->id)->first();

        if (!$member) {
            return redirect()->route('member.create');
        }

        return $next($request);
    }
}