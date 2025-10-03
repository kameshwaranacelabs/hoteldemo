<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    
    public function notice()
    {
        return view('frontend.auth.verify-email');
    }

   
    public function verify(EmailVerificationRequest $request)
    {
       
        $request->fulfill();  
        return redirect()->intended('login')->with('verified', true);
    }

   
    public function resend(Request $request)
    {
    
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended('login');
        }

        $request->user()->sendEmailVerificationNotification();
        return back()->with('status', 'verification-link-sent');
    }
}
