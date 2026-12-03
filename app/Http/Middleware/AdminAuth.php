<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Services\CmsBootstrapService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        CmsBootstrapService::seedIfEmpty();

        $adminId = $request->session()->get('dream_admin_id');

        if (! $adminId) {
            return redirect()->route('admin.login')
                ->with('error', 'Please sign in to access the admin dashboard.');
        }

        $admin = Admin::find($adminId);

        if (! $admin) {
            $request->session()->forget('dream_admin_id');

            return redirect()->route('admin.login')
                ->with('error', 'Your session expired. Please sign in again.');
        }

        $request->attributes->set('adminUser', $admin);
        view()->share('currentAdmin', $admin);

        return $next($request);
    }
}
