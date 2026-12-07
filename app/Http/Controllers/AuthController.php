<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $inputUsername = trim($credentials['username']);
        $inputPassword = $credentials['password'];
        $remember = $request->boolean('remember');

        $akun = $this->cariAkun($inputUsername);

        if (!$akun || !$this->verifikasiPassword($inputPassword, (string) ($akun->password_hash ?? ''))) {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors([
                    'username' => 'Username atau password tidak sesuai.',
                ]);
        }

        // Jika password di DB masih plain text, perbarui otomatis menjadi bcrypt hash
        if (!empty($akun->sumber_tabel) && !empty($akun->password_col) && !$this->isHashedPassword((string) $akun->password_hash)) {
            DB::table($akun->sumber_tabel)
                ->where('id', $akun->id)
                ->update([
                    $akun->password_col => Hash::make($inputPassword),
                ]);
        }

        $request->session()->regenerate();
        $request->session()->put([
            'auth_user_id' => $akun->id,
            'auth_siswa_id' => $akun->siswa_id ?? null,
            'auth_table' => $akun->sumber_tabel,
            'auth_username' => $akun->username,
            'auth_nama' => $akun->nama,
            'auth_role' => $akun->role,
            'auth_remember' => $remember,
        ]);

        return redirect()->intended($this->tujuanRedirect($akun->role));
    }

    public function showForgotPasswordForm()
    {
        return view('lupa-sandi');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'nama_akun' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nama_akun.required' => 'Nama akun wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $namaAkun = trim($request->input('nama_akun'));
        $passwordBaru = $request->input('password');

        foreach (['pengguna', 'users'] as $tabel) {
            if (!Schema::hasTable($tabel)) {
                continue;
            }

            $passwordCol = $this->cariKolom($tabel, ['kata_sandi', 'password', 'kata_sandi_hash', 'password_hash']);
            if (!$passwordCol) {
                continue;
            }

            $query = DB::table($tabel)->where(function ($q) use ($tabel, $namaAkun) {
                $first = true;
                foreach (['nama_pengguna', 'username', 'nama', 'nama_lengkap', 'name', 'email'] as $col) {
                    if (Schema::hasColumn($tabel, $col)) {
                        if ($first) {
                            $q->where($col, $namaAkun);
                            $first = false;
                        } else {
                            $q->orWhere($col, $namaAkun);
                        }
                    }
                }
            });

            $akun = $query->first();

            if ($akun) {
                $updateData = [
                    $passwordCol => Hash::make($passwordBaru),
                ];

                if (Schema::hasColumn($tabel, 'diperbarui_pada')) {
                    $updateData['diperbarui_pada'] = now();
                } elseif (Schema::hasColumn($tabel, 'updated_at')) {
                    $updateData['updated_at'] = now();
                }

                DB::table($tabel)
                    ->where('id', $akun->id)
                    ->update($updateData);

                return redirect('/login')->with('success', 'Kata sandi berhasil diubah. Silakan masuk.');
            }
        }

        return back()
            ->withInput($request->only('nama_akun'))
            ->withErrors([
                'nama_akun' => 'Nama akun tidak ditemukan.',
            ]);
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'auth_user_id',
            'auth_siswa_id',
            'auth_table',
            'auth_username',
            'auth_nama',
            'auth_role',
            'auth_remember',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    private function cariAkun(string $username): ?object
    {
        $kandidatTabel = ['pengguna', 'users'];

        foreach ($kandidatTabel as $tabel) {
            if (!Schema::hasTable($tabel)) {
                continue;
            }

            $usernameCol = $this->cariKolom($tabel, ['nama_pengguna', 'username', 'email', 'nis', 'nisn']);
            $passwordCol = $this->cariKolom($tabel, ['kata_sandi', 'password', 'kata_sandi_hash', 'password_hash']);

            if (!$usernameCol || !$passwordCol) {
                continue;
            }

            $query = DB::table($tabel)->where($usernameCol, $username);

            if (Schema::hasColumn($tabel, 'status')) {
                $query->where('status', 'aktif');
            } elseif (Schema::hasColumn($tabel, 'status_aktif')) {
                $query->where('status_aktif', 1);
            } elseif (Schema::hasColumn($tabel, 'aktif')) {
                $query->where('aktif', 1);
            }

            $user = $query->first();

            if ($user) {
                $namaCol = $this->cariKolom($tabel, ['nama', 'nama_lengkap', 'name']);
                $roleCol = $this->cariKolom($tabel, ['peran', 'role', 'level', 'hak_akses']);
                $siswaId = Schema::hasColumn($tabel, 'siswa_id') ? ($user->siswa_id ?? null) : null;

                return (object) [
                    'id' => $user->id,
                    'siswa_id' => $siswaId,
                    'sumber_tabel' => $tabel,
                    'password_col' => $passwordCol,
                    'username' => $user->{$usernameCol} ?? $username,
                    'nama' => $namaCol ? ($user->{$namaCol} ?? $username) : $username,
                    'password_hash' => $user->{$passwordCol} ?? '',
                    'role' => strtolower(trim((string) ($roleCol ? ($user->{$roleCol} ?? 'siswa') : 'siswa'))),
                ];
            }
        }

        return null;
    }

    private function cariKolom(string $tabel, array $kandidat): ?string
    {
        foreach ($kandidat as $kolom) {
            if (Schema::hasColumn($tabel, $kolom)) {
                return $kolom;
            }
        }

        return null;
    }

    private function isHashedPassword(string $password): bool
    {
        return str_starts_with($password, '$2y$')
            || str_starts_with($password, '$2a$')
            || str_starts_with($password, '$2b$')
            || str_starts_with($password, '$argon2');
    }

    private function verifikasiPassword(string $plainPassword, string $storedPassword): bool
    {
        if ($storedPassword === '') {
            return false;
        }

        if ($this->isHashedPassword($storedPassword)) {
            return Hash::check($plainPassword, $storedPassword);
        }

        return hash_equals($storedPassword, $plainPassword);
    }

    private function tujuanRedirect(string $role): string
    {
        if (in_array($role, ['admin', 'administrator', 'superadmin'], true)) {
            return '/admin/dashboard';
        }

        if (in_array($role, ['guru', 'walas', 'wali_kelas', 'kesiswaan'], true)) {
            return '/guru/dashboard';
        }

        if ($role === 'siswa') {
            return '/siswa/dashboard';
        }

        return '/user';
    }
}