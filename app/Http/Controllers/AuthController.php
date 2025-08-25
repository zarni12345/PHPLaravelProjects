<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
use Auth;

class AuthController extends Controller
{
    public function login()
    {
       // echo Hash::make(1234567890);
      //  die;
        return view('auth.login');
    }
    public function auth_login(Request $request){
       // dd($request->all());
      // $remember = !empty($request->remember)?true:false;
       if(Auth::attempt(['email'=>$request->email, 'password'=> $request->password, 'is_delete'=>0],true))
       {
           return redirect('panel/dashboard');
       }
       else
       {
           return redirect()->back()->with('error',"Please enter current email and password");
       }
    }
    public function forgot()
    {
        return view('auth.forgot');
    }
}
