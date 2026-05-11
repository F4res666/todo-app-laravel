<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('tasks.index')
                             ->with('success', 'Welcome back, '.Auth::user()->name.'!');
        }

        return back()->withErrors(['email' => 'These credentials do not match our records.'])
                     ->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users',
            'password'              => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Create default categories for the new user
        $defaults = [
            ['name' => 'Work',     'color' => '#6366f1'],
            ['name' => 'Personal', 'color' => '#22c55e'],
            ['name' => 'Shopping', 'color' => '#f59e0b'],
            ['name' => 'Health',   'color' => '#ef4444'],
        ];

        foreach ($defaults as $cat) {
            Category::create(['user_id' => $user->id, ...$cat]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('tasks.index')
                         ->with('success', 'Welcome to TodoApp, '.$user->name.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}