<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        // LOGIN SEDERHANA

        if ($email == "admin@gmail.com" && $password == "12345") {

            session([
                'login' => true
            ]);

            return redirect('/dashboard');
        }

        return redirect('/login')
            ->with('error', 'Email atau Password salah');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}
