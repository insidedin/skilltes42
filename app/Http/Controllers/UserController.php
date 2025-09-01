<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function user()
    {
        $users = User::all();
        return view('user.user', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store (Request $request)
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

    public function edit($id)
    {
        $users = User::findOrFail($id);
        return view('user.edit', compact('users'));
    }

    public function update(Requset $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required'
        ]);

        $users = User::findOrFail($id);
        $users->name = $request->name;
        $users->email = $request->email;
        
        //fungsi untuk memeriksa password
        if ($request->password){
            $users->password = Hash::make($request->password);
        }
        $users->save();
        return redirect()->route('user')->with ("message', Data User Berhasil Diupdate");

    }
}
