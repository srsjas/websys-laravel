<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    private $users = [
       
        'admin@test.com' => 'password123',
        'demo@demo.com' => 'demo123',
        'john@example.com' => 'john123'

    ];

    private $usersDetails = [
        'admin@test.com' => ['name' => 'Admin User', 'role' => 'admin'],
        'demo@demo.com' => ['name' => 'Demo User', 'role' => 'User'],
        'john@example.com' => ['name' => 'John Doe', 'role' => 'Manager']
    ];

    public function showlogin()
    {
        if(Session::has('user')) {
            return redirection('/dashboard');
        }
        
        return view('login');
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        if(empty($email) || empty($password)) {
            return back()-> with('error', 'email and password are required');
        }
    }

    if (isset($this->users[$email]) && $this->users[$email] == $password){

        $userData = [
            'email' => $email,
            'name' => $this->usersDetails[$email]['name'],
            'role' => $this->usersDetails[$email]['role'],
            'login_time' => now()->format('Y-m-d H:i:s')

        ];

        Session::put('user', $userData);
        Session::put('is_login_in', true);

        return redirect('/dashboard')->with('success', 'login successful');

    }

    return back()->with('error', 'Invalid Email and Password')->withInput();


    public function dashboard()
    {
        if(!Session::has('user')) {
            return redirect('/login')->with('error', 'please login 1st');
        }
        return view ('dasboard');
    }

    public function logout()
    {
        Session::flush();
        return redirect('/login')->with('success', 'logged out successfully');
    }

    public function checkAuth()
    {
        return Session::has('user');
    }

    public function getCurrentUser()
    {
        return Session::get('user');
    }

}
