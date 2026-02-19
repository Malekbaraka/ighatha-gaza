<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);
        $credentials['email'] = strtolower($credentials['email']);

        // لا نمرر remember=true عشان ما يكتب على remember_token
        $remember = false;

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // تأكد انه أدمن إذا عندك عمود is_admin
            if (Schema::hasColumn('users', 'is_admin')) {
                $user = Auth::user();
                if (!$user->is_admin) {
                    Auth::logout();
                    return back()->withErrors(['email' => 'هذا الحساب ليس أدمن.'])->onlyInput('email');
                }
            }

            return redirect()->route('admin.home');
        }

        return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
