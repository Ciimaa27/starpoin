@extends('layouts.app')

@section('title', 'Manajemen Kenaikan Kelas | StarPoin')
@section('page-title', 'Manajemen Kenaikan Kelas')

@section('content')

@php
    $daftarSiswa = collect($siswa ?? []);
    $daftarKelas = collect($kelas ?? []);
@endphp

<div class="promotion-wrapper">

    {{-- TOMBOL KEMBALI --}}
    <div class="promotion-back">
        <a href="{{ url('/admin/data-siswa') }}" class="btn-back-student">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Data Siswa
        </a>
    </div>

    {{-- PANEL KONTROL --}}
    <div class="promotion-card">

        <div class="promotion-heading">
            <div>
                <span class="promotion-label">PANEL KONTROL MANUAL</span>

                <h3>
                    <i class="fa-solid fa-users-gear"></i>
                    Pilih & Pindahkan Siswa
                </h3>

                <p>Atur perpindahan siswa berdasarkan tingkat kelas dan rombongan belajar.</p>
            </div>
        </div>

        {{-- PERINGATAN --}}
        <div class="promotion-warning">
            <div class="warning-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <div>
                <strong>PERHATIAN! URUTAN KENAIKAN KELAS</strong>
                <p>
                    Lakukan proses secara berurutan agar data siswa tidak bertumpuk.
                    Mulai dari Kelas 9 untuk kelulusan, kemudian Kelas 8 ke Kelas 9,
                    dan terakhir Kelas 7 ke Kelas 8.
                </p>

                <div class="promotion-steps">
                    <span>1. Kelas 9 <i class="fa-solid fa-arrow-right"></i> Lulus / Arsip</span>
                    <span>2. Kelas 8 <i class="fa-solid fa-arrow-right"></i> Kelas 9</span>
                    <span>3. Kelas 7 <i class="fa-solid fa-arrow-right"></i> Kelas 8</span>
                </div>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="promotion-filter-grid">

            <div class="promotion-form-group">
                <label for="filterKelasAsal">1. Pilih Tingkat Kelas Asal</label>
                <select id="filterKelasAsal">
                    <option value="7">Kelas 7</option>
                    <option value="8">Kelas 8</option>
                    <option value="9">Kelas 9</option>
                </select>
            </div>

            <div class="promotion-form-group">
                <label for="filterRombelAsal">2. Pilih Rombel Asal</label>
                <select id="filterRombelAsal">
                    <option value="semua">Semua Rombel</option>
                </select>
            </div>

            <div class="promotion-form-group">
                <label for="filterGender">3. Filter Jenis Kelamin</label>
                <select id="filterGender">
                    <option value="semua">Semua Siswa</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="promotion-form-group">
                <label for="filterRombelTujuan">4. Rombel Tujuan</label>
                <select id="filterRombelTujuan" class="destination-select">
                </select>
            </div>

        </div>

        {{-- PENCARIAN --}}
        <div class="promotion-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="text"
                id="searchPromotion"
                placeholder="Cari berdasarkan nama atau NISN siswa..."
            >
        </div>

    </div>

    {{-- TABEL SISWA --}}
    <div class="promotion-card promotion-table-card">

        <div class="promotion-table-heading">
            <div>
                <h3>Daftar Siswa yang Akan Dipindahkan</h3>
                <p>Periksa dan pilih siswa sebelum memproses kenaikan kelas.</p>
            </div>

            <span class="promotion-total-badge" id="totalDitemukan">
                0 Siswa
            </span>
        </div>

        <div class="promotion-table-wrapper">
            <table class="promotion-table">
                <thead>
                    <tr>
                        <th width="45">
                            <input type="checkbox" id="selectAllPromotion">
                        </th>
                        <th width="55">No</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Kelas Asal</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas Tujuan</th>
                    </tr>
                </thead>

                <tbody id="promotionTableBody">

                    @forelse ($daftarSiswa as $item)
                        @php
                            $tingkat = (string) $item->tingkat;
                            $namaKelas = (string) $item->nama_kelas;
                            $rombel = str_starts_with($namaKelas, $tingkat)
                                ? $namaKelas
                                : $tingkat . $namaKelas;
                            $isFemale = strtolower((string) $item->jenis_kelamin) === 'perempuan';
                            $inisial = collect(explode(' ', trim((string) $item->nama_lengkap)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($kata) => strtoupper(substr($kata, 0, 1)))
                                ->implode('');
                        @endphp

                        <tr
                            data-id="{{ $item->id }}"
                            data-kelas="{{ $tingkat }}"
                            data-rombel="{{ $rombel }}"
                            data-gender="{{ $item->jenis_kelamin }}"
                        >
                            <td><input type="checkbox" class="student-select"></td>
                            <td class="student-number">{{ $loop->iteration }}</td>
                            <td>{{ $item->nisn }}</td>
                            <td>
                                <div class="promotion-student-name">
                                    <div class="promotion-avatar {{ $isFemale ? 'female' : '' }}">{{ $inisial }}</div>
                                    <strong>{{ $item->nama_lengkap }}</strong>
                                </div>
                            </td>
                            <td><span class="promotion-class-badge">{{ $rombel }}</span></td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td class="destination-cell">
                                @if ($tingkat === '9')
                                    <span class="graduation-badge">Lulus / Arsip</span>
                                @else
                                    {{ ((int) $tingkat + 1) . 'A' }}
                                @endif
                            </td>
                        </tr>
                    @empty
                    @endforelse

                </tbody>
            </table>

            <div class="promotion-empty" id="promotionEmpty" style="display:none;">
                <i class="fa-solid fa-users"></i>
                <strong>Siswa tidak ditemukan</strong>
                <span>Coba ubah filter atau kata pencarian.</span>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="promotion-summary">

            <div class="summary-info">
                <div class="summary-item">
                    <span>Total Siswa Ditemukan</span>
                    <strong id="summaryFound">0</strong>
                </div>

                <div class="summary-item">
                    <span>Total Siswa Dipilih</span>
                    <strong id="summarySelected">0</strong>
                </div>

                <div class="summary-item">
                    <span>Kelas Asal</span>
                    <strong id="summaryOrigin">Kelas 7</strong>
                </div>

                <div class="summary-item">
                    <span>Kelas Tujuan</span>
                    <strong id="summaryDestination">Kelas 8</strong>
                </div>
            </div>

            <button type="button" class="btn-process-promotion" id="btnOpenConfirmation" disabled>
                <i class="fa-solid fa-arrow-up"></i>
                <span id="processButtonText">Proses Kenaikan Kelas</span>
            </button>

        </div>

    </div>

</div>

{{-- MODAL KONFIRMASI --}}
<div class="promotion-modal-overlay" id="promotionConfirmation">

    <div class="promotion-modal">

        <div class="promotion-modal-icon">
            <i class="fa-solid fa-arrow-right-arrow-left"></i>
        </div>

        <h3 id="confirmationTitle">Konfirmasi Kenaikan Kelas</h3>

        <p id="confirmationDescription">
            Apakah kamu yakin ingin memproses kenaikan kelas siswa yang dipilih?
        </p>

        <div class="confirmation-detail">
            <div>
                <span>Jumlah Siswa</span>
                <strong id="confirmationCount">0 Siswa</strong>
            </div>

            <div>
                <span>Kelas Asal</span>
                <strong id="confirmationOrigin">Kelas 7</strong>
            </div>

            <div>
                <span>Kelas Tujuan</span>
                <strong id="confirmationDestination">Kelas 8</strong>
            </div>
        </div>

        <div class="confirmation-warning">
            <i class="fa-solid fa-circle-exclamation"></i>
            Pastikan data siswa sudah benar sebelum melanjutkan proses.
        </div>

        <div class="promotion-modal-actions">
            <button type="button" class="btn-cancel-promotion" id="btnCancelPromotion">
                Batal
            </button>

            <button type="button" class="btn-confirm-promotion" id="btnConfirmPromotion">
                <i class="fa-solid fa-check"></i>
                Ya, Proses Sekarang
            </button>
        </div>

    </div>

</div>

{{-- NOTIFIKASI --}}
<div class="promotion-toast" id="promotionToast">
    <i class="fa-solid fa-circle-check"></i>
    <span id="promotionToastMessage">Proses berhasil.</span>
</div>

@endsection


@push('styles')
<style>
.promotion-wrapper {
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding-bottom: 20px;
}

.promotion-back {
    display: flex;
    align-items: center;
}

.btn-back-student {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    border: 1px solid #E8EAF2;
    border-radius: 8px;
    background: #FFFFFF;
    color: #55566D;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s ease;
}

.btn-back-student:hover {
    color: #30318B;
    background: #EEEEFF;
    border-color: #30318B;
}

.promotion-card {
    background: #FFFFFF;
    border: 1px solid #E8EAF2;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,.035);
}

.promotion-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 17px;
}

.promotion-label {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 5px;
    background: #EEEEFF;
    color: #30318B;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .5px;
}

.promotion-heading h3 {
    margin: 10px 0 5px;
    color: #252641;
    font-size: 16px;
    font-weight: 800;
}

.promotion-heading h3 i {
    color: #30318B;
    margin-right: 5px;
}

.promotion-heading p,
.promotion-table-heading p {
    margin: 0;
    color: #85869A;
    font-size: 11px;
}

/* PERINGATAN */

.promotion-warning {
    display: flex;
    gap: 13px;
    padding: 14px 15px;
    margin-bottom: 20px;
    background: #FFFBEB;
    border: 1px solid #FDE68A;
    border-left: 4px solid #F59E0B;
    border-radius: 8px;
}

.warning-icon {
    color: #D97706;
    font-size: 19px;
    padding-top: 1px;
}

.promotion-warning strong {
    color: #92400E;
    font-size: 11px;
    font-weight: 800;
}

.promotion-warning p {
    color: #78350F;
    font-size: 11px;
    line-height: 1.7;
    margin: 6px 0 10px;
}

.promotion-steps {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.promotion-steps span {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 9px;
    border-radius: 6px;
    background: #FEF3C7;
    color: #92400E;
    font-size: 10px;
    font-weight: 700;
}

.promotion-steps i {
    font-size: 9px;
}

/* FILTER */

.promotion-filter-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 13px;
}

.promotion-form-group {
    min-width: 0;
}

.promotion-form-group label {
    display: block;
    margin-bottom: 7px;
    color: #55566D;
    font-size: 10px;
    font-weight: 700;
}

.promotion-form-group select {
    width: 100%;
    height: 39px;
    padding: 0 10px;
    border: 1px solid #E8EAF2;
    border-radius: 7px;
    background: #FFFFFF;
    color: #252641;
    font-family: inherit;
    font-size: 11px;
    outline: none;
    cursor: pointer;
}

.promotion-form-group select:focus {
    border-color: #30318B;
    box-shadow: 0 0 0 3px rgba(48,49,139,.08);
}

.promotion-form-group .destination-select {
    border-color: #30318B;
    background: #F7F7FF;
    color: #30318B;
    font-weight: 700;
}

/* PENCARIAN */

.promotion-search {
    display: flex;
    align-items: center;
    gap: 10px;
    height: 40px;
    margin-top: 17px;
    padding: 0 13px;
    border: 1px solid #E8EAF2;
    border-radius: 8px;
    color: #85869A;
}

.promotion-search:focus-within {
    border-color: #30318B;
    box-shadow: 0 0 0 3px rgba(48,49,139,.07);
}

.promotion-search i {
    font-size: 12px;
}

.promotion-search input {
    width: 100%;
    border: none;
    outline: none;
    background: transparent;
    color: #252641;
    font-family: inherit;
    font-size: 11px;
}

/* TABEL */

.promotion-table-card {
    padding: 19px 20px;
}

.promotion-table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
}

.promotion-table-heading h3 {
    margin: 0 0 5px;
    color: #252641;
    font-size: 14px;
    font-weight: 800;
}

.promotion-total-badge {
    padding: 6px 10px;
    border-radius: 20px;
    background: #EEEEFF;
    color: #30318B;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.promotion-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.promotion-table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
    text-align: left;
}

.promotion-table thead th {
    padding: 12px 10px;
    background: #F7F8FC;
    color: #85869A;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.promotion-table tbody td {
    padding: 11px 10px;
    border-bottom: 1px solid #F0F1F6;
    color: #55566D;
    font-size: 10px;
    white-space: nowrap;
}

.promotion-table tbody tr:hover {
    background: #FAFAFF;
}

.promotion-table input[type="checkbox"] {
    width: 15px;
    height: 15px;
    accent-color: #30318B;
    cursor: pointer;
}

.promotion-student-name {
    display: flex;
    align-items: center;
    gap: 9px;
}

.promotion-student-name strong {
    color: #252641;
    font-size: 10px;
    font-weight: 700;
}

.promotion-avatar {
    width: 29px;
    height: 29px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #EEEEFF;
    color: #30318B;
    font-size: 9px;
    font-weight: 800;
}

.promotion-avatar.female {
    background: #FCE7F3;
    color: #BE185D;
}

.promotion-class-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 5px;
    background: #EEEEFF;
    color: #30318B;
    font-size: 10px;
    font-weight: 700;
}

.graduation-badge {
    display: inline-block;
    padding: 5px 8px;
    border-radius: 5px;
    background: #ECFDF5;
    color: #047857;
    font-size: 9px;
    font-weight: 700;
}

.promotion-empty {
    padding: 35px 15px;
    text-align: center;
    color: #85869A;
}

.promotion-empty i {
    display: block;
    margin-bottom: 10px;
    font-size: 28px;
}

.promotion-empty strong,
.promotion-empty span {
    display: block;
    font-size: 11px;
}

.promotion-empty strong {
    margin-bottom: 5px;
    color: #55566D;
}

/* RINGKASAN */

.promotion-summary {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-top: 17px;
    padding-top: 16px;
    border-top: 1px solid #E8EAF2;
}

.summary-info {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
}

.summary-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.summary-item span {
    color: #85869A;
    font-size: 9px;
}

.summary-item strong {
    color: #30318B;
    font-size: 12px;
    font-weight: 800;
}

.btn-process-promotion {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 16px;
    border: none;
    border-radius: 8px;
    background: #30318B;
    color: #FFFFFF;
    font-family: inherit;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
    cursor: pointer;
    transition: .2s ease;
}

.btn-process-promotion:hover:not(:disabled) {
    background: #25266F;
    transform: translateY(-1px);
}

.btn-process-promotion:disabled {
    background: #B9BAD5;
    cursor: not-allowed;
}

/* MODAL KONFIRMASI */

.promotion-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(15,23,42,.45);
    backdrop-filter: blur(4px);
}

.promotion-modal-overlay.show {
    display: flex;
}

.promotion-modal {
    width: 100%;
    max-width: 430px;
    padding: 25px;
    border-radius: 15px;
    background: #FFFFFF;
    box-shadow: 0 15px 50px rgba(0,0,0,.18);
    text-align: center;
    animation: promotionModalIn .2s ease;
}

@keyframes promotionModalIn {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}

.promotion-modal-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    border-radius: 50%;
    background: #EEEEFF;
    color: #30318B;
    font-size: 19px;
}

.promotion-modal h3 {
    margin: 0 0 8px;
    color: #252641;
    font-size: 16px;
}

.promotion-modal > p {
    margin: 0 0 18px;
    color: #85869A;
    font-size: 11px;
    line-height: 1.7;
}

.confirmation-detail {
    padding: 13px;
    border-radius: 9px;
    background: #F7F8FC;
    text-align: left;
}

.confirmation-detail div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 7px 0;
    border-bottom: 1px solid #E8EAF2;
}

.confirmation-detail div:last-child {
    border-bottom: none;
}

.confirmation-detail span {
    color: #85869A;
    font-size: 10px;
}

.confirmation-detail strong {
    color: #30318B;
    font-size: 10px;
}

.confirmation-warning {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-top: 14px;
    padding: 10px;
    border-radius: 7px;
    background: #FFFBEB;
    color: #92400E;
    font-size: 10px;
    line-height: 1.6;
    text-align: left;
}

.promotion-modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 9px;
    margin-top: 20px;
}

.btn-cancel-promotion,
.btn-confirm-promotion {
    padding: 10px 15px;
    border: none;
    border-radius: 7px;
    font-family: inherit;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
}

.btn-cancel-promotion {
    background: #F1F5F9;
    color: #475569;
}

.btn-confirm-promotion {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #30318B;
    color: #FFFFFF;
}

.btn-confirm-promotion:hover {
    background: #25266F;
}

/* NOTIFIKASI */

.promotion-toast {
    position: fixed;
    top: 22px;
    right: 22px;
    z-index: 100000;
    display: flex;
    align-items: center;
    gap: 10px;
    max-width: calc(100% - 40px);
    padding: 13px 17px;
    border-radius: 9px;
    background: #FFFFFF;
    color: #166534;
    box-shadow: 0 8px 30px rgba(0,0,0,.12);
    font-size: 11px;
    font-weight: 700;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-8px);
    transition: .25s ease;
}

.promotion-toast.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.promotion-toast i {
    color: #16A34A;
    font-size: 18px;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .promotion-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .promotion-summary {
        align-items: flex-start;
        flex-direction: column;
    }

    .btn-process-promotion {
        width: 100%;
    }
}

@media (max-width: 520px) {
    .promotion-card {
        padding: 14px;
    }

    .promotion-filter-grid {
        grid-template-columns: 1fr;
    }

    .promotion-warning {
        padding: 11px;
    }

    .promotion-steps {
        flex-direction: column;
        align-items: flex-start;
    }

    .summary-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        width: 100%;
    }

    .promotion-modal {
        padding: 19px;
    }

    .promotion-modal-actions {
        flex-direction: column-reverse;
    }

    .promotion-modal-actions button {
        width: 100%;
    }
}
</style>
@endpush


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const csrfToken = @json(csrf_token());
    const urlProsesKenaikan = @json(route('admin.kenaikan-kelas.proses'));
    const kelasDB = @json($daftarKelas);

    const tableBody = document.getElementById('promotionTableBody');

    const kelasAsal = document.getElementById('filterKelasAsal');
    const rombelAsal = document.getElementById('filterRombelAsal');
    const genderFilter = document.getElementById('filterGender');
    const rombelTujuan = document.getElementById('filterRombelTujuan');
    const searchInput = document.getElementById('searchPromotion');

    const selectAll = document.getElementById('selectAllPromotion');
    const emptyState = document.getElementById('promotionEmpty');

    const modal = document.getElementById('promotionConfirmation');
    const btnConfirmPromotion = document.getElementById('btnConfirmPromotion');
    const toast = document.getElementById('promotionToast');

    const rows = Array.from(tableBody.querySelectorAll('tr'));

    let siswaTerpilihUntukDiproses = [];

    // DAFTAR ROMBEL DINAMIS DARI DATABASE
    const daftarRombel = {
        7: [],
        8: [],
        9: []
    };

    kelasDB.forEach(function (item) {
        const tingkat = String(item.tingkat);
        const nama = String(item.nama_kelas);
        const rombel = nama.startsWith(tingkat) ? nama : tingkat + nama;

        if (daftarRombel[tingkat] && !daftarRombel[tingkat].includes(rombel)) {
            daftarRombel[tingkat].push(rombel);
        }
    });

    Object.keys(daftarRombel).forEach(function (tingkat) {
        daftarRombel[tingkat].sort();
    });

    // MENGATUR PILIHAN ROMBEL ASAL
    function aturRombelAsal() {
        const kelas = kelasAsal.value;

        rombelAsal.innerHTML = '<option value="semua">Semua Rombel</option>';

        (daftarRombel[kelas] || []).forEach(function (rombel) {
            rombelAsal.innerHTML += `<option value="${rombel}">${rombel}</option>`;
        });
    }

    // MENGATUR ROMBEL TUJUAN
    function aturRombelTujuan() {
        const kelas = kelasAsal.value;

        rombelTujuan.innerHTML = '';

        if (kelas === '7') {
            const tujuanList = daftarRombel['8'] || [];
            if (tujuanList.length === 0) {
                rombelTujuan.innerHTML = `<option value="8A">Kelas 8A</option>`;
            } else {
                tujuanList.forEach(function (rombel) {
                    rombelTujuan.innerHTML += `<option value="${rombel}">Kelas ${rombel}</option>`;
                });
            }
        } else if (kelas === '8') {
            const tujuanList = daftarRombel['9'] || [];
            if (tujuanList.length === 0) {
                rombelTujuan.innerHTML = `<option value="9A">Kelas 9A</option>`;
            } else {
                tujuanList.forEach(function (rombel) {
                    rombelTujuan.innerHTML += `<option value="${rombel}">Kelas ${rombel}</option>`;
                });
            }
        } else {
            rombelTujuan.innerHTML = `<option value="arsip">Lulus / Arsip</option>`;
        }

        perbaruiRingkasan();
    }

    // MENGAMBIL DATA SISWA YANG SESUAI FILTER
    function ambilSiswaTerfilter() {
        const kelas = kelasAsal.value;
        const rombel = rombelAsal.value;
        const gender = genderFilter.value;
        const keyword = searchInput.value.toLowerCase().trim();

        return rows.filter(function (row) {
            if (!row.isConnected) return false;

            const cocokKelas = row.dataset.kelas === kelas;
            const cocokRombel = rombel === 'semua' || row.dataset.rombel === rombel;
            const cocokGender = gender === 'semua' || row.dataset.gender === gender;
            const cocokCari = row.textContent.toLowerCase().includes(keyword);

            return cocokKelas && cocokRombel && cocokGender && cocokCari;
        });
    }

    // FILTER TABEL
    function filterSiswa() {
        const hasil = ambilSiswaTerfilter();

        rows.forEach(function (row) {
            row.style.display = hasil.includes(row) ? '' : 'none';

            if (!hasil.includes(row)) {
                row.querySelector('.student-select').checked = false;
            }
        });

        hasil.forEach(function (row, index) {
            row.querySelector('.student-number').textContent = index + 1;
            row.querySelector('.destination-cell').innerHTML =
                kelasAsal.value === '9'
                    ? '<span class="graduation-badge">Lulus / Arsip</span>'
                    : rombelTujuan.value;
        });

        emptyState.style.display = hasil.length === 0 ? 'block' : 'none';

        document.getElementById('totalDitemukan').textContent =
            hasil.length + ' Siswa';

        selectAll.checked = hasil.length > 0 &&
            hasil.every(row => row.querySelector('.student-select').checked);

        perbaruiRingkasan();
    }

    // MEMPERBARUI RINGKASAN
    function perbaruiRingkasan() {
        const hasil = ambilSiswaTerfilter();

        const jumlahDipilih = hasil.filter(function (row) {
            return row.querySelector('.student-select').checked;
        }).length;

        const kelas = kelasAsal.value;

        document.getElementById('summaryFound').textContent = hasil.length;
        document.getElementById('summarySelected').textContent = jumlahDipilih;
        document.getElementById('summaryOrigin').textContent = 'Kelas ' + kelas;

        document.getElementById('summaryDestination').textContent =
            kelas === '9' ? 'Lulus / Arsip' : rombelTujuan.value;

        document.getElementById('btnOpenConfirmation').disabled =
            jumlahDipilih === 0;

        document.getElementById('processButtonText').textContent =
            kelas === '9'
                ? 'Proses Kelulusan & Arsip'
                : 'Proses Kenaikan Kelas';
    }

    // PERUBAHAN FILTER
    kelasAsal.addEventListener('change', function () {
        aturRombelAsal();
        aturRombelTujuan();
        filterSiswa();
    });

    rombelAsal.addEventListener('change', filterSiswa);
    genderFilter.addEventListener('change', filterSiswa);
    searchInput.addEventListener('input', filterSiswa);

    rombelTujuan.addEventListener('change', function () {
        filterSiswa();
    });

    // PILIH SEMUA SISWA
    selectAll.addEventListener('change', function () {
        const hasil = ambilSiswaTerfilter();

        hasil.forEach(function (row) {
            row.querySelector('.student-select').checked = selectAll.checked;
        });

        perbaruiRingkasan();
    });

    // PILIH SISWA SATU PER SATU
    tableBody.addEventListener('change', function (event) {
        if (event.target.classList.contains('student-select')) {
            const hasil = ambilSiswaTerfilter();

            selectAll.checked = hasil.length > 0 &&
                hasil.every(row => row.querySelector('.student-select').checked);

            perbaruiRingkasan();
        }
    });

    // BUKA MODAL KONFIRMASI
    document.getElementById('btnOpenConfirmation').addEventListener('click', function () {
        const hasil = ambilSiswaTerfilter();

        siswaTerpilihUntukDiproses = hasil.filter(function (row) {
            return row.querySelector('.student-select').checked;
        });

        if (siswaTerpilihUntukDiproses.length === 0) return;

        const kelas = kelasAsal.value;
        const tujuan = kelas === '9' ? 'Lulus / Arsip' : rombelTujuan.value;

        document.getElementById('confirmationCount').textContent =
            siswaTerpilihUntukDiproses.length + ' Siswa';

        document.getElementById('confirmationOrigin').textContent =
            'Kelas ' + kelas;

        document.getElementById('confirmationDestination').textContent =
            tujuan;

        document.getElementById('confirmationTitle').textContent =
            kelas === '9'
                ? 'Konfirmasi Kelulusan Siswa'
                : 'Konfirmasi Kenaikan Kelas';

        document.getElementById('confirmationDescription').textContent =
            kelas === '9'
                ? 'Siswa yang dipilih akan ditandai lulus dan dipindahkan ke arsip.'
                : 'Siswa yang dipilih akan dipindahkan ke kelas tujuan.';

        modal.classList.add('show');
    });

    // TUTUP MODAL
    function tutupModal() {
        modal.classList.remove('show');
    }

    document.getElementById('btnCancelPromotion').addEventListener('click', tutupModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) tutupModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') tutupModal();
    });

    // PROSES KENAIKAN KELAS / KELULUSAN KE DATABASE
    btnConfirmPromotion.addEventListener('click', async function () {
        if (siswaTerpilihUntukDiproses.length === 0) return;

        const kelas = kelasAsal.value;
        const tujuan = rombelTujuan.value;
        const siswaIds = siswaTerpilihUntukDiproses.map(row => row.dataset.id).filter(Boolean);

        btnConfirmPromotion.disabled = true;

        try {
            const response = await fetch(urlProsesKenaikan, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    kelas_asal: kelas,
                    rombel_tujuan: tujuan,
                    siswa_ids: siswaIds
                })
            });

            const hasil = await response.json();
            if (!response.ok) {
                throw new Error(hasil.message || 'Gagal memproses kenaikan kelas.');
            }

            siswaTerpilihUntukDiproses.forEach(function (row) {
                row.querySelector('.student-select').checked = false;

                if (kelas === '9') {
                    row.remove();
                } else {
                    row.dataset.kelas = kelas === '7' ? '8' : '9';
                    row.dataset.rombel = tujuan;

                    const badge = row.querySelector('.promotion-class-badge');
                    if (badge) badge.textContent = tujuan;
                }
            });

            tutupModal();

            const jumlah = siswaTerpilihUntukDiproses.length;
            document.getElementById('promotionToastMessage').textContent =
                hasil.message || (
                    kelas === '9'
                        ? jumlah + ' siswa berhasil diproses ke arsip kelulusan.'
                        : jumlah + ' siswa berhasil dinaikkan ke ' + tujuan + '.'
                );

            toast.classList.add('show');

            setTimeout(function () {
                toast.classList.remove('show');
            }, 3500);

            siswaTerpilihUntukDiproses = [];
            selectAll.checked = false;

            filterSiswa();
        } catch (error) {
            alert(error.message);
        } finally {
            btnConfirmPromotion.disabled = false;
        }
    });

    // INISIALISASI HALAMAN
    aturRombelAsal();
    aturRombelTujuan();
    filterSiswa();

});
</script>
@endpush