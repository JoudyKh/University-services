<?php

namespace App\Http\Controllers;


use App\Constants\Constants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|regex:/[a-z]/|regex:/[A-Z]/|regex:/[0-9]/|min:8'
        ]);
        $user = User::with('role')->where('username', $request->username)->first();

        if (!$user || !$user->role->name == Constants::ADMIN_ROLE) {
            $error =  __('messages.forbidden');
            return back()->withErrors(['username' =>$error]);        }
        if (!Hash::check($request->password, $user->password)) {
            $error =  __('messages.password');
            return back()->withErrors(['password'=> $error]);
        }

        Auth::login($user);
        return redirect()->route('faculty-members.index');
    }

    public function logout()
    {
        Auth::guard('web')->logout();
        return redirect('/');
    }

}
