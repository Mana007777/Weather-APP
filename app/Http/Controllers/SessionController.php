<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function index(){
        return view('auth.login');
    }

 public function store(Request $request){
        $userValidate = request()->validate([
            'email'=>['required' , 'email' , 'string'],
            'password'=>['required' , 'min:8']
        ]);

        if(!Auth::attempt($userValidate)){
            throw ValidationException::withMessages([
                'email' =>'Those Credntials are incorrect'
            ]);

        }
        request()->session()->regenerate();

        return redirect('/');
    }

    public function destroy()
    {

        Auth::logout();

        return redirect('/');
        
    }
}

