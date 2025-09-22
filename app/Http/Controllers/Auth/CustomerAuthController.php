<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use Hash;

class CustomerAuthController extends Controller
{
     public function showLogin(){ return view('customer.login'); }
    public function showRegister(){ return view('customer.register'); }

    public function login(Request $req){
        $req->validate(['email'=>'required|email','password'=>'required']);
        if (Auth::guard('customer')->attempt($req->only('email','password'), $req->filled('remember'))) {
            return redirect()->route('products.index');
        }
        return back()->withErrors(['email'=>'Invalid credentials']);
    }

    public function register(Request $req){
        $req->validate(['name'=>'required','email'=>'required|email|unique:customers','password'=>'required|confirmed|min:6']);
        Customer::create(['name'=>$req->name,'email'=>$req->email,'password'=>Hash::make($req->password)]);
        return redirect()->route('customer.login')->with('success','Registered');
    }

    public function logout(){ Auth::guard('customer')->logout(); return redirect()->route('customer.login'); }

}
