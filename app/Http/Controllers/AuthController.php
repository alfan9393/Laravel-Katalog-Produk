<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function proses_login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = DB::table('users')
            ->where('email', $request->email)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'login'   => true,
                'user_id' => $user->id,
                'name'    => $user->name,
                'role'    => $user->role
            ]);

            return redirect('/foto');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function register()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:4'
        ]);

        $cek = DB::table('users')
            ->where('email', $request->email)
            ->first();

        if ($cek) {
            return back()->with('error', 'Email sudah digunakan');
        }

        DB::table('users')->insert([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user'
        ]);

        return redirect('/login')->with('success', 'Register berhasil');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}