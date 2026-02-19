<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;

class DashboardController extends Controller
{
    public function home()
    {
        $pendingCount   = Beneficiary::where('status', 'pending')->count();
        $acceptedCount  = Beneficiary::where('status', 'accepted')->count();
        $rejectedCount  = Beneficiary::where('status', 'rejected')->count();
        $totalCount     = Beneficiary::count();

        $recentPending  = Beneficiary::where('status', 'pending')->latest()->take(5)->get();
        $recentAccepted = Beneficiary::where('status', 'accepted')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'pendingCount',
            'acceptedCount',
            'rejectedCount',
            'totalCount',
            'recentPending',
            'recentAccepted'
        ));
    }
}
