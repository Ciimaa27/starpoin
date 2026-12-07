
@extends('layouts.app')

@section('title', 'Tambah Akun | StarPoin')
@section('page-title', 'Tambah Akun')
@section('page-subtitle', 'Kelola akun pengguna StarPoin')

@section('content')

<div class="akun-create-page">

    <div class="akun-create-header">
        <div>
            <h2>Tambah Akun Baru</h2>
            <p>Isi informasi berikut untuk membuat akun pengguna.</p>
        </div>
    </div>

    <form id="formTambahAkun">

        <div class="akun-create-card">

            <div class="akun-section-title">
                <i class="fa-solid fa-user-circle"></i>
                <span>Informasi Pengguna</span>
            </div>

            <div class="akun-form-grid">

                <div class="akun-field">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama"
                        placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="akun-field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                        placeholder="Masukkan username" required>
                </div>

                <div class="akun-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                        placeholder="Masukkan alamat email" required>
                </div>

            </div>

            <div class="akun-section-title role-section-title">
                <i class="fa-solid fa-users"></i>
                <span>Pilih Jenis Akun</span>
            </div>

            <div class="role-choice">

                <label class="role-option">
                    <input type="radio" name="role" value="admin" required>
                    <span class="role-option-content">
                        <i class="fa-solid fa-user-shield"></i>
                        <strong>Admin</strong>
                        <small>Pengelola sistem</small>
                    </span>
                </label>

                <label class="role-option">
                    <input type="radio" name="role" value="guru">
                    <span class="role-option-content">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        <strong>Guru</strong>
                        <small>Pengguna guru</small>
                    </span>
                </label>

                <label class="role-option">
                    <input type="radio" name="role" value="siswa">
                    <span class="role-option-content">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <strong>Siswa</strong>
                        <small>Pengguna siswa</small>
                    </span>
                </label>

            </div>

            <div class="akun-section-title password-section-title">
                <i class="fa-solid fa-lock"></i>
                <span>Atur Kata Sandi</span>
            </div>

            <div class="akun-form-grid">

                <div class="akun-field">
                    <label for="password">Kata Sandi</label>
                    <div class="akun-password">
                        <input type="password" id="password" name="password"
                            placeholder="Masukkan kata sandi" required>
                        <button type="button" class="akun-toggle-password"
                            data-target="password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="akun-field">
                    <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                    <div class="akun-password">
                        <input type="password" id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi" required>
                        <button type="button" class="akun-toggle-password"
                            data-target="password_confirmation">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

            </div>

            <div class="akun-form-footer">
                <a href="{{ url('/admin/kelola-akun') }}" class="akun-btn-cancel">
                    Batal
                </a>

                <button type="submit" class="akun-btn-save">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Akun
                </button>
            </div>

            <p id="akunFormMessage" class="akun-form-message" aria-live="polite"></p>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.akun-toggle-password').forEach(function(button) {
        button.addEventListener('click', function() {
            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');

            input.type = input.type === 'password' ? 'text' : 'password';

            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    });

    document.getElementById('formTambahAkun').addEventListener('submit', function(event) {
        event.preventDefault();

        const password = document.getElementById('password').value;
        const confirmation = document.getElementById('password_confirmation').value;
        const message = document.getElementById('akunFormMessage');

        if (password !== confirmation) {
            message.textContent = 'Konfirmasi kata sandi tidak sesuai.';
            message.className = 'akun-form-message error';
            return;
        }

        message.textContent = 'Formulir sudah lengkap. Penyimpanan database belum dihubungkan.';
        message.className = 'akun-form-message success';
    });

});
</script>
@endpush
