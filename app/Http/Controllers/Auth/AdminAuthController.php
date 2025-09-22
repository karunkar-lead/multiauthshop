<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Hash;

class AdminAuthController extends Controller
{
    public function showLogin(){ return view('admin.login'); }
    public function dashboard(){ return view('admin.dashboard'); }
    public function showRegister(){ return view('admin.register'); }

    public function login(Request $req){
        $req->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if (Auth::guard('admin')->attempt($req->only('email','password'), $req->filled('remember'))) {
            return redirect()->route('admin.dashboard');
        }
        
        return back()->withErrors(['email'=>'Invalid credentials']);
    }

    public function register(Request $req){
        $req->validate([
            'name'=>'required',
            'email'=>'required|email|unique:admins',
            'password'=>'required|confirmed|min:6'
        ]);

        Admin::create(['name'=>$req->name,'email'=>$req->email,'password'=>Hash::make($req->password)]);

        return redirect()->route('admin.login')->with('success','Your Registered successfully.');
    }

    public function logout(){ 
        Auth::guard('admin')->logout(); 
        return redirect()->route('admin.login'); 
    }

}
