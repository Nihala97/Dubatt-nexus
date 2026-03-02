<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Module;

class AuthController extends Controller
{
    // ── Show Login Page ──────────────────────────────────────
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    // ── Handle Login ─────────────────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
            'email' => 'These credentials do not match our records.',
        ]);
    }

    // ── Show Register Page ───────────────────────────────────
    public function showRegister()
    {
        $modules = Module::where('status', 'active')
            ->orderBy('sequence_no')
            ->get();
        return view('auth.register', compact('modules'));
    }

    // ── Handle Register ──────────────────────────────────────
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
            'phone' => ['nullable', 'string'],
            'role_id' => ['required'],
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'password_hash' => bcrypt($request->password),
            'phone' => $request->phone,
            'role_id' => $request->role_id,
            'plant_id' => $request->plant_id,
            'company_id' => $request->company_id,
            'is_active' => true,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Account created! Please sign in.');
    }

    // ── Logout ───────────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}