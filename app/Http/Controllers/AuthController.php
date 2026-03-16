<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{

    // Show Login Page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle Login (Allow any email/password)
    public function login(Request $request)
    {
        // create a session so user is considered logged in
        session(['logged_in' => true]);

        return redirect('/dashboard');
    }

    // Logout
    public function logout()
    {
        session()->forget('logged_in');

        return redirect('/login');
    }

}