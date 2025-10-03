<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\registerFormRequest;
use App\Http\Requests\loginFormRequest;


class AuthController extends Controller
{
    public function showLoginForm() {
        return view('frontend.auth.login');
    }


    public function login(loginFormRequest $request) {
        

        if(Auth::attempt($request->only('email', 'password'))) {
            return redirect()->intended('/');
        }
       

        return back()->withErrors(['email' => 'Invalid credentials']);
    }



    public function Register() {
        return view('frontend.auth.register');
    }


    public function registerForm(registerFormRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        
        Auth::login($user);

        
        $user->sendEmailVerificationNotification();

        
        return redirect()->route('verification.notice')
                         ->with('success', 'Account created! Please verify your email.');
    }

}
