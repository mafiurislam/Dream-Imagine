<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\SiteSetting;
use App\Services\CmsBootstrapService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        CmsBootstrapService::seedIfEmpty();

        if ($request->session()->has('dream_admin_id') && Admin::find($request->session()->get('dream_admin_id'))) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login', [
            'settings' => SiteSetting::allKeyed(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        CmsBootstrapService::seedIfEmpty();

        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'max:100'],
        ]);

        $admin = Admin::where('username', trim($credentials['username']))->first();

        if (! $admin || ! Hash::check($credentials['password'], $admin->password)) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Invalid username or password. Please try again.');
        }

        $admin->update(['last_login_at' => now()]);
        $request->session()->regenerate();
        $request->session()->put('dream_admin_id', $admin->id);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Welcome back, ' . $admin->name . '!');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('dream_admin_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'You have been signed out safely.');
    }
}
