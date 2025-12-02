<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email:rfc,dns',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)
            ->where('status', true)
            ->first();                  // buat ngecek email user ada atau tidak di database

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email not found'
            ]);
        }

        if (!Auth::attempt([             // ini klo gagal login arahin kembali ke halaman login
            'email' => $request->email,
            'password' => $request->password
        ])) {
            return back()->withErrors([
                'password' => 'Incorrect Password'
            ]);
        } 
        // if (Auth::user()->role == 'customer') {
        //     // Ganti 'customer.dashboard' sesuai nama route untuk halaman customer kamu
        //     return view('layouts.customer');
        // }

        // Default redirect (untuk admin/kasir)
        
        return redirect()->route('dashboard');      // ini klo berhasil arahin ke dashboard
        // $user = array(
        //     'email' => $request->email,
        //     'password' => $request->password
        // );

        // if(Auth::attempt($user)){
        //     return 'welcome ' . Auth::user()->name;
        // } else {
        //     return back()->withErrors([
        //         'password' => 'Incorrect Password'
        //     ]);
        // }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Logout successfully');
    }
}
