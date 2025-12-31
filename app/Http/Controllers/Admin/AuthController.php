<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\{User};

class AuthController extends Controller
{

    public function index()
    {
        return view('admin.login');
    }

    public function logincheck(Request $request)
    {

        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard');
        }
        return redirect()->route('login')->with('danger', 'Invalid Credentials');
    }

    public function dashboard()
    {
        // $user = User::where('role', 'user')->count();
        // $tipster = User::where('role', 'tipster')->count();

        $user = User::where('is_tipster_active', '0')->count();
        $tipster = User::where('is_tipster_active', '1')->count();
        return view('admin.dashboard', compact('user', 'tipster'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
