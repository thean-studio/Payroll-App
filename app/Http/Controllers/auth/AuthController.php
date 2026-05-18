<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;    

class AuthController extends Controller
{
    //

    public function login(){
        if(Auth::check()){
            if(Auth::user()->role == 'admin'){
                return redirect('/admin')->with('message', 'Successfully Logged in as Admin!'); 
            }elseif(Auth::user()->role == 'user'){
                return redirect('/user')->with('message', 'Successfully Logged in as User!'); 
            }
        }else{
            return redirect()->route('login')->with('message', 'Failed to log in!');
        }
    }

    public function actionLogin(Request $request) 
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Update your AuthController.php login method redirect
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // STRICT ROLE CHECK
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin'); // Force Admin to Dashboard
            }
            
            return redirect()->intended('/user'); // Force User to Attendance
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(){
        Auth::logout();
        return redirect('/')->with('message', 'Successfully Logged out!');
    }
}
