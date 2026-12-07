@extends('layouts.app')

@section('title', 'Kelola Akun | StarPoin')
@section('page-title', 'Kelola Akun')
@section('page-subtitle', 'Kelola akun Admin, Guru, dan Siswa')

@section('content')

<div class="account-wrapper">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="account-header">
        <div>
            <h2>Daftar Akun</h2>
            <p>Kelola akun Admin, Guru, dan Siswa.</p>
        </div>

        <button type="button" class="btn-tambah-akun" id="btnTambahAkun">
            <i class="fa-solid fa-plus"></i>
            Tambah Akun
        </button>
    </div>

    <!-- FILTER DAN PENCARIAN -->
    <div class="account-filter-card">
        <div class="account-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchAccount"
                placeholder="Cari nama atau username akun...">
        </div>

        <div class="account-role-filter">
            <i class="fa-solid fa-filter"></i>
            <select id="filterPeran" aria-label="Filter peran akun">
                <option value="">Semua Peran</option>
                <option value="admin">Admin</option>
                <option value="guru">Guru</option>
                <option value="siswa">Siswa</option>
            </select>
        </div>

        <button type="button" class="account-btn-search" id="btnCariAkun">
            <i class="fa-solid fa-magnifying-glass"></i>
            Cari
        </button>

        <button type="button" class="account-btn-reset" id="btnResetAkun">
            Reset Filter
        </button>
    </div>

    <div class="account-table-card">

        <div class="account-table-wrapper">
            <table class="account-table" id="accountTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Peran</th>
                        <th class="action-column">Aksi</th>
                    </tr>
                </thead>

                <tbody id="accountTableBody">

                    @forelse ($akun as $item)
                        @php
                            $roleKey = strtolower((string) $item->peran);
                            $roleInfo = [
                                'admin' => [
                                    'label' => 'Admin',
                                    'badge' => 'role-admin',
                                    'avatar' => 'admin-avatar',
                                    'icon' => 'fa-user-shield'
                                ],
                                'guru' => [
                                    'label' => 'Guru',
                                    'badge' => 'role-guru',
                                    'avatar' => 'guru-avatar',
                                    'icon' => 'fa-chalkboard-user'
                                ],
                                'siswa' => [
                                    'label' => 'Siswa',
                                    'badge' => 'role-siswa',
                                    'avatar' => 'siswa-avatar',
                                    'icon' => 'fa-graduation-cap'
                                ],
                            ];

                            $role = $roleInfo[$roleKey] ?? [
                                'label' => ucfirst((string) $item->peran),
                                'badge' => '',
                                'avatar' => '',
                                'icon' => 'fa-user'
                            ];
                        @endphp

                        <tr data-account="true" data-role="{{ $roleKey }}">
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="account-name">
                                    <div class="account-avatar {{ $role['avatar'] }}">
                                        <i class="fa-solid {{ $role['icon'] }}"></i>
                                    </div>

                                    <span>{{ $item->nama }}</span>
                                </div>
                            </td>

                            <td>{{ $item->nama_pengguna }}</td>

                            <td>
                                <span class="role-badge {{ $role['badge'] }}">
                                    {{ $role['label'] }}
                                </span>
                            </td>

                            <td>
                                <div class="account-actions">

                                    <button type="button"
                                            class="btn-edit"
                                            data-id="{{ $item->id }}"
                                            data-nama="{{ $item->nama }}"
                                            data-username="{{ $item->nama_pengguna }}"
                                            data-role="{{ $roleKey }}"
                                            data-update-url="{{ \Illuminate\Support\Facades\Route::has('admin.kelola-akun.update') ? route('admin.kelola-akun.update', $item->id) : url('/admin/kelola-akun/' . $item->id) }}"
                                            onclick="editAkun(this)"
                                            title="Edit akun">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    <button type="button"
                                            class="btn-delete"
                                            data-id="{{ $item->id }}"
                                            data-nama="{{ $item->nama }}"
                                            data-username="{{ $item->nama_pengguna }}"
                                            data-role="{{ $role['label'] }}"
                                            data-delete-url="{{ route('admin.kelola-akun.destroy', $item->id) }}"
                                            onclick="hapusAkun(this)"
                                            title="Hapus akun">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr id="emptyDatabaseRow">
                            <td colspan="5" style="text-align:center;">
                                Belum ada data akun.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

            <div class="account-empty" id="accountEmpty" style="display:none;">
                <i class="fa-solid fa-folder-open"></i>
                <p>Akun yang kamu cari tidak ditemukan.</p>
            </div>
        </div>

        <div class="account-table-footer">
            <span id="accountCount">Menampilkan {{ $akun->count() }} akun</span>

            <div class="account-pagination" id="accountPagination">
                <button type="button" id="btnPrevPage" class="pagination-arrow">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div class="pagination-numbers" id="paginationNumbers"></div>

                <button type="button" id="btnNextPage" class="pagination-arrow">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </div>

    </div>
</div>

<!-- POP-UP TAMBAH AKUN -->
<div class="account-modal-overlay" id="modalTambahAkun">
    <div class="account-modal">

        <div class="account-modal-header">
            <div class="account-modal-heading">
                <div class="account-modal-icon">
                    <i class="fa-solid fa-user-plus"></i>
                </div>

                <div>
                    <h3>Tambah Akun Baru</h3>
                    <p>Lengkapi informasi akun pengguna.</p>
                </div>
            </div>

            <button type="button" class="account-modal-close" id="btnTutupModal" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="account-modal-divider"></div>

        <form id="formTambahAkun"
                action="{{ route('admin.kelola-akun.store') }}"
                method="POST">
                @csrf
            <div class="account-modal-body">

                <div class="account-modal-field">
                    <label for="inputNama">Nama Lengkap</label>
                    <input type="text" id="inputNama" name="nama"
                        value="{{ old('form_mode') === 'tambah' ? old('nama') : '' }}"
                        placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="account-modal-field">
                    <label for="inputUsername">Username</label>
                    <input type="text" id="inputUsername" name="username"
                        value="{{ old('form_mode') === 'tambah' ? old('username') : '' }}"
                        placeholder="Masukkan username" required>
                </div>

                <div class="account-modal-field">
                    <label for="inputRole">Jenis Akun</label>
                    <select id="inputRole" name="role" required>
                        <option value="" disabled {{ old('form_mode') === 'tambah' && old('role') ? '' : 'selected' }}>Pilih jenis akun</option>
                        <option value="admin" {{ old('form_mode') === 'tambah' && old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="guru" {{ old('form_mode') === 'tambah' && old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="siswa" {{ old('form_mode') === 'tambah' && old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                    </select>
                </div>

                <div class="account-modal-field">
                    <label for="inputPassword">Kata Sandi</label>
                    <div class="account-password-wrapper">
                        <input type="password" id="inputPassword" name="password"
                            placeholder="Masukkan kata sandi" required>
                        <button type="button" class="account-password-toggle" data-target="inputPassword">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="account-modal-field">
                    <label for="inputKonfirmasiPassword">Konfirmasi Kata Sandi</label>
                    <div class="account-password-wrapper">
                        <input type="password" id="inputKonfirmasiPassword"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi" required>
                        <button type="button" class="account-password-toggle" data-target="inputKonfirmasiPassword">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <p class="account-modal-message" id="accountModalMessage" aria-live="polite"></p>
            </div>

            <div class="account-modal-footer">
                <button type="button" class="account-modal-cancel" id="btnBatalTambah">
                    Batal
                </button>

                <button type="submit" class="account-modal-save">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Akun
                </button>
            </div>
        </form>

    </div>
</div>

<!-- POP-UP EDIT AKUN -->
<div class="account-modal-overlay" id="modalEditAkun">
    <div class="account-modal account-modal-edit">

        <div class="account-modal-header">
            <div class="account-modal-heading">
                <div class="account-modal-icon edit-icon">
                    <i class="fa-solid fa-user-pen"></i>
                </div>

                <div>
                    <h3>Edit Akun</h3>
                    <p>Perbarui data dan peran akun pengguna.</p>
                </div>
            </div>

            <button type="button" class="account-modal-close" id="btnTutupEditModal" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="account-modal-divider"></div>

        <form id="formEditAkun"
              action="{{ old('edit_action_url', url('/admin/kelola-akun/0')) }}"
              method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="edit_action_url" id="editActionUrl" value="{{ old('edit_action_url', '') }}">

            <div class="account-modal-body">

                <div class="account-modal-field">
                    <label for="editNama">Nama Lengkap</label>
                    <input type="text" id="editNama" name="nama"
                        value="{{ old('form_mode') === 'edit' ? old('nama') : '' }}"
                        placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="account-modal-field">
                    <label for="editUsername">Username</label>
                    <input type="text" id="editUsername" name="username"
                        value="{{ old('form_mode') === 'edit' ? old('username') : '' }}"
                        placeholder="Masukkan username" required>
                </div>

                <div class="account-modal-field">
                    <label for="editRole">Jenis Akun</label>
                    <select id="editRole" name="role" required>
                        <option value="" disabled {{ old('form_mode') === 'edit' && old('role') ? '' : 'selected' }}>Pilih jenis akun</option>
                        <option value="admin" {{ old('form_mode') === 'edit' && old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="guru" {{ old('form_mode') === 'edit' && old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="siswa" {{ old('form_mode') === 'edit' && old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                    </select>
                </div>

                <div class="account-modal-field">
                    <label for="editPassword">
                        Kata Sandi Baru
                        <span class="account-field-hint">(Opsional — kosongkan jika tidak ingin mengganti)</span>
                    </label>
                    <div class="account-password-wrapper">
                        <input type="password" id="editPassword" name="password"
                            placeholder="Kosongkan jika tetap memakai sandi lama">
                        <button type="button" class="account-password-toggle" data-target="editPassword">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="account-modal-field">
                    <label for="editKonfirmasiPassword">Konfirmasi Kata Sandi Baru</label>
                    <div class="account-password-wrapper">
                        <input type="password" id="editKonfirmasiPassword" name="password_confirmation"
                            placeholder="Ulangi kata sandi baru">
                        <button type="button" class="account-password-toggle" data-target="editKonfirmasiPassword">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <p class="account-modal-message" id="editAccountModalMessage" aria-live="polite"></p>
            </div>

            <div class="account-modal-footer">
                <button type="button" class="account-modal-cancel" id="btnBatalEdit">
                    Batal
                </button>

                <button type="submit" class="account-modal-save edit-save">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>

<!-- POP-UP HAPUS AKUN -->
<div class="account-modal-overlay" id="modalHapusAkun">
    <div class="account-modal account-modal-delete" role="alertdialog" aria-modal="true" aria-labelledby="hapusAkunTitle">

        <div class="account-modal-header">
            <div class="account-modal-heading">
                <div class="account-modal-icon delete-icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <div>
                    <h3 id="hapusAkunTitle">Hapus Akun?</h3>
                    <p>Tindakan ini tidak dapat dibatalkan.</p>
                </div>
            </div>

            <button type="button" class="account-modal-close" id="btnTutupHapusModal" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="account-modal-divider"></div>

        <form id="formHapusAkun" method="POST">
            @csrf
            @method('DELETE')

            <div class="account-modal-body">
                <p class="account-delete-desc">
                    Apakah kamu yakin ingin menghapus akun berikut secara permanen?
                </p>

                <div class="account-delete-summary">
                    <div class="account-delete-row">
                        <span>Nama</span>
                        <strong id="hapusNamaAkun">-</strong>
                    </div>
                    <div class="account-delete-row">
                        <span>Username</span>
                        <strong id="hapusUsernameAkun">-</strong>
                    </div>
                    <div class="account-delete-row">
                        <span>Peran</span>
                        <strong id="hapusRoleAkun">-</strong>
                    </div>
                </div>
            </div>

            <div class="account-modal-footer">
                <button type="button" class="account-modal-cancel" id="btnBatalHapus">
                    Batal
                </button>

                <button type="submit" class="account-modal-save delete-save">
                    <i class="fa-solid fa-trash"></i>
                    Ya, Hapus Akun
                </button>
            </div>
        </form>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // MODAL TAMBAH AKUN
    const modalTambah = document.getElementById('modalTambahAkun');
    const btnTambah = document.getElementById('btnTambahAkun');
    const btnTutupTambah = document.getElementById('btnTutupModal');
    const btnBatalTambah = document.getElementById('btnBatalTambah');
    const formTambah = document.getElementById('formTambahAkun');
    const messageTambah = document.getElementById('accountModalMessage');

    // MODAL EDIT AKUN
    const modalEdit = document.getElementById('modalEditAkun');
    const btnTutupEdit = document.getElementById('btnTutupEditModal');
    const btnBatalEdit = document.getElementById('btnBatalEdit');
    const formEdit = document.getElementById('formEditAkun');
    const editActionUrlInput = document.getElementById('editActionUrl');
    const editNamaInput = document.getElementById('editNama');
    const editUsernameInput = document.getElementById('editUsername');
    const editRoleSelect = document.getElementById('editRole');
    const editPasswordInput = document.getElementById('editPassword');
    const editKonfirmasiPasswordInput = document.getElementById('editKonfirmasiPassword');
    const messageEdit = document.getElementById('editAccountModalMessage');

    // MODAL HAPUS AKUN
    const modalHapus = document.getElementById('modalHapusAkun');
    const btnTutupHapus = document.getElementById('btnTutupHapusModal');
    const btnBatalHapus = document.getElementById('btnBatalHapus');
    const formHapus = document.getElementById('formHapusAkun');
    const hapusNamaAkun = document.getElementById('hapusNamaAkun');
    const hapusUsernameAkun = document.getElementById('hapusUsernameAkun');
    const hapusRoleAkun = document.getElementById('hapusRoleAkun');

    // FILTER & PENCARIAN
    const searchInput = document.getElementById('searchAccount');
    const filterPeran = document.getElementById('filterPeran');
    const btnCariAkun = document.getElementById('btnCariAkun');
    const btnResetAkun = document.getElementById('btnResetAkun');

    const accountTable = document.getElementById('accountTable');
    const accountTableBody = document.getElementById('accountTableBody');
    const accountEmpty = document.getElementById('accountEmpty');
    const accountCount = document.getElementById('accountCount');

    // PENGATURAN FILTER & PAGINATION
    const dataPerHalaman = 10;
    let halamanAktif = 1;

    const btnPrevPage = document.getElementById('btnPrevPage');
    const btnNextPage = document.getElementById('btnNextPage');
    const paginationNumbers = document.getElementById('paginationNumbers');

    function syncBodyModalLock() {
        const hasOpenModal =
            modalTambah.classList.contains('active') ||
            modalEdit.classList.contains('active') ||
            modalHapus.classList.contains('active');

        document.body.classList.toggle('account-modal-open', hasOpenModal);
    }

    function resetPasswordVisibility(container) {
        container.querySelectorAll('.account-password-toggle i').forEach(icon => {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        });

        container.querySelectorAll('.account-password-wrapper input').forEach(input => {
            input.type = 'password';
        });
    }

    // MODAL TAMBAH AKUN
    function bukaModalTambah() {
        tutupModalEdit(false);
        tutupModalHapus();
        modalTambah.classList.add('active');
        syncBodyModalLock();
        setTimeout(() => document.getElementById('inputNama').focus(), 100);
    }

    function tutupModalTambah(resetForm = true) {
        modalTambah.classList.remove('active');
        syncBodyModalLock();
        if (resetForm && formTambah) {
            formTambah.reset();
        }
        if (messageTambah) {
            messageTambah.textContent = '';
            messageTambah.className = 'account-modal-message';
        }
        resetPasswordVisibility(modalTambah);
    }

    btnTambah.addEventListener('click', bukaModalTambah);
    btnTutupTambah.addEventListener('click', () => tutupModalTambah(true));
    btnBatalTambah.addEventListener('click', () => tutupModalTambah(true));

    modalTambah.addEventListener('click', function (event) {
        if (event.target === modalTambah) tutupModalTambah(true);
    });

    // MODAL EDIT AKUN
    function bukaModalEdit() {
        tutupModalTambah(false);
        tutupModalHapus();
        modalEdit.classList.add('active');
        syncBodyModalLock();
        setTimeout(() => editNamaInput.focus(), 100);
    }

    function tutupModalEdit(resetForm = true) {
        modalEdit.classList.remove('active');
        syncBodyModalLock();
        if (resetForm && formEdit) {
            formEdit.reset();
        }
        if (messageEdit) {
            messageEdit.textContent = '';
            messageEdit.className = 'account-modal-message';
        }
        resetPasswordVisibility(modalEdit);
    }

    btnTutupEdit.addEventListener('click', () => tutupModalEdit(true));
    btnBatalEdit.addEventListener('click', () => tutupModalEdit(true));

    modalEdit.addEventListener('click', function (event) {
        if (event.target === modalEdit) tutupModalEdit(true);
    });

    // MODAL HAPUS AKUN
    function bukaModalHapus() {
        tutupModalTambah(false);
        tutupModalEdit(false);
        modalHapus.classList.add('active');
        syncBodyModalLock();
        setTimeout(() => btnBatalHapus.focus(), 100);
    }

    function tutupModalHapus() {
        modalHapus.classList.remove('active');
        syncBodyModalLock();
        if (formHapus) {
            formHapus.removeAttribute('action');
        }
    }

    btnTutupHapus.addEventListener('click', tutupModalHapus);
    btnBatalHapus.addEventListener('click', tutupModalHapus);

    modalHapus.addEventListener('click', function (event) {
        if (event.target === modalHapus) tutupModalHapus();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (modalHapus.classList.contains('active')) {
                tutupModalHapus();
            } else if (modalEdit.classList.contains('active')) {
                tutupModalEdit(true);
            } else if (modalTambah.classList.contains('active')) {
                tutupModalTambah(true);
            }
        }
    });

    // LIHAT / SEMBUNYIKAN PASSWORD
    document.querySelectorAll('.account-password-toggle').forEach(button => {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // VALIDASI SEDERHANA SEBELUM SUBMIT EDIT
    formEdit.addEventListener('submit', function (event) {
        const pass = editPasswordInput.value;
        const passConfirm = editKonfirmasiPasswordInput.value;

        if (pass !== '' && pass !== passConfirm) {
            event.preventDefault();
            messageEdit.textContent = 'Konfirmasi kata sandi baru tidak cocok.';
            editKonfirmasiPasswordInput.focus();
            return;
        }

        messageEdit.textContent = '';
    });

    // DATA HASIL FILTER & PENCARIAN
    function getFilteredRows() {
        const keyword = (searchInput?.value || '').toLowerCase().trim();
        const selectedRole = (filterPeran?.value || '').toLowerCase().trim();

        const rows = Array.from(
            accountTableBody.querySelectorAll('tr[data-account="true"]')
        );

        return rows.filter(row => {
            const roleMatch =
                !selectedRole ||
                (row.dataset.role || '').toLowerCase() === selectedRole;

            const namaText = (row.querySelector('.account-name span')?.textContent || '').toLowerCase();
            const usernameText = (row.cells[2]?.textContent || '').toLowerCase();
            const searchMatch =
                !keyword ||
                namaText.includes(keyword) ||
                usernameText.includes(keyword);

            return roleMatch && searchMatch;
        });
    }

    // MENAMPILKAN DATA DAN PAGINATION
    function updateAccountTable() {
        const allRows = Array.from(
            accountTableBody.querySelectorAll('tr[data-account="true"]')
        );

        const filteredRows = getFilteredRows();
        const totalData = filteredRows.length;
        const totalHalaman = Math.ceil(totalData / dataPerHalaman);

        if (halamanAktif > totalHalaman) {
            halamanAktif = Math.max(1, totalHalaman);
        }

        const awal = (halamanAktif - 1) * dataPerHalaman;
        const akhir = awal + dataPerHalaman;

        allRows.forEach(row => row.style.display = 'none');

        filteredRows.slice(awal, akhir).forEach((row, index) => {
            row.style.display = '';
            row.cells[0].textContent = awal + index + 1;
        });

        accountEmpty.style.display = totalData === 0 ? 'block' : 'none';
        accountTable.style.display = totalData === 0 ? 'none' : 'table';

        const dataMulai = totalData === 0 ? 0 : awal + 1;
        const dataSelesai = Math.min(akhir, totalData);

        accountCount.textContent =
            `Menampilkan ${dataMulai}–${dataSelesai} dari ${totalData} akun`;

        renderPagination(totalHalaman);
    }

    // MEMBUAT TOMBOL NOMOR HALAMAN (RINGKAS DENGAN ELLIPSIS)
    function getPaginationItems(currentPage, totalPages) {
        if (totalPages <= 5) {
            return Array.from({ length: totalPages }, (_, idx) => idx + 1);
        }

        const items = [1];
        const start = Math.max(2, currentPage - 1);
        const end = Math.min(totalPages - 1, currentPage + 1);

        if (start > 2) {
            items.push('...');
        }

        for (let page = start; page <= end; page++) {
            items.push(page);
        }

        if (end < totalPages - 1) {
            items.push('...');
        }

        items.push(totalPages);
        return items;
    }

    function renderPagination(totalHalaman) {
        paginationNumbers.innerHTML = '';

        const pageItems = getPaginationItems(halamanAktif, totalHalaman);

        pageItems.forEach(item => {
            if (item === '...') {
                const dots = document.createElement('span');
                dots.textContent = '...';
                dots.className = 'pagination-dots';
                dots.setAttribute('aria-hidden', 'true');
                paginationNumbers.appendChild(dots);
                return;
            }

            const button = document.createElement('button');

            button.type = 'button';
            button.textContent = item;
            button.className = 'pagination-number';

            if (item === halamanAktif) {
                button.classList.add('active');
            }

            button.addEventListener('click', function () {
                halamanAktif = item;
                updateAccountTable();
            });

            paginationNumbers.appendChild(button);
        });

        btnPrevPage.disabled = halamanAktif <= 1;
        btnNextPage.disabled = halamanAktif >= totalHalaman;

        document.getElementById('accountPagination').style.display =
            totalHalaman <= 1 ? 'none' : 'flex';
    }

    btnPrevPage.addEventListener('click', function () {
        if (halamanAktif > 1) {
            halamanAktif--;
            updateAccountTable();
        }
    });

    btnNextPage.addEventListener('click', function () {
        const totalHalaman = Math.ceil(getFilteredRows().length / dataPerHalaman);

        if (halamanAktif < totalHalaman) {
            halamanAktif++;
            updateAccountTable();
        }
    });

    // AKSI CARI & RESET FILTER
    function terapkanFilter() {
        halamanAktif = 1;
        updateAccountTable();
    }

    btnCariAkun?.addEventListener('click', terapkanFilter);

    searchInput?.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            terapkanFilter();
        }
    });

    searchInput?.addEventListener('input', terapkanFilter);
    filterPeran?.addEventListener('change', terapkanFilter);

    btnResetAkun?.addEventListener('click', function () {
        if (searchInput) searchInput.value = '';
        if (filterPeran) filterPeran.value = '';
        halamanAktif = 1;
        updateAccountTable();
    });

    // BUKA POP-UP EDIT AKUN
    window.editAkun = function (button) {
        if (!button) return;

        const updateUrl = button.dataset.updateUrl || '';
        const nama = button.dataset.nama || '';
        const username = button.dataset.username || '';
        const role = (button.dataset.role || '').toLowerCase();

        formEdit.action = updateUrl;
        if (editActionUrlInput) {
            editActionUrlInput.value = updateUrl;
        }

        editNamaInput.value = nama;
        editUsernameInput.value = username;
        editRoleSelect.value = ['admin', 'guru', 'siswa'].includes(role) ? role : '';
        editPasswordInput.value = '';
        editKonfirmasiPasswordInput.value = '';

        if (messageEdit) {
            messageEdit.textContent = '';
            messageEdit.className = 'account-modal-message';
        }

        resetPasswordVisibility(modalEdit);
        bukaModalEdit();
    };

    // BUKA POP-UP HAPUS AKUN
    window.hapusAkun = function (button) {
        if (!button) return;

        const deleteUrl = button.dataset.deleteUrl || '';
        const nama = button.dataset.nama || '-';
        const username = button.dataset.username || '-';
        const role = button.dataset.role || '-';

        formHapus.action = deleteUrl;
        hapusNamaAkun.textContent = nama;
        hapusUsernameAkun.textContent = username;
        hapusRoleAkun.textContent = role;

        bukaModalHapus();
    };

    // TAMPILKAN DATA AWAL
    updateAccountTable();

    // BUKA MODAL KEMBALI JIKA VALIDASI GAGAL
    @if ($errors->any())
        @if (old('form_mode') === 'edit')
            @if (old('edit_action_url'))
                formEdit.action = @json(old('edit_action_url'));
            @endif
            bukaModalEdit();
        @else
            bukaModalTambah();
        @endif
    @endif

});
</script>
@endpush