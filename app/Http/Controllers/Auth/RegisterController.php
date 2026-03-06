<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'login' => 'required|string|max:255',
            'password' => 'required|min:6|confirmed',
        ]);
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'login' => $validatedData['login'],
            'password' => bcrypt($validatedData['password']),
        ]);
        Auth::login($user);
        return redirect()->route('login')->with('success', 'Вы зарегистрировались');
    }
}
