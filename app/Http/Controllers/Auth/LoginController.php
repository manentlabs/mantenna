<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        // Jika sudah login langsung ke dashboard
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

	public function login(Request $request)
	{
		$request->validate([
			'login'    => ['required'], // bisa email atau username
			'password' => ['required'],
		]);

		$remember = $request->filled('remember');

		// Tentukan apakah input berupa email atau username
		$loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

		$credentials = [
			$loginType => $request->login,
			'password' => $request->password,
		];

		if (Auth::attempt($credentials, $remember)) {
			$request->session()->regenerate();

			Auth::user()->update([
				'last_login' => now(),
				'is_online'  => true,
			]);

			return redirect()->intended('/dashboard');
		}

		return back()->withErrors([
			'login' => 'Email/Username atau password salah',
		])->withInput();
	}

    public function logout(Request $request)
	{
		if (Auth::check()) {
			Auth::user()->update([
				'is_online' => false
			]);
		}

		Auth::logout();
		$request->session()->invalidate();
		$request->session()->regenerateToken();

		return redirect()->route('login');
	}
}