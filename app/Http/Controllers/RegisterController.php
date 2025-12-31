<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\UserRegisteration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function index(){
        return view('auth.register');
    }

    public function store(Request $request){
        $userVal=$request->validate([
            'name'=>['required' , 'string'],
            'email'=>['required' , 'email'],
            'password'=>['required' , 'confirmed' , 'min:8']
        ]);


        $user = User::create($userVal);

        $user->notify(new UserRegisteration($user));

        Auth::login($user);

       return redirect('/');
    }


}
