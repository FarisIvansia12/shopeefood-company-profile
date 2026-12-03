<?php

namespace App\Http\Middleware;

use App\Models\AdminUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = AdminUser::find($request->session()->get('admin_id'));

        if (! $admin) {
            $request->session()->forget('admin_id');

            return redirect()->route('admin.login');
        }

        $request->attributes->set('admin', $admin);

        return $next($request);
    }
}
