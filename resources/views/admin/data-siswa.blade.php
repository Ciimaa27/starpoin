@extends('layouts.app')

@section('title', 'Data Siswa | StarPoin')
@section('page-title', 'Data Siswa')

@section('content')

<div class="student-wrapper">

    {{-- FILTER KELAS DAN TOMBOL TAMBAH --}}
    <div class="student-class-filter-card">
        <div class="student-filter-top">
            <div class="student-filter-heading">
                <h3>Filter Kelas</h3>
                <p>Pilih tingkat kelas untuk melihat daftar siswa</p>
            </div>

            <button type="button" class="btn-add-student" onclick="tambahSiswa()">
                <i class="fa-solid fa-plus"></i>
                Tambah Siswa
            </button>
        </div>

        <div class="student-class-filter">
            <button type="button" class="class-filter-btn active" data-kelas="semua">Semua Kelas</button>
            <button type="button" class="class-filter-btn" data-kelas="7">Kelas 7</button>
            <button type="button" class="class-filter-btn" data-kelas="8">Kelas 8</button>
            <button type="button" class="class-filter-btn" data-kelas="9">Kelas 9</button>
        </div>

        <div class="student-subclass-filter" id="subclassFilter" style="display:none;"></div>
    </div>

    {{-- PENGELOLAAN DATA --}}
    <div class="student-management-card">
        <div class="student-periodic-actions">
            <button type="button" class="btn-reset-poin" onclick="resetPoin()">
                <i class="fa-solid fa-rotate"></i> Reset Poin
            </button>

            <a href="{{ route('admin.kenaikan-kelas') }}" class="btn-kenaikan-kelas">
                <i class="fa-solid fa-arrow-up"></i> Kenaikan Kelas
            </a>

            <button type="button" class="btn-kelola-ruangan" onclick="kelolaRuangan()">
                <i class="fa-solid fa-door-open"></i> Kelola Ruangan
            </button>
        </div>
    </div>

    {{-- DAFTAR SISWA --}}
    <div class="student-table-card">
        <div class="student-table-header">
            <div>
                <h3>Daftar Siswa</h3>
                <p id="studentDescription">Menampilkan siswa dari semua kelas</p>
            </div>

            <div class="student-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="searchStudent" placeholder="Cari nama atau NISN siswa...">
            </div>
        </div>

        <div class="student-table-wrapper">
            <table class="student-table" id="studentTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th>Total Poin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="studentTableBody">
                    @forelse ($siswa as $item)
                        @php
                            $namaKelas = (string) $item->nama_kelas;
                            $tingkat = (string) $item->tingkat;

                            $subkelas = str_starts_with($namaKelas, $tingkat)
                                ? $namaKelas
                                : $tingkat . $namaKelas;

                            $inisial = collect(explode(' ', trim($item->nama_lengkap)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($kata) => strtoupper(substr($kata, 0, 1)))
                                ->implode('');
                        @endphp

                        <tr
                            data-id="{{ $item->id }}"
                            data-kelas="{{ $item->tingkat }}"
                            data-subkelas="{{ $subkelas }}"
                            data-kelas-id="{{ $item->kelas_id }}"
                        >
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nisn }}</td>
                            <td>
                                <div class="student-name">
                                    <div class="student-avatar">{{ $inisial }}</div>
                                    <span>{{ $item->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td><span class="student-class-badge">{{ $subkelas }}</span></td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td><span class="student-point">{{ $item->poin_saat_ini }}</span></td>
                            <td>
                                <div class="student-action">
                                    <button type="button" class="btn-edit-student" onclick="editSiswa(this)" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <button type="button" class="btn-archive-student" onclick="arsipSiswa(this)" title="Arsipkan">
                                        <i class="fa-solid fa-box-archive"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>

            <div class="student-empty" id="studentEmpty" style="display:none;">
                <i class="fa-solid fa-users"></i>
                <h3>Data siswa tidak ditemukan</h3>
                <p>Coba gunakan kata kunci atau filter kelas yang berbeda.</p>
            </div>
        </div>

        <div class="student-table-footer">
            <span id="studentCount">Menampilkan 0 dari 0 siswa</span>

            <div class="student-pagination" id="studentPagination">
                <button type="button" id="prevPage" disabled>
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <div id="paginationNumbers"></div>
                <button type="button" id="nextPage" disabled>
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- POP-UP KONFIRMASI & FORM PILIHAN ARSIP SISWA --}}
<div class="archive-confirm-overlay" id="archiveConfirmModal" aria-hidden="true">
    <div class="archive-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="archiveModalHeading">
        <div class="archive-confirm-header">
            <div class="archive-confirm-badge">
                <i class="fa-solid fa-box-archive"></i>
                <span>ARSIP DATA SISWA</span>
            </div>
            <button type="button" class="archive-confirm-close" id="btnTutupArsipModal" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <h3 id="archiveModalHeading">Arsipkan Data Siswa?</h3>
        <p class="archive-confirm-subtitle">
            Siswa: <strong id="archiveTargetName">-</strong>
            (<span id="archiveTargetKelas">-</span> · NISN: <strong id="archiveTargetNisn">-</strong> · Poin: <strong id="archiveTargetPoin">0</strong>)
        </p>

        <form id="archiveSiswaForm">
            <div class="archive-form-group">
                <label for="jenisArsipSelect">Jenis Arsip <span class="req">*</span></label>
                <select name="jenis_arsip" id="jenisArsipSelect" class="archive-form-control" required>
                    <option value="">-- Pilih Jenis Arsip --</option>
                    <option value="lulus">Lulus</option>
                    <option value="pindah">Pindah</option>
                </select>
            </div>

            <div class="archive-form-row" id="fieldKelulusanGroup">
                <div class="archive-form-group">
                    <label for="tahunKelulusanInput">Tahun Kelulusan</label>
                    <input type="text" name="tahun_kelulusan" id="tahunKelulusanInput"
                        class="archive-form-control" maxlength="10"
                        placeholder="Contoh: 2026" value="{{ date('Y') }}">
                </div>

                <div class="archive-form-group">
                    <label for="namaAngkatanInput">Nama Angkatan</label>
                    <input type="text" name="nama_angkatan" id="namaAngkatanInput"
                        class="archive-form-control" maxlength="50"
                        placeholder="Contoh: Angkatan 12">
                </div>
            </div>

            <div class="archive-form-group">
                <label for="catatanStatusInput">Catatan Status</label>
                <textarea name="catatan_status" id="catatanStatusInput" rows="2"
                    class="archive-form-control" maxlength="255"
                    placeholder="Keterangan kelulusan atau alasan pindah/keluar..."></textarea>
            </div>

            <div class="archive-confirm-actions">
                <button type="button" class="btn-archive-cancel" id="btnBatalArsipModal">
                    Batal
                </button>
                <button type="submit" class="btn-archive-submit" id="btnSubmitArsipModal">
                    <i class="fa-solid fa-check"></i>
                    <span>Ya, Arsipkan</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH / EDIT SISWA --}}
<div class="student-form-overlay" id="studentFormModal">
    <div class="student-form-modal" role="dialog" aria-modal="true">
        <div class="student-form-header">
            <div class="student-form-heading">
                <div class="student-form-icon">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <div>
                    <h2 id="studentModalTitle">Tambah Siswa</h2>
                    <p id="studentModalSubtitle">Lengkapi informasi siswa berikut.</p>
                </div>
            </div>

            <button type="button" class="student-form-close" id="btnTutupFormSiswa">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="studentForm">
            <div class="student-form-body">
                <div class="student-form-group">
                    <label for="inputNisn">NISN <span>*</span></label>
                    <input type="text" id="inputNisn" maxlength="10" minlength="10"
                        inputmode="numeric" placeholder="Masukkan 10 digit NISN" required>
                    <small>Masukkan 10 digit nomor induk siswa nasional.</small>
                </div>

                <div class="student-form-group">
                    <label for="inputNamaSiswa">Nama Lengkap <span>*</span></label>
                    <input type="text" id="inputNamaSiswa"
                        placeholder="Masukkan nama lengkap siswa" required>
                </div>

                <div class="student-form-row">
                    <div class="student-form-group">
                        <label for="inputKelasSiswa">Kelas <span>*</span></label>
                        <select id="inputKelasSiswa" required></select>
                    </div>

                    <div class="student-form-group">
                        <label for="inputGenderSiswa">Jenis Kelamin <span>*</span></label>
                        <select id="inputGenderSiswa" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="student-form-group">
                    <label for="inputPoinSiswa">Total Poin</label>
                    <input type="number" id="inputPoinSiswa" min="0" value="250" required>
                </div>

                <p class="student-form-required">* Wajib diisi</p>
            </div>

            <div class="student-form-footer">
                <button type="button" class="btn-student-cancel" id="btnBatalFormSiswa">Batal</button>
                <button type="submit" class="btn-student-save" id="btnSimpanSiswa">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Siswa
                </button>
            </div>
        </form>
    </div>
</div>

<div class="student-form-toast" id="studentFormToast">
    <i class="fa-solid fa-circle-check"></i>
    <span id="studentFormToastMessage">Data siswa berhasil disimpan.</span>
</div>

{{-- MODAL RESET POIN --}}
<div class="reset-modal-overlay" id="resetPoinModal">
    <div class="reset-modal" role="dialog" aria-modal="true" aria-labelledby="resetModalTitle">
        <div class="reset-modal-header">
            <div class="reset-modal-header-content">
                <div class="reset-modal-icon"><i class="fa-solid fa-arrows-rotate"></i></div>
                <div>
                    <h2 id="resetModalTitle">Reset Poin Kenaikan Semester</h2>
                    <p>Kembalikan saldo poin siswa ke 250 Poin</p>
                </div>
            </div>
            <button type="button" class="reset-modal-close" id="btnTutupReset">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="reset-modal-body">
            <div class="reset-info-box">
                <div class="reset-info-title">
                    <i class="fa-solid fa-circle-info"></i>
                    <strong>Ketentuan Reset Semester</strong>
                </div>
                <ul>
                    <li>Kelas dan ruangan siswa <strong>TIDAK BERUBAH</strong>.</li>
                    <li>Seluruh poin siswa yang dipilih akan di-reset menjadi <strong>250 Poin</strong>.</li>
                </ul>
            </div>

            <form id="resetPoinForm">
                <div class="reset-form-group">
                    <label for="targetReset">Target Siswa</label>
                    <select id="targetReset" required>
                        <option value="semua">Semua Siswa (Seluruh Kelas 7 - 9)</option>
                        <option value="7">Kelas 7</option>
                        <option value="8">Kelas 8</option>
                        <option value="9">Kelas 9</option>
                    </select>
                </div>

                <div class="reset-form-group">
                    <label for="konfirmasiReset">Ketik <span>RESET</span> untuk mengonfirmasi:</label>
                    <input type="text" id="konfirmasiReset" placeholder="Ketik RESET di sini..." autocomplete="off" required>
                    <small id="resetInputInfo">Masukkan kata RESET dengan huruf kapital.</small>
                </div>

                <div class="reset-modal-footer">
                    <button type="button" class="btn-batal-reset" id="btnBatalReset">Batal</button>
                    <button type="submit" class="btn-jalankan-reset" id="btnJalankanReset" disabled>
                        <i class="fa-solid fa-rotate"></i> Jalankan Reset Poin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="reset-success-toast" id="resetSuccessToast">
    <i class="fa-solid fa-circle-check"></i>
    <span id="resetSuccessMessage">Reset poin berhasil dilakukan.</span>
</div>

{{-- MODAL KELOLA RUANGAN --}}
<div class="room-modal-overlay" id="roomManagementModal" aria-hidden="true">
    <div class="room-modal room-management-modal" role="dialog" aria-modal="true">
        <div class="room-modal-header">
            <div class="room-modal-heading">
                <div class="room-modal-header-icon"><i class="fa-solid fa-door-open"></i></div>
                <div>
                    <h2>Kelola Ruangan Kelas</h2>
                    <p>Atur daftar rombongan belajar kelas 7 sampai 9</p>
                </div>
            </div>
            <button type="button" class="room-modal-close" id="btnTutupKelolaRuangan">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="room-modal-body">
            <div class="room-safety-notice">
                <i class="fa-solid fa-shield-halved"></i>
                <div>
                    <strong>Periksa sebelum menghapus ruangan</strong>
                    <p>Ruangan yang masih memiliki siswa tidak dapat dihapus. Pindahkan atau arsipkan siswanya terlebih dahulu.</p>
                </div>
            </div>
            <div id="roomGroups" class="room-groups"></div>
        </div>

        <div class="room-modal-footer">
            <button type="button" class="btn-room-add" id="btnBukaTambahRuangan">
                <i class="fa-solid fa-plus"></i> Tambah Ruangan Baru
            </button>
            <button type="button" class="btn-room-close" id="btnTutupKelolaRuanganBawah">Tutup</button>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH RUANGAN --}}
<div class="room-modal-overlay room-modal-layer" id="addRoomModal" aria-hidden="true">
    <div class="room-modal room-add-modal" role="dialog" aria-modal="true">
        <div class="room-modal-header">
            <div class="room-modal-heading">
                <div class="room-modal-header-icon"><i class="fa-solid fa-square-plus"></i></div>
                <div>
                    <h2>Tambah Ruangan Kelas</h2>
                    <p>Tambahkan rombel baru ke daftar kelas</p>
                </div>
            </div>
            <button type="button" class="room-modal-close" id="btnTutupTambahRuangan">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="addRoomForm">
            <div class="room-modal-body">
                <div class="room-form-group">
                    <label for="roomGradeSelect">Tingkat Kelas</label>
                    <select id="roomGradeSelect" required>
                        <option value="7">Kelas 7</option>
                        <option value="8">Kelas 8</option>
                        <option value="9">Kelas 9</option>
                    </select>
                </div>
                <div class="room-form-group">
                    <label for="roomNameInput">Nama Ruangan / Rombel</label>
                    <input type="text" id="roomNameInput" readonly>
                    <small id="roomNameHint">Nama rombel akan terisi otomatis berdasarkan abjad berikutnya.</small>
                </div>
                <div class="room-auto-info">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <span>Nomor rombel dibuat otomatis agar tidak ada nama ruangan yang sama.</span>
                </div>
            </div>
            <div class="room-modal-footer room-add-footer">
                <button type="button" class="btn-room-cancel" id="btnBatalTambahRuangan">Batal</button>
                <button type="submit" class="btn-room-save">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Ruangan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL HAPUS RUANGAN --}}
<div class="room-modal-overlay room-confirm-layer" id="deleteRoomModal" aria-hidden="true">
    <div class="room-modal room-delete-modal" role="alertdialog" aria-modal="true">
        <div class="room-delete-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <h2>Hapus Ruangan Kelas?</h2>
        <p id="deleteRoomMessage">Apakah kamu yakin ingin menghapus ruangan ini?</p>
        <div class="room-delete-warning">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>Tindakan ini akan menghapus rombel dari daftar ruangan. Pastikan ruangan yang dipilih sudah benar.</span>
        </div>
        <div class="room-delete-actions">
            <button type="button" class="btn-room-cancel" id="btnBatalHapusRuangan">Batal</button>
            <button type="button" class="btn-room-delete-confirm" id="btnKonfirmasiHapusRuangan">
                <i class="fa-solid fa-trash"></i> Ya, Hapus Ruangan
            </button>
        </div>
    </div>
</div>

<div class="room-toast" id="roomToast" role="status" aria-live="polite">
    <i class="fa-solid fa-circle-check"></i>
    <span id="roomToastMessage">Ruangan berhasil diperbarui.</span>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =============================================
    // KONFIGURASI DATABASE DAN ROUTE
    // =============================================

    const csrfToken = @json(csrf_token());

    const urlSimpanSiswa = @json(route('admin.data-siswa.store'));
    const urlUpdateSiswa = @json(route('admin.data-siswa.update', ['id' => '__ID__']));
    const urlArsipSiswa = @json(route('admin.data-siswa.archive', ['id' => '__ID__']));
    const urlResetPoin = @json(route('admin.data-siswa.reset-poin'));

    const urlSimpanRuangan = @json(route('admin.kelas.store'));
    const urlHapusRuangan = @json(route('admin.kelas.destroy', ['id' => '__ID__']));

    let daftarKelasDB = @json($kelas);
    let daftarSubkelas = @json($daftarSubkelas);

    function urlDenganId(url, id) {
        return url.replace('__ID__', encodeURIComponent(id));
    }

    async function requestDatabase(url, method = 'GET', data = null) {
        const options = {
            method: method,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        if (data !== null) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);

        let hasil = {};

        try {
            hasil = await response.json();
        } catch (error) {
            throw new Error('Respons server tidak valid. Periksa kembali controller Laravel.');
        }

        if (!response.ok) {
            let pesan = hasil.message || 'Terjadi kesalahan saat menghubungi server.';

            if (hasil.errors) {
                pesan = Object.values(hasil.errors).flat().join('\n');
            }

            throw new Error(pesan);
        }

        return hasil;
    }

    function namaKelasLengkap(item) {
        const nama = String(item.nama_kelas);
        const tingkat = String(item.tingkat);

        return nama.startsWith(tingkat) ? nama : tingkat + nama;
    }

    function perbaruiDaftarSubkelas() {
        daftarSubkelas = {};

        daftarKelasDB.forEach(function (item) {
            const tingkat = String(item.tingkat);

            if (!daftarSubkelas[tingkat]) {
                daftarSubkelas[tingkat] = [];
            }

            const nama = namaKelasLengkap(item);

            if (!daftarSubkelas[tingkat].includes(nama)) {
                daftarSubkelas[tingkat].push(nama);
            }
        });

        Object.keys(daftarSubkelas).forEach(function (tingkat) {
            daftarSubkelas[tingkat].sort();
        });
    }

    // =============================================
    // ELEMEN TABEL DAN FILTER
    // =============================================

    const searchStudent = document.getElementById('searchStudent');
    const studentTable = document.getElementById('studentTable');
    const studentTableBody = document.getElementById('studentTableBody');
    const studentEmpty = document.getElementById('studentEmpty');
    const studentCount = document.getElementById('studentCount');
    const studentDescription = document.getElementById('studentDescription');
    const subclassFilter = document.getElementById('subclassFilter');
    const prevPage = document.getElementById('prevPage');
    const nextPage = document.getElementById('nextPage');
    const paginationNumbers = document.getElementById('paginationNumbers');

    let selectedClass = 'semua';
    let selectedSubclass = 'semua';
    let currentPage = 1;
    const dataPerHalaman = 10;

    // =============================================
    // MODAL TAMBAH DAN EDIT SISWA
    // =============================================

    const studentFormModal = document.getElementById('studentFormModal');
    const studentForm = document.getElementById('studentForm');
    const inputNisn = document.getElementById('inputNisn');
    const inputNamaSiswa = document.getElementById('inputNamaSiswa');
    const inputKelasSiswa = document.getElementById('inputKelasSiswa');
    const inputGenderSiswa = document.getElementById('inputGenderSiswa');
    const inputPoinSiswa = document.getElementById('inputPoinSiswa');

    const studentModalTitle = document.getElementById('studentModalTitle');
    const studentModalSubtitle = document.getElementById('studentModalSubtitle');
    const btnSimpanSiswa = document.getElementById('btnSimpanSiswa');

    const studentFormToast = document.getElementById('studentFormToast');
    const studentFormToastMessage = document.getElementById('studentFormToastMessage');

    let modeFormSiswa = 'tambah';
    let barisSiswaDiedit = null;
    let toastSiswaTimer = null;

    function isiPilihanKelas() {
        inputKelasSiswa.innerHTML = '<option value="">Pilih kelas</option>';

        daftarKelasDB.forEach(function (item) {
            const option = document.createElement('option');

            option.value = item.id;
            option.textContent = 'Kelas ' + namaKelasLengkap(item);
            option.dataset.tingkat = item.tingkat;
            option.dataset.subkelas = namaKelasLengkap(item);

            inputKelasSiswa.appendChild(option);
        });
    }

    function bukaFormSiswa(mode, row = null) {
        modeFormSiswa = mode;
        barisSiswaDiedit = row;

        isiPilihanKelas();
        studentForm.reset();

        if (mode === 'tambah') {
            studentModalTitle.textContent = 'Tambah Siswa';
            studentModalSubtitle.textContent = 'Lengkapi informasi siswa baru.';
            btnSimpanSiswa.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Siswa';
            inputPoinSiswa.value = 250;
        } else {
            studentModalTitle.textContent = 'Edit Data Siswa';
            studentModalSubtitle.textContent = 'Perbarui informasi siswa yang dipilih.';
            btnSimpanSiswa.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan';

            inputNisn.value = row.cells[1].textContent.trim();
            inputNamaSiswa.value = row.querySelector('.student-name span').textContent.trim();
            inputKelasSiswa.value = row.dataset.kelasId;
            inputGenderSiswa.value = row.cells[4].textContent.trim();
            inputPoinSiswa.value = row.querySelector('.student-point').textContent.trim();
        }

        studentFormModal.classList.add('show');
        document.body.style.overflow = 'hidden';

        setTimeout(() => inputNisn.focus(), 100);
    }

    function tutupFormSiswa() {
        studentFormModal.classList.remove('show');
        document.body.style.overflow = '';
        studentForm.reset();
        barisSiswaDiedit = null;
    }

    window.tambahSiswa = function () {
        bukaFormSiswa('tambah');
    };

    window.editSiswa = function (button) {
        const row = button.closest('tr');
        bukaFormSiswa('edit', row);
    };

    document.getElementById('btnTutupFormSiswa').addEventListener('click', tutupFormSiswa);
    document.getElementById('btnBatalFormSiswa').addEventListener('click', tutupFormSiswa);

    studentFormModal.addEventListener('click', function (event) {
        if (event.target === studentFormModal) {
            tutupFormSiswa();
        }
    });

    inputNisn.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });

    function buatAvatar(nama) {
        return nama.trim()
            .split(/\s+/)
            .slice(0, 2)
            .map(kata => kata.charAt(0).toUpperCase())
            .join('');
    }

    function buatBarisSiswa(data) {
        const row = document.createElement('tr');

        const subkelas = namaKelasLengkap(data);

        row.dataset.id = data.id;
        row.dataset.kelas = String(data.tingkat);
        row.dataset.subkelas = subkelas;
        row.dataset.kelasId = data.kelas_id;

        row.innerHTML = `
            <td></td>
            <td></td>
            <td>
                <div class="student-name">
                    <div class="student-avatar"></div>
                    <span></span>
                </div>
            </td>
            <td><span class="student-class-badge"></span></td>
            <td></td>
            <td><span class="student-point"></span></td>
            <td>
                <div class="student-action">
                    <button type="button" class="btn-edit-student" title="Edit">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button type="button" class="btn-archive-student" title="Arsipkan">
                        <i class="fa-solid fa-box-archive"></i>
                    </button>
                </div>
            </td>
        `;

        row.cells[1].textContent = data.nisn;
        row.querySelector('.student-avatar').textContent = buatAvatar(data.nama_lengkap);
        row.querySelector('.student-name span').textContent = data.nama_lengkap;
        row.querySelector('.student-class-badge').textContent = subkelas;
        row.cells[4].textContent = data.jenis_kelamin;
        row.querySelector('.student-point').textContent = data.poin_saat_ini;

        row.querySelector('.btn-edit-student').addEventListener('click', function () {
            window.editSiswa(this);
        });

        row.querySelector('.btn-archive-student').addEventListener('click', function () {
            window.arsipSiswa(this);
        });

        return row;
    }

    function perbaruiBarisSiswa(row, data) {
        const subkelas = namaKelasLengkap(data);

        row.dataset.id = data.id;
        row.dataset.kelas = String(data.tingkat);
        row.dataset.subkelas = subkelas;
        row.dataset.kelasId = data.kelas_id;

        row.cells[1].textContent = data.nisn;
        row.querySelector('.student-avatar').textContent = buatAvatar(data.nama_lengkap);
        row.querySelector('.student-name span').textContent = data.nama_lengkap;
        row.querySelector('.student-class-badge').textContent = subkelas;
        row.cells[4].textContent = data.jenis_kelamin;
        row.querySelector('.student-point').textContent = data.poin_saat_ini;
    }

    function tampilkanToastSiswa(pesan) {
        studentFormToastMessage.textContent = pesan;
        studentFormToast.classList.add('show');

        clearTimeout(toastSiswaTimer);

        toastSiswaTimer = setTimeout(function () {
            studentFormToast.classList.remove('show');
        }, 3000);
    }

    studentForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        const data = {
            nisn: inputNisn.value.trim(),
            nama_lengkap: inputNamaSiswa.value.trim(),
            kelas_id: inputKelasSiswa.value,
            jenis_kelamin: inputGenderSiswa.value,
            poin_saat_ini: inputPoinSiswa.value
        };

        if (!/^\d{10}$/.test(data.nisn)) {
            alert('NISN harus terdiri dari 10 angka.');
            inputNisn.focus();
            return;
        }

        if (!data.kelas_id) {
            alert('Silakan pilih kelas siswa.');
            inputKelasSiswa.focus();
            return;
        }

        const semuaBaris = Array.from(studentTableBody.querySelectorAll('tr'));

        const nisnDuplikat = semuaBaris.some(function (row) {
            return row.cells[1].textContent.trim() === data.nisn &&
                row !== barisSiswaDiedit;
        });

        if (nisnDuplikat) {
            alert('NISN sudah digunakan oleh siswa lain.');
            inputNisn.focus();
            return;
        }

        btnSimpanSiswa.disabled = true;

        try {
            let hasil;

            if (modeFormSiswa === 'tambah') {
                hasil = await requestDatabase(urlSimpanSiswa, 'POST', data);

                const rowBaru = buatBarisSiswa(hasil.siswa);
                studentTableBody.appendChild(rowBaru);

                tampilkanToastSiswa(hasil.message || 'Data siswa berhasil ditambahkan.');
            } else {
                const id = barisSiswaDiedit.dataset.id;

                hasil = await requestDatabase(
                    urlDenganId(urlUpdateSiswa, id),
                    'PUT',
                    data
                );

                perbaruiBarisSiswa(barisSiswaDiedit, hasil.siswa);

                tampilkanToastSiswa(hasil.message || 'Data siswa berhasil diperbarui.');
            }

            tutupFormSiswa();
            currentPage = 1;
            filterStudent();

        } catch (error) {
            alert(error.message);
        } finally {
            btnSimpanSiswa.disabled = false;
        }
    });

    // =============================================
    // FILTER SUBKELAS
    // =============================================

    function tampilkanSubkelas(kelas) {
        subclassFilter.innerHTML = '';

        if (kelas === 'semua') {
            subclassFilter.style.display = 'none';
            return;
        }

        subclassFilter.style.display = 'flex';

        const daftar = ['semua', ...(daftarSubkelas[kelas] || [])];

        daftar.forEach(function (subkelas) {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'subclass-filter-btn';
            button.dataset.subkelas = subkelas;
            button.textContent = subkelas === 'semua'
                ? 'Semua Kelas ' + kelas
                : 'Kelas ' + subkelas;

            if (subkelas === selectedSubclass) {
                button.classList.add('active');
            }

            button.addEventListener('click', function () {
                subclassFilter.querySelectorAll('.subclass-filter-btn')
                    .forEach(btn => btn.classList.remove('active'));

                this.classList.add('active');

                selectedSubclass = this.dataset.subkelas;
                currentPage = 1;

                filterStudent();
            });

            subclassFilter.appendChild(button);
        });
    }

    function getFilteredRows() {
        const keyword = searchStudent.value.toLowerCase().trim();
        const rows = Array.from(studentTableBody.querySelectorAll('tr'));

        return rows.filter(function (row) {
            const classMatch =
                selectedClass === 'semua' ||
                row.dataset.kelas === selectedClass;

            const subclassMatch =
                selectedSubclass === 'semua' ||
                row.dataset.subkelas === selectedSubclass;

            const searchMatch = row.innerText.toLowerCase().includes(keyword);

            return classMatch && subclassMatch && searchMatch;
        });
    }

    function filterStudent() {
        const allRows = Array.from(studentTableBody.querySelectorAll('tr'));
        const filteredRows = getFilteredRows();

        const totalData = filteredRows.length;
        const totalHalaman = Math.ceil(totalData / dataPerHalaman);

        if (totalHalaman === 0) {
            currentPage = 1;
        } else if (currentPage > totalHalaman) {
            currentPage = totalHalaman;
        }

        const mulai = (currentPage - 1) * dataPerHalaman;
        const akhir = mulai + dataPerHalaman;
        const visibleRows = filteredRows.slice(mulai, akhir);

        allRows.forEach(row => row.style.display = 'none');
        visibleRows.forEach((row, index) => {
            row.style.display = '';
            row.cells[0].textContent = mulai + index + 1;
        });

        studentTable.style.display = totalData > 0 ? 'table' : 'none';
        studentEmpty.style.display = totalData > 0 ? 'none' : 'block';

        studentCount.textContent =
            `Menampilkan ${totalData === 0 ? 0 : mulai + 1}–${Math.min(akhir, totalData)} dari ${totalData} siswa`;

        let classText = selectedClass === 'semua'
            ? 'semua kelas'
            : selectedSubclass === 'semua'
                ? 'semua siswa kelas ' + selectedClass
                : 'kelas ' + selectedSubclass;

        studentDescription.textContent = 'Menampilkan siswa dari ' + classText;

        renderPagination(totalHalaman);
    }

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

        const pageItems = getPaginationItems(currentPage, totalHalaman);

        pageItems.forEach(function (item) {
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

            if (item === currentPage) {
                button.classList.add('active');
            }

            button.addEventListener('click', function () {
                currentPage = item;
                filterStudent();
            });

            paginationNumbers.appendChild(button);
        });

        prevPage.disabled = currentPage <= 1;
        nextPage.disabled = totalHalaman === 0 || currentPage >= totalHalaman;

        document.getElementById('studentPagination').style.display =
            totalHalaman > 1 ? 'flex' : 'none';
    }

    prevPage.addEventListener('click', function () {
        if (currentPage > 1) {
            currentPage--;
            filterStudent();
        }
    });

    nextPage.addEventListener('click', function () {
        const totalHalaman = Math.ceil(getFilteredRows().length / dataPerHalaman);

        if (currentPage < totalHalaman) {
            currentPage++;
            filterStudent();
        }
    });

    document.querySelectorAll('.class-filter-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            document.querySelectorAll('.class-filter-btn')
                .forEach(btn => btn.classList.remove('active'));

            this.classList.add('active');

            selectedClass = this.dataset.kelas;
            selectedSubclass = 'semua';
            currentPage = 1;

            tampilkanSubkelas(selectedClass);
            filterStudent();
        });
    });

    searchStudent.addEventListener('input', function () {
        currentPage = 1;
        filterStudent();
    });

    // =============================================
    // ARSIP SISWA (POP-UP PILIHAN ARSIP)
    // =============================================

    const archiveConfirmModal = document.getElementById('archiveConfirmModal');
    const archiveSiswaForm = document.getElementById('archiveSiswaForm');
    const jenisArsipSelect = document.getElementById('jenisArsipSelect');
    const tahunKelulusanInput = document.getElementById('tahunKelulusanInput');
    const namaAngkatanInput = document.getElementById('namaAngkatanInput');
    const catatanStatusInput = document.getElementById('catatanStatusInput');
    const btnSubmitArsipModal = document.getElementById('btnSubmitArsipModal');

    let barisSiswaDiarsip = null;
    let tombolSiswaDiarsip = null;

    function toggleFieldKelulusan() {
        const jenis = jenisArsipSelect.value;
        if (jenis === 'pindah') {
            tahunKelulusanInput.value = '';
            tahunKelulusanInput.placeholder = 'Kosongkan jika pindah';
            namaAngkatanInput.placeholder = 'Opsional (misal: Angkatan 13)';
        } else {
            if (!tahunKelulusanInput.value) {
                tahunKelulusanInput.value = '{{ date('Y') }}';
            }
            tahunKelulusanInput.placeholder = 'Contoh: 2026';
            namaAngkatanInput.placeholder = 'Contoh: Angkatan 12';
        }
    }

    function bukaModalArsipSiswa(row, button) {
        barisSiswaDiarsip = row;
        tombolSiswaDiarsip = button;

        const nama = row.querySelector('.student-name span').textContent.trim();
        const nisn = row.cells[1].textContent.trim();
        const kelas = row.querySelector('.student-class-badge').textContent.trim();
        const poin = row.querySelector('.student-point').textContent.trim();
        const tingkat = String(row.dataset.kelas || '');

        document.getElementById('archiveTargetName').textContent = nama;
        document.getElementById('archiveTargetNisn').textContent = nisn || '-';
        document.getElementById('archiveTargetKelas').textContent = kelas || '-';
        document.getElementById('archiveTargetPoin').textContent = poin || '0';

        archiveSiswaForm.reset();
        jenisArsipSelect.value = tingkat === '9' ? 'lulus' : '';
        tahunKelulusanInput.value = '{{ date('Y') }}';
        namaAngkatanInput.value = '';
        catatanStatusInput.value = '';

        toggleFieldKelulusan();

        archiveConfirmModal.classList.add('show');
        archiveConfirmModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        setTimeout(() => jenisArsipSelect.focus(), 100);
    }

    function tutupModalArsipSiswa() {
        archiveConfirmModal.classList.remove('show');
        archiveConfirmModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        barisSiswaDiarsip = null;
        tombolSiswaDiarsip = null;
    }

    window.arsipSiswa = function (button) {
        const row = button.closest('tr');
        if (!row) return;
        bukaModalArsipSiswa(row, button);
    };

    jenisArsipSelect.addEventListener('change', toggleFieldKelulusan);
    document.getElementById('btnTutupArsipModal').addEventListener('click', tutupModalArsipSiswa);
    document.getElementById('btnBatalArsipModal').addEventListener('click', tutupModalArsipSiswa);

    archiveConfirmModal.addEventListener('click', function (event) {
        if (event.target === archiveConfirmModal) {
            tutupModalArsipSiswa();
        }
    });

    archiveSiswaForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (!barisSiswaDiarsip) {
            return;
        }

        const jenisArsip = jenisArsipSelect.value;
        if (!jenisArsip) {
            alert('Silakan pilih jenis arsip terlebih dahulu.');
            jenisArsipSelect.focus();
            return;
        }

        const id = barisSiswaDiarsip.dataset.id;
        const nisn = barisSiswaDiarsip.cells[1].textContent.trim();
        const nama = barisSiswaDiarsip.querySelector('.student-name span').textContent.trim();
        const kelasTerakhir = barisSiswaDiarsip.querySelector('.student-class-badge').textContent.trim();
        const poinAkhir = parseInt(barisSiswaDiarsip.querySelector('.student-point').textContent.trim(), 10) || 250;

        const payload = {
            siswa_id: id,
            nis: nisn,
            nisn: nisn,
            nama_lengkap: nama,
            kelas_terakhir: kelasTerakhir,
            poin_akhir: poinAkhir,
            jenis_arsip: jenisArsip,
            tahun_kelulusan: tahunKelulusanInput.value.trim() || null,
            nama_angkatan: namaAngkatanInput.value.trim() || null,
            catatan_status: catatanStatusInput.value.trim() || null
        };

        btnSubmitArsipModal.disabled = true;
        if (tombolSiswaDiarsip) {
            tombolSiswaDiarsip.disabled = true;
        }

        try {
            const hasil = await requestDatabase(
                urlDenganId(urlArsipSiswa, id),
                'PATCH',
                payload
            );

            barisSiswaDiarsip.remove();
            tutupModalArsipSiswa();

            currentPage = 1;
            filterStudent();

            tampilkanToastSiswa(hasil.message || 'Siswa berhasil diarsipkan.');
        } catch (error) {
            alert(error.message);
            if (tombolSiswaDiarsip) {
                tombolSiswaDiarsip.disabled = false;
            }
        } finally {
            btnSubmitArsipModal.disabled = false;
        }
    });

    // =============================================
    // RESET POIN
    // =============================================

    const resetPoinModal = document.getElementById('resetPoinModal');
    const resetPoinForm = document.getElementById('resetPoinForm');
    const targetReset = document.getElementById('targetReset');
    const konfirmasiReset = document.getElementById('konfirmasiReset');
    const btnJalankanReset = document.getElementById('btnJalankanReset');
    const resetInputInfo = document.getElementById('resetInputInfo');
    const resetSuccessToast = document.getElementById('resetSuccessToast');
    const resetSuccessMessage = document.getElementById('resetSuccessMessage');

    window.resetPoin = function () {
        resetPoinForm.reset();
        btnJalankanReset.disabled = true;

        resetInputInfo.textContent = 'Masukkan kata RESET dengan huruf kapital.';
        resetInputInfo.classList.remove('error');

        resetPoinModal.classList.add('show');
        document.body.classList.add('reset-modal-open');
    };

    function tutupModalReset() {
        resetPoinModal.classList.remove('show');
        document.body.classList.remove('reset-modal-open');
    }

    document.getElementById('btnTutupReset').addEventListener('click', tutupModalReset);
    document.getElementById('btnBatalReset').addEventListener('click', tutupModalReset);

    resetPoinModal.addEventListener('click', function (event) {
        if (event.target === resetPoinModal) {
            tutupModalReset();
        }
    });

    konfirmasiReset.addEventListener('input', function () {
        const valid = this.value.trim() === 'RESET';

        btnJalankanReset.disabled = !valid;

        resetInputInfo.textContent = valid
            ? 'Konfirmasi berhasil. Reset siap dijalankan.'
            : 'Masukkan kata RESET dengan huruf kapital.';
    });

    resetPoinForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (konfirmasiReset.value.trim() !== 'RESET') {
            return;
        }

        const target = targetReset.value;

        btnJalankanReset.disabled = true;

        try {
            const hasil = await requestDatabase(
                urlResetPoin,
                'POST',
                { target: target }
            );

            const siswaTarget = Array.from(
                studentTableBody.querySelectorAll('tr')
            ).filter(function (row) {
                return target === 'semua' || row.dataset.kelas === target;
            });

            siswaTarget.forEach(function (row) {
                row.querySelector('.student-point').textContent = '250';
            });

            tutupModalReset();

            resetSuccessMessage.textContent =
                hasil.message ||
                'Reset poin berhasil! ' + hasil.jumlah + ' siswa telah memiliki 250 poin.';

            resetSuccessToast.classList.add('show');

            setTimeout(function () {
                resetSuccessToast.classList.remove('show');
            }, 3500);

            filterStudent();

        } catch (error) {
            alert(error.message);
        } finally {
            btnJalankanReset.disabled = false;
        }
    });

    // =============================================
    // KELOLA RUANGAN
    // =============================================

    const roomManagementModal = document.getElementById('roomManagementModal');
    const addRoomModal = document.getElementById('addRoomModal');
    const deleteRoomModal = document.getElementById('deleteRoomModal');
    const roomGroups = document.getElementById('roomGroups');
    const roomGradeSelect = document.getElementById('roomGradeSelect');
    const roomNameInput = document.getElementById('roomNameInput');
    const addRoomForm = document.getElementById('addRoomForm');
    const deleteRoomMessage = document.getElementById('deleteRoomMessage');
    const roomToast = document.getElementById('roomToast');
    const roomToastMessage = document.getElementById('roomToastMessage');

    let roomToDelete = null;
    let roomToastTimer = null;

    function tampilkanToastRuangan(pesan, tipe = 'success') {
        roomToastMessage.textContent = pesan;
        roomToast.classList.toggle('room-toast-error', tipe === 'error');
        roomToast.classList.add('show');

        clearTimeout(roomToastTimer);

        roomToastTimer = setTimeout(function () {
            roomToast.classList.remove('show');
        }, 3000);
    }

    function bukaModalRuangan(modal) {
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('room-modal-open');
    }

    function tutupModalRuangan(modal) {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');

        if (!document.querySelector('.room-modal-overlay.show, .reset-modal-overlay.show')) {
            document.body.classList.remove('room-modal-open');
        }
    }

    function ubahKeAbjad(angka) {
        let hasil = '';

        while (angka > 0) {
            angka--;
            hasil = String.fromCharCode(65 + (angka % 26)) + hasil;
            angka = Math.floor(angka / 26);
        }

        return hasil;
    }

    function hitungUrutanAbjad(teks) {
        let hasil = 0;

        for (const karakter of teks) {
            hasil = hasil * 26 + karakter.charCodeAt(0) - 64;
        }

        return hasil;
    }

    function namaRombelBerikutnya(kelas) {
        const daftar = daftarSubkelas[String(kelas)] || [];
        let terbesar = 0;

        daftar.forEach(function (nama) {
            const akhiran = nama.replace(String(kelas), '').toUpperCase();

            if (/^[A-Z]+$/.test(akhiran)) {
                terbesar = Math.max(terbesar, hitungUrutanAbjad(akhiran));
            }
        });

        return String(kelas) + ubahKeAbjad(terbesar + 1);
    }

    function perbaruiNamaRombelOtomatis() {
        roomNameInput.value = namaRombelBerikutnya(roomGradeSelect.value);
    }

    function renderDaftarRuangan() {
        roomGroups.innerHTML = '';

        [7, 8, 9].forEach(function (kelas) {
            const section = document.createElement('section');
            section.className = 'room-grade-group';

            const heading = document.createElement('div');
            heading.className = 'room-grade-heading';

            const daftar = daftarKelasDB.filter(function (item) {
                return String(item.tingkat) === String(kelas);
            });

            heading.innerHTML =
                '<span>KELAS ' + kelas + '</span><small>' + daftar.length + ' ruangan</small>';

            section.appendChild(heading);

            const badges = document.createElement('div');
            badges.className = 'room-badge-list';

            if (!daftar.length) {
                const kosong = document.createElement('p');
                kosong.className = 'room-empty-text';
                kosong.textContent = 'Belum ada ruangan untuk tingkat kelas ini.';
                badges.appendChild(kosong);
            }

            daftar.forEach(function (item) {
                const badge = document.createElement('div');
                badge.className = 'room-badge';

                const label = document.createElement('span');
                label.textContent = namaKelasLengkap(item);

                const hapus = document.createElement('button');
                hapus.type = 'button';
                hapus.className = 'room-badge-delete';
                hapus.innerHTML = '<i class="fa-solid fa-xmark"></i>';

                hapus.addEventListener('click', function () {
                    mulaiHapusRuangan(item);
                });

                badge.append(label, hapus);
                badges.appendChild(badge);
            });

            section.appendChild(badges);
            roomGroups.appendChild(section);
        });
    }

    function mulaiHapusRuangan(item) {
        const namaRombel = namaKelasLengkap(item);
        const tombol = document.getElementById('btnKonfirmasiHapusRuangan');

        deleteRoomMessage.textContent =
            'Kamu akan menghapus ruangan ' + namaRombel + '. Apakah kamu yakin?';

        tombol.disabled = false;
        tombol.innerHTML = '<i class="fa-solid fa-trash"></i> Ya, Hapus Ruangan';

        roomToDelete = item;

        bukaModalRuangan(deleteRoomModal);
    }

    window.kelolaRuangan = function () {
        renderDaftarRuangan();
        bukaModalRuangan(roomManagementModal);
    };

    document.getElementById('btnTutupKelolaRuangan').addEventListener('click', function () {
        tutupModalRuangan(roomManagementModal);
    });

    document.getElementById('btnTutupKelolaRuanganBawah').addEventListener('click', function () {
        tutupModalRuangan(roomManagementModal);
    });

    document.getElementById('btnBukaTambahRuangan').addEventListener('click', function () {
        addRoomForm.reset();
        perbaruiNamaRombelOtomatis();
        bukaModalRuangan(addRoomModal);
    });

    document.getElementById('btnTutupTambahRuangan').addEventListener('click', function () {
        tutupModalRuangan(addRoomModal);
    });

    document.getElementById('btnBatalTambahRuangan').addEventListener('click', function () {
        tutupModalRuangan(addRoomModal);
    });

    roomGradeSelect.addEventListener('change', perbaruiNamaRombelOtomatis);

    addRoomForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        const tingkat = roomGradeSelect.value;
        const namaBaru = roomNameInput.value.trim();

        try {
            const hasil = await requestDatabase(
                urlSimpanRuangan,
                'POST',
                {
                    tingkat: tingkat,
                    nama_kelas: namaBaru
                }
            );

            daftarKelasDB.push(hasil.kelas);

            perbaruiDaftarSubkelas();
            renderDaftarRuangan();
            isiPilihanKelas();

            if (selectedClass !== 'semua') {
                tampilkanSubkelas(selectedClass);
            }

            tutupModalRuangan(addRoomModal);

            tampilkanToastRuangan(
                hasil.message || 'Ruangan ' + namaBaru + ' berhasil ditambahkan.'
            );

        } catch (error) {
            tampilkanToastRuangan(error.message, 'error');
            alert(error.message);
        }
    });

    document.getElementById('btnBatalHapusRuangan').addEventListener('click', function () {
        tutupModalRuangan(deleteRoomModal);
        roomToDelete = null;
    });

    document.getElementById('btnKonfirmasiHapusRuangan').addEventListener('click', async function () {
        if (!roomToDelete) {
            return;
        }

        const tombol = this;
        const item = roomToDelete;
        const nama = namaKelasLengkap(item);

        tombol.disabled = true;

        try {
            const hasil = await requestDatabase(
                urlDenganId(urlHapusRuangan, item.id),
                'DELETE'
            );

            daftarKelasDB = daftarKelasDB.filter(function (kelas) {
                return String(kelas.id) !== String(item.id);
            });

            perbaruiDaftarSubkelas();
            renderDaftarRuangan();
            isiPilihanKelas();

            if (selectedClass !== 'semua') {
                if (
                    selectedSubclass !== 'semua' &&
                    !(daftarSubkelas[selectedClass] || []).includes(selectedSubclass)
                ) {
                    selectedSubclass = 'semua';
                }

                tampilkanSubkelas(selectedClass);
            }

            tutupModalRuangan(deleteRoomModal);

            tampilkanToastRuangan(
                hasil.message || 'Ruangan ' + nama + ' berhasil dihapus.'
            );

            roomToDelete = null;

        } catch (error) {
            alert(error.message);
            tombol.disabled = false;
        }
    });

    [roomManagementModal, addRoomModal, deleteRoomModal].forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                tutupModalRuangan(modal);
                roomToDelete = null;
            }
        });
    });

    // =============================================
    // TUTUP MODAL DENGAN ESCAPE
    // =============================================

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }

        if (archiveConfirmModal.classList.contains('show')) {
            tutupModalArsipSiswa();
        } else if (studentFormModal.classList.contains('show')) {
            tutupFormSiswa();
        } else if (resetPoinModal.classList.contains('show')) {
            tutupModalReset();
        } else if (deleteRoomModal.classList.contains('show')) {
            tutupModalRuangan(deleteRoomModal);
            roomToDelete = null;
        } else if (addRoomModal.classList.contains('show')) {
            tutupModalRuangan(addRoomModal);
        } else if (roomManagementModal.classList.contains('show')) {
            tutupModalRuangan(roomManagementModal);
        }
    });

    // =============================================
    // TAMPILKAN DATA PERTAMA KALI
    // =============================================

    perbaruiDaftarSubkelas();
    isiPilihanKelas();
    tampilkanSubkelas('semua');
    filterStudent();

});
</script>
@endpush