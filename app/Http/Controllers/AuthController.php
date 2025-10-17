<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username tidak boleh kosong.',
            'password.required' => 'Password tidak boleh kosong.'
        ]);

        $localUser = [
            'username' => 'fahmi',
            'password' => '123' 
        ];

        if ($request->username == $localUser['username'] && $request->password == $localUser['password']) {
            
            return redirect()->route('dashboard')->with('username', $request->username);

        }

        return redirect()->back()->with('error', 'Username atau password salah!')->withInput();
    }

    public function showDashboard()
    {
  
        if (!session('username')) {
          
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }

        return view('dashboard');
    }
}