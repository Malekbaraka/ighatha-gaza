<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(){
        $grades = Grade::orderBy('number')->get();
        return view('admin.dashboard', compact('grades'));
    }
}
