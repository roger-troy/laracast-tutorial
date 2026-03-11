<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request )
    {
        //dd(request()->all());
        //return view('auth.register');

        //validate
        $request->validate([
            'name'=>['required', 'string', 'max:100'],
            'email'=>['required', 'string', 'email' ,'unique:users', 'max:100'],
            'password' => ['required',  Password::default()],

        ]);

        //create user

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), //Need to has passwords

        ]);

        //log in
        Auth::login($user);

        //redirect home
        return redirect('ideas');
    }
}
