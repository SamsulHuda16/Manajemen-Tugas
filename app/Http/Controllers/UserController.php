<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'Data User',
            'menuAdminUser' => 'active',
            'user'          => User::latest()->get(),
        );
        return view('admin/user/index', $data);
    }

    public function create()
    {
        $data = array(
            'title' => 'Tambah Data User',
            'menuAdminUser' => 'active',
        );
        return view('admin/user/create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'jabatan'  => 'required|in:Admin,Karyawan',
            'password' => 'required|min:4|same:password_confirmation',
        ], [
            'nama.required'     => 'Nama tidak boleh kosong',
            'email.required'    => 'Email tidak boleh kosong',
            'email.unique'      => 'Email sudah terdaftar',
            'jabatan.required'  => 'Pilih jabatan pengguna',
            'password.required' => 'Password tidak boleh kosong',
            'password.same'     => 'Konfirmasi password tidak cocok',
        ]);

        User::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'jabatan'  => $request->jabatan,
            'password' => Hash::make($request->password),
            'is_tugas' => false,
        ]);

        return redirect()->route('user')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $data = array(
            'title' => 'Edit Data User',
            'menuAdminUser' => 'active',
            'user' => $user,
        );
        return view('admin/user/edit', $data);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
            'jabatan'  => 'required|in:Admin,Karyawan',
            'password' => 'nullable|min:4|same:password_confirmation',
        ], [
            'nama.required'    => 'Nama tidak boleh kosong',
            'email.required'   => 'Email tidak boleh kosong',
            'email.unique'     => 'Email sudah digunakan user lain',
            'jabatan.required' => 'Pilih jabatan pengguna',
            'password.same'    => 'Konfirmasi password tidak cocok',
        ]);

        $updateData = [
            'nama'    => $request->nama,
            'email'   => $request->email,
            'jabatan' => $request->jabatan,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('user')->with('success', 'Data user berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user')->with('success', 'User berhasil dihapus');
    }
}
