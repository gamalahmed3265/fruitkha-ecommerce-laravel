<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->user_type === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('dashboard');
    }
}

