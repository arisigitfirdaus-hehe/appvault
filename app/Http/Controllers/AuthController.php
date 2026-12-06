<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('vault_authenticated')) {
            return redirect()->route('vaults.index');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $expected = (string) config('app.vault_password', '172824');

        if (! hash_equals($expected, (string) $request->input('password'))) {
            throw ValidationException::withMessages([
                'password' => 'Kata sandi salah. Coba lagi.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('vault_authenticated', true);

        return redirect()->intended(route('vaults.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
