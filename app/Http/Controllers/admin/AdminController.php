<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function doLogin(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
        $input = request()->only(['username', 'password']);
        if (auth()->guard('admin')->attempt($input, $request->has('remember_me'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        } else {
            return "invalid credentials";
        }
    }

    public function logout()
    {
        auth()->guard('admin')->logout();
        session()->invalidate();

        session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
