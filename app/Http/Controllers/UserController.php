<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // TAMPIL DATA USERS
    public function index()
    {
        $users = User::all();

        return view('admin.users', compact('users'));
    }

    // HALAMAN TAMBAH USER
    public function create()
    {
        return view('admin.create');
    }

    // SIMPAN USER
    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/admin/users');
    }

    // HALAMAN EDIT USER
    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.edit', compact('user'));
    }

    // UPDATE USER
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect('/admin/users');
    }

    // HAPUS USER
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect('/admin/users');
    }
}
