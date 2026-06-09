<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{

    public function dashboard()
    {
        $admin = Auth::user();

        $statistics = [
            'total_users' => User::count(),
            'total_admins' => User::where('role','admin')->count(),
            'total_regular_users' => User::where('role','user')->count(),
        ];

        $users = User::with('creator')->get()->map(function($user){
            return [
                'id'=>$user->id,
                'name'=>$user->name,
                'email'=>$user->email,
                'role'=>$user->role,
                'created_by_name'=>$user->creator?->name,
                'profile_photo'=>$user->profile_photo,
            ];
        });

        return view('admin.dashboard', compact('admin','statistics','users'));
    }

    // Tambah Admin
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'username'=>'required|string|max:255|unique:users',
            'email'=>'required|email|max:255|unique:users',
            'password'=>'required|string|min:6',
            'phone'=>'nullable|string|max:20',
        ]);

        User::create([
            'name'=>$request->name,
            'username'=>$request->username,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'phone'=>$request->phone,
            'role'=>'admin',
            'created_by'=>Auth::id(),
        ]);

        return redirect()->route('admin.dashboard')->with('success','Admin baru berhasil ditambahkan!');
    }

    // Hapus user
    public function destroy(User $user)
    {
        if($user->id==Auth::id()){
            return back()->with('error','Tidak bisa menghapus diri sendiri!');
        }

        $user->delete();
        return back()->with('success','User berhasil dihapus!');
    }
}