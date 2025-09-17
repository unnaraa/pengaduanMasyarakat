<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
     
    function redirectTo(){
        if(Auth::user()->role == '1'){
            return route('index.home');
        }elseif(Auth::user()->role == '2'){
            return route('index.user.home');
        }
        return '/login';
    }
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
    
    protected function validateLogin(Request $request){
        $message = [
            'email.required' => 'Masukkan Email Anda !',
            'password.required' => 'Masukkan Password Anda !',
        ];
        $request->validate([
            'email' =>'required|email',
            'password' => 'required',
        ], $message);
    }
}

//     public function username(){
//         return 'username';
//     }
//     protected function validateLogin(Request $request){
//         $message = [
//             'email.required' => 'Masukkan Email Anda !',
//             'passwoord.required' => 'Masukkan Password Anda !',
//         ];
//         $request->validate([
//              $this->username() => 'required',
//             'email' =>'required|email',
//             'password' => 'required',
//         ], $message);
//     }
// }

