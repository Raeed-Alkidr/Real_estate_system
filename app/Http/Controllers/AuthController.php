<?php

namespace App\Http\Controllers;
use App\Models\AppUser;  
use App\Models\Profile;  
use Illuminate\Support\Facades\Hash;   
use Illuminate\Support\Facades\Auth; 
use Illuminate\Http\Request;

class AuthController extends Controller
{
    
    public function showRegister()
    {
        return view('auth.register');
    }

    
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:app_users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string',
            'role' => 'required|in:admin,owner,tenant'
        ]);

        $user = AppUser::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => $request->role
        ]);

        
        Profile::create([
            'user_id' => $user->id
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }

    
    public function showLogin()
    {
        return view('auth.login');
    }

    
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

       if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.'
        ]);
    }

    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
