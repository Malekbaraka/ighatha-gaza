<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Registration;

class AuthController extends Controller {
    public function showLogin() { return view('admin.login'); }
    public function setupAdminForm() { return view('admin.setup_admin'); }

    public function setupAdminSubmit(Request $r) {
        $email = $r->input('email');
        $password = $r->input('password');
        if (!$email || !$password) return back()->withErrors('Email and password required');
        if (User::where('email',$email)->exists()) return back()->withErrors('Email already exists');
        User::create([
            'email'=>$email,
            'password_hash'=>password_hash($password, PASSWORD_BCRYPT),
            'is_admin'=>true
        ]);
        return redirect()->route('admin.login.form');
    }

    public function login(Request $r) {
        $email = $r->input('email');
        $pass = $r->input('password');
        $user = User::where('email',$email)->first();
        if (!$user || !$user->is_admin || !password_verify($pass, $user->password_hash)) {
            return back()->withErrors('Invalid credentials');
        }
        $r->session()->put('admin_email', $user->email);
        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $r) {
        $r->session()->forget('admin_email');
        return redirect()->route('admin.login.form');
    }

    public function dashboard() {
        $counts = [
            'submitted'=>Registration::where('status','submitted')->count(),
            'approved'=>Registration::where('status','approved')->count(),
            'rejected'=>Registration::where('status','rejected')->count(),
        ];
        return view('admin.dashboard', compact('counts'));
    }
}
