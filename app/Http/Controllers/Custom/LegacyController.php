<?php
namespace App\Http\Controllers\Custom;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LegacyController extends Controller
{
    // Example action:
    public function example(Request $request) {
        // TODO: Move your legacy PHP logic here.
        return view('example');
    }
}
