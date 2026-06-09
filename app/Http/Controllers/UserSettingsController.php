<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserSettingsController extends Controller
{
    public function index()
    {
        // Ambil user yang sedang login
        $user = auth()->user();

        // Kirim data ke Blade
        return view('user.settings', [
            'userName' => $user->name,
            'username' => $user->username,
            'userEmail' => $user->email,
        ]);
    }


     // Logout user
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login'); // arahkan ke halaman login
    }
}