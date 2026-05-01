<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showLoginForm() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => ['required', 'email', 'regex:/^[a-zA-Z0-9._%+-]+@unima\.ac\.id$/'],
            'password' => 'required',
        ], [
            'email.regex' => 'Hanya email @unima.ac.id yang diperbolehkan.',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();

            // Log login berhasil
            Log::info('Login berhasil', [
                'user_id' => Auth::id(),
                'email'   => $request->email,
                'ip'      => $request->ip(),
                'time'    => now(),
            ]);

            return redirect()->intended(route('dashboard'));
        }

        // Log login gagal
        Log::warning('Login gagal', [
            'email' => $request->email,
            'ip'    => $request->ip(),
            'time'  => now(),
        ]);

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}