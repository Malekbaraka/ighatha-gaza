<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Grade};

class AuthPinController extends Controller
{
    public function showRegister(){
        $grades = Grade::orderBy('number')->get();
        return view('auth.register', compact('grades'));
    }
    public function register(Request $req){
        $data = $req->validate([
            'full_name'=>'required|string|max:255',
            'id_number'=>'required|string|max:50|unique:users,id_number',
            'grade_id'=>'required|exists:grades,id',
            'pin'=>'required|digits:4',
            'stream'=>'nullable|string|max:50'
        ]);
        $user = User::create([
            'full_name'=>$data['full_name'],
            'name'=>explode(' ', $data['full_name'])[0] ?? $data['full_name'],
            'id_number'=>$data['id_number'],
            'grade_id'=>$data['grade_id'],
            'stream'=>$data['stream'] ?? null,
            'pin_hash'=> Hash::make($data['pin']),
            'is_admin'=> false,
        ]);
        auth()->login($user);
        return redirect('/my')->with('ok','تم التسجيل بنجاح.');
    }
    public function showLogin(){ return view('auth.login_pin'); }
    public function login(Request $req){
        $data=$req->validate(['id_number'=>'required','pin'=>'required|digits:4']);
        $user = User::where('id_number',$data['id_number'])->first();
        if(!$user || !\Illuminate\Support\Facades\Hash::check($data['pin'],$user->pin_hash)){
            // لو كان مسجل مسبقًا بنفس الهوية، نحوله لتسجيل الدخول
            $maybe = User::where('id_number',$data['id_number'])->first();
            if($maybe) return back()->with('error','PIN غير صحيح.')->withInput();
            return redirect('/register')->with('error','الهوية غير موجودة، يرجى التسجيل.');
        }
        auth()->login($user);
        return $user->is_admin ? redirect('/admin') : redirect('/my');
    }
    public function logout(){ auth()->logout(); return redirect('/login-pin'); }
}
