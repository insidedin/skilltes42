<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // menampilkan halaman user
    public function user()
    {
        $users = User::all();
        return view('user.user', compact('users'));
    }

    // menampilkan halaman create user
    public function create()
    {
        return view('user.create');
    }

    // menyimpan data user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('user')->with('message', 'Data User Berhasil Ditambahkan');
    }

    // menampilkan halaman edit user
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    // mengupdate data user
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            // password tidak wajib
        ]);
    
        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
    
        // update password hanya kalau diisi
        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }
    
        $user->save();
    
        return redirect()->route('user')->with('message', 'Data User Berhasil Diupdate');
    }
    

    // menghapus data user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('user')->with('message', 'Data User Berhasil Dihapus');
    }

}
