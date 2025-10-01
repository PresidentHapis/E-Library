<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        $title = 'Login';
        return view('auth.login', compact('title'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);
        $data = [
            'email' => $request->email,
            'password' => $request->password,
        ];
        if(Auth::attempt($data)) {
            $request->session()->regenerate();
            if(Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang, Admin!');
            } else {
                return redirect()->route('user.dashboard')->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
            }
        }
        return redirect()->back()->with('error', 'Email atau password salah.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('success', 'Anda telah berhasil logout.');
    }

    public function profile()
    {
        $title = 'Profile';

        return view('auth.profile', compact('title'));
    }

    public function edit()
    {
        $title = 'Edit Profile';
        
        return view('auth.edit', compact('title'));
    }

    public function update(Request $request)
    {
        $user = \App\Models\User::find(Auth::id());

        $request->validate([
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|unique:users,email,'. Auth::id(),
            'password' => 'nullable|min:6|confirmed',
            ]);
        
        $user->name = $request->name;
        $user->email = $request->email;

        if($request->password)
        {
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return redirect()->route('user.profile')->with('success', 'Profile berhasil diupdate.');
        
    }
}
