<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class SessionsController extends Controller
{

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        //validate
        $validated = $request->validate([
            'email'=>['required', 'string', 'email' , 'max:100'],
            'password' => ['required',  Password::default()],
        ]);

        //attempt
        if (Auth::attempt($validated)) {
            $request->session()->regenerate();

            return redirect('ideas');
        };


        //redirect
        return back()->withErrors([
            'email'=>'wrong email',
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        Auth::logout();
        return redirect('ideas');

    }
}
