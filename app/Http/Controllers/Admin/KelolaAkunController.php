<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class KelolaAkunController extends Controller
{
    // MENAMPILKAN DATA AKUN
    public function index()
    {
        $akun = DB::table('pengguna')
            ->select(
                'id',
                'nama',
                'nama_pengguna',
                'peran',
                'status'
            )
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.kelola-akun', compact('akun'));
    }

    // MENAMBAHKAN AKUN
    public function store(Request $request)
    {
        $request->merge(['form_mode' => 'tambah']);

        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:pengguna,nama_pengguna',
            'role' => 'required|in:admin,guru,siswa',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'role.required' => 'Jenis akun wajib dipilih.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
        ]);

        DB::table('pengguna')->insert([
            'nama' => $request->nama,
            'nama_pengguna' => $request->username,
            'kata_sandi' => Hash::make($request->password),
            'peran' => $request->role,
            'status' => 'aktif',
        ]);

        return redirect()
            ->route('admin.kelola-akun')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    // MEMPERBARUI DATA AKUN
    public function update(Request $request, $id)
    {
        $request->merge(['form_mode' => 'edit']);

        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('pengguna', 'nama_pengguna')->ignore($id),
            ],
            'role' => 'required|in:admin,guru,siswa',
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'role.required' => 'Jenis akun wajib dipilih.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
        ]);

        $akun = DB::table('pengguna')
            ->where('id', $id)
            ->first();

        if (!$akun) {
            return redirect()
                ->route('admin.kelola-akun')
                ->with('error', 'Akun tidak ditemukan.');
        }

        $updateData = [
            'nama' => $request->nama,
            'nama_pengguna' => $request->username,
            'peran' => $request->role,
        ];

        if ($request->filled('password')) {
            $updateData['kata_sandi'] = Hash::make($request->password);
        }

        DB::table('pengguna')
            ->where('id', $id)
            ->update($updateData);

        return redirect()
            ->route('admin.kelola-akun')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    // MENGHAPUS AKUN
    public function destroy($id)
    {
        $akun = DB::table('pengguna')
            ->where('id', $id)
            ->first();

        if (!$akun) {
            return redirect()
                ->route('admin.kelola-akun')
                ->with('error', 'Akun tidak ditemukan.');
        }

        DB::table('pengguna')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.kelola-akun')
            ->with('success', 'Akun berhasil dihapus.');
    }
}