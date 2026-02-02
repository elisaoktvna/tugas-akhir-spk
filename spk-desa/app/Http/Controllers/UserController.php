<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function formLogin() {
        return view('login');
    }

    public function login() {

    }

    public function formRegister() {
        return view('register');
    }

    public function register(Request $request) {
        // dd($request->all());
        $request->validate([
        'nama_lengkap' => 'required|string|max:255',
        'username' => 'required|string|unique:users,username',
        'password' => 'required|string|min:6',
        'alamat' => 'required',
    ]);

    User::create([
        'nama_lengkap' => $request->nama_lengkap,
        'username' => $request->username,
        'password' => Hash::make($request->password),
        'alamat' => $request->alamat,
        'role' => 'verifikator', //saya buat default
    ]);

    return redirect('login')->with('success', 'Akun berhasil dibuat! Silahkan login');

    }
}
