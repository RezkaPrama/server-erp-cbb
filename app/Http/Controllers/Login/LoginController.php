<?php

namespace App\Http\Controllers\Login;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function index()
    {
      return view('auth.login');  
    }

    public function form()
    {
        return view('auth.forgot-password');
    }

    public function login(Request $request)
    {
        Session::flash('username', $request->username);

        $request->validate([
            'username' => 'required|string|exists:users,username',
            'password' => 'required|string'
        ], [
            'username.required' => 'Username Wajib Diisi',
            'password.required' => 'Password Wajib Diisi',
            'username.exists' => 'Username tidak ditemukan di database',
        ]);
    
        $credentials = [
            'username' => $request->username,
            'password' => $request->password
        ];
    
        if (Auth::attempt($credentials)) {
            return redirect()->intended('/admin/dashboard')->with('success', Auth::user()->name . ' Berhasil Login');
        }
    
        return back()->withErrors([
            'password' => 'Username dan Password yang dimasukkan tidak valid'
        ]);

    }

    public function lupa(Request $request)
	{
	$request->validate([
	'username' => 'required|username|exists:users,username',
	'password_baru' => 'required',
	],[
	'username.required'=>'Username Wajib Diisi',
	'password_baru.required' => 'Password Baru Wajib Diisi',
	'password_baru.confirmed' => 'Konfirmasi Password Tidak Cocok dengan Password Baru',
	]);

	$user = User::where('username', $request->username)->first();

	$user->password = Hash::make($request->password_baru);
	$user->save();

	return redirect('/')->with('success', 'Password Anda Berhasil Diubah');
	}


    public function updatePassword(Request $request)
    {
        //Validasi input form
        $request->validate([
            'current_password'=>'required',
            'new_password'=>'required|confirmed',
            'new_password_confirmation'=>'required'
        ]);
        
        $user = Auth::user();

        if(!Hash::check($request->current_password, $user->password)){
            return back()->withErrors(['current_password'=>'Password Saat Ini Tidak Sesuai!']);
        }

        //Update password user
        $user->password = Hash::make($request->new_password);
        $user = User::create($user);

        return redirect('/')->with('success', 'Password berhasil diubah!');

    }

    public function logout()
    {
        Auth::logout();
        return redirect('/')->with('success','Anda Berhasil Logout');
    }
}
