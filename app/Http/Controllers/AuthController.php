<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function showLoginForm() {
        return Inertia::render('login');
    }

    public function login(Request $request) {
        $creds = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required',
        ]);

        if(Auth::attempt($creds)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return redirect()->back()->withErrors([
            'email' => 'The credentials are incorrect',
        ]);
    }

    public function showRegistrationForm() {
        return Inertia::render('register');
    }

    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|confirmed',
        ]);

        $user = User::create($request->only('name', 'email', 'password'));
        Auth::login($user);

        return redirect('/dashboard');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
