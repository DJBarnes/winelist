<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function getLogin(): View
    {
        return view('login');
    }

    public function postLoginAttempt(Request $request): RedirectResponse
    {
        $user = ['username' => (string) $request->input('username'), 'password' => (string) $request->input('password')];
        if (Auth::attempt($user)) {
            $request->session()->regenerate();

            return redirect('/items');
        }

        return redirect('/login')
            ->with('error_message', 'Your Username / Password is incorrect');
    }

    public function getLogout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
