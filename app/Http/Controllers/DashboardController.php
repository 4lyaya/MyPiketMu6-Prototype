<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard sesuai role user.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return view('dashboard.admin', compact('user'));
        } elseif ($user->role === 'guru') {
            return view('dashboard.guru', compact('user'));
        }

        // fallback jika ada role lain
        abort(403, 'Anda tidak memiliki akses ke dashboard ini.');
    }
}
