<?php

namespace App\Http\Middleware;

use App\Models\Profile;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OnlyFirstCurrentDateMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('profile-id')) {
            return redirect('/');
        }

        $profile = Profile::where('id', session()->get('profile-id'))->first();
        if ($profile->current_date != mktime(0, 0, 0, 1, 1, 2000)) {
            return redirect('/dashboard');
        }

        return $next($request);
    }
}
