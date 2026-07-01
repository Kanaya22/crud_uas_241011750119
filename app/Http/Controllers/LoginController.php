<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    public function index()
    {
        return view('auth.login');
    }


    public function login(Request $request)
    {

        $request->validate([
            'email'=>'required',
            'password'=>'required'
        ]);


        if(Auth::attempt([
            'email'=>$request->email,
            'password'=>$request->password
        ]))
        {

            return redirect('/dashboard');

        }


        return back()->with('error',
        'Email atau password salah');

    }



    public function logout()
    {

        Auth::logout();

        return redirect('/login');

    }

}