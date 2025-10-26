<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showloginform(){
        return view("auth.login");
    }
    public function login(Request $request){
        $credentials = $request->validate([
            'email' => "required|email" ,
            'password' => "required|string|min:8|max:100"
        ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route("categories.index");
        }
        return back()->withErrors(["message" => "invalid email or password"]);
    }
      public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("login");
    }


     public function profile()
{
    $user = auth()->user();
    return view('auth.profile', compact('user'));
}

public function updateProfile(Request $request)
{
    $user = auth()->user();
    
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|unique:users,email,'.$user->id,
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'password' => 'nullable|string|min:8|confirmed'
    ]);

    $data = $request->only('name', 'email');

     if ($request->hasFile('avatar')) {
        if ($user->avatar && file_exists(public_path('images/users/' . $user->avatar))) {
            unlink(public_path('images/users/' . $user->avatar));
        }
        $image = $request->file('avatar');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images/users'), $imageName);
        $data['avatar'] = $imageName;
    }

    if ($request->password) {
        $data['password'] = Hash::make($request->password);
    }
    $user->update($data);
    return redirect()->route('profile');
}
}
