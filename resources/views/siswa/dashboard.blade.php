@extends('layouts.app')

@section('title', 'Dashboard Siswa | StarPoin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">
@endpush

@section('content')

@php
    $namaSiswa = $siswa->nama_lengkap ?? 'Siswa';
    $nisnSiswa = !empty($siswa->nisn) ? $siswa->nisn : ($siswa->induk ?? '-');
    $statusSiswa = strtolower((string) ($siswa->status ?? 'aktif')) === 'aktif';

    if ($sisaPoin >= 275) {
        $predikat = 'Sangat Baik';
    } elseif ($sisaPoin >= 250) {
        $predikat = 'Baik';
    } elseif ($sisaPoin >= 200) {
        $predikat = 'Cukup Baik';
    } else {
        $predikat = 'Perlu Pembinaan';
    }
@endphp

<div class="student-portal">

    <!-- NAVBAR KHUSUS SISWA -->
    <header class="student-navbar">
        <div class="student-navbar-brand">
            <div class="student-brand-icon">
                <i class="fa-solid fa-star"></i>
            </div>

            <div>
                <h2>StarPoin</h2>
                <span>Portal Siswa</span>
            </div>
        </div>

        <div class="student-navbar-right">
            <div class="student-navbar-profile">
                <div class="student-navbar-avatar">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>

                <div class="student-navbar-name">
                    <strong>{{ $namaSiswa }}</strong>
                    <span>Siswa</span>
                </div>
            </div>

            <button type="button" class="student-logout-btn"
                onclick="bukaModalKeluarSiswa()">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Keluar</span>
            </button>
        </div>
    </header>


    <!-- KONTEN DASHBOARD -->
    <main class="student-dashboard-content">

        <!-- SAPAAN -->
        <div class="student-welcome">
            <div>
                <span class="student-welcome-label">DASHBOARD SISWA</span>
                <h1>Halo, {{ $namaSiswa }}! 👋</h1>
                <p>Terus semangat berbuat baik dan raih prestasi terbaikmu!</p>
            </div>

            <div class="student-welcome-decoration">
                <i class="fa-solid fa-sun"></i>
            </div>
        </div>


        <!-- PROFIL DAN SISA POIN -->
        <section class="student-profile-card">

            <div class="student-profile-information">

                <div class="student-profile-avatar">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>

                <div class="student-profile-detail">
                    <span class="student-active-badge">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ $statusSiswa ? 'Siswa Aktif' : 'Nonaktif / Arsip' }}
                    </span>

                    <h2>{{ $namaSiswa }}</h2>

                    <div class="student-identity">
                        <span>
                            <i class="fa-solid fa-id-card"></i>
                            NISN: {{ $nisnSiswa }}
                        </span>

                        <span>
                            <i class="fa-solid fa-school"></i>
                            {{ $namaKelas }}
                        </span>
                    </div>
                </div>

            </div>

            <div class="student-final-point">

                <div class="student-final-point-content">
                    <span class="student-final-label">SISA POIN AKHIR</span>

                    <div class="student-final-number">
                        <strong>{{ number_format($sisaPoin ?? 250, 0, ',', '.') }}</strong>
                        <span>/ 250 Poin Awal</span>
                    </div>

                    <div class="student-final-status">
                        <i class="fa-solid fa-circle-check"></i>
                        Predikat: {{ $predikat }}
                    </div>
                </div>

                <div class="student-final-star">
                    <i class="fa-solid fa-star"></i>
                </div>

            </div>

        </section>


        <!-- RINGKASAN POIN -->
        <section class="student-stat-grid">

            <!-- PRESTASI -->
            <div class="student-stat-card achievement">

                <div class="student-stat-information">
                    <span class="student-stat-title">
                        Total Bonus Prestasi
                    </span>

                    <div class="student-stat-number positive">
                        +{{ number_format($totalPoinPrestasi ?? 0, 0, ',', '.') }} <span>Poin</span>
                    </div>

                    <span class="student-stat-count">
                        <i class="fa-solid fa-award"></i>
                        {{ $totalPrestasi ?? 0 }} Kejadian
                    </span>

                    <p>Poin tambahan yang kamu peroleh dari kegiatan positif.</p>
                </div>

                <div class="student-stat-icon">
                    <i class="fa-solid fa-trophy"></i>
                </div>

            </div>


            <!-- PELANGGARAN -->
            <div class="student-stat-card violation">

                <div class="student-stat-information">
                    <span class="student-stat-title">
                        Total Pengurangan Poin
                    </span>

                    <div class="student-stat-number negative">
                        -{{ number_format($totalPoinPelanggaran ?? 0, 0, ',', '.') }} <span>Poin</span>
                    </div>

                    <span class="student-stat-count">
                        <i class="fa-solid fa-clipboard-list"></i>
                        {{ $totalPelanggaran ?? 0 }} Kejadian
                    </span>

                    <p>Poin yang dikurangi karena pelanggaran tata tertib.</p>
                </div>

                <div class="student-stat-icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

            </div>

        </section>


        <!-- RIWAYAT POIN -->
        <section class="student-history-card">

            <div class="student-history-header">

                <div>
                    <h3>Catatan & Riwayat Poin</h3>
                    <p>Lihat perkembangan prestasi dan catatan pelanggaranmu.</p>
                </div>

                <div class="student-history-filter">
                    <button type="button" class="active"
                        onclick="filterRiwayatSiswa('semua', this)">
                        Semua
                    </button>

                    <button type="button"
                        onclick="filterRiwayatSiswa('prestasi', this)">
                        Prestasi
                    </button>

                    <button type="button"
                        onclick="filterRiwayatSiswa('pelanggaran', this)">
                        Pelanggaran
                    </button>

                    <div class="student-month-wrapper">
                        <select id="studentMonthFilter" class="student-month-select"
                            aria-label="Filter bulan riwayat"
                            onchange="gantiBulanRiwayatSiswa(this.value)">
                            <option value="semua">Semua Bulan</option>
                            @foreach ([
                                '01' => 'Januari',
                                '02' => 'Februari',
                                '03' => 'Maret',
                                '04' => 'April',
                                '05' => 'Mei',
                                '06' => 'Juni',
                                '07' => 'Juli',
                                '08' => 'Agustus',
                                '09' => 'September',
                                '10' => 'Oktober',
                                '11' => 'November',
                                '12' => 'Desember',
                            ] as $blnAngka => $blnNama)
                                <option value="{{ date('Y') }}-{{ $blnAngka }}">{{ $blnNama }} {{ date('Y') }}</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down student-month-chevron"></i>
                    </div>
                </div>

            </div>


            <!-- DAFTAR RIWAYAT -->
            <div class="student-history-list" id="studentHistoryList">

                @forelse ($riwayatTransaksi as $trx)
                    @php
                        $jenisRaw = strtolower(trim((string) ($trx->jenis ?? '')));
                        $isPrestasi = in_array($jenisRaw, ['apresiasi', 'prestasi'], true);
                        $kategoriFilter = $isPrestasi ? 'prestasi' : 'pelanggaran';
                        $poinAbs = abs((int) ($trx->poin ?? 0));
                        $judulCatatan = $trx->keterangan
                            ?? $trx->catatan
                            ?? $trx->nama_jenis
                            ?? ($isPrestasi ? 'Catatan Prestasi' : 'Catatan Pelanggaran');

                        $tanggalObj = null;
                        if (!empty($trx->tanggal_transaksi)) {
                            $tanggalObj = \Carbon\Carbon::parse($trx->tanggal_transaksi);
                        } elseif (!empty($trx->dibuat_pada)) {
                            $tanggalObj = \Carbon\Carbon::parse($trx->dibuat_pada);
                        }

                        $bulanKey = $tanggalObj ? $tanggalObj->format('Y-m') : 'lainnya';
                        $bulanLabel = $tanggalObj ? $tanggalObj->translatedFormat('F Y') : 'Tanpa Tanggal';
                        $tanggalTampil = $tanggalObj ? $tanggalObj->translatedFormat('d F Y') : '-';
                    @endphp

                    <div class="student-history-item"
                        data-jenis="{{ $kategoriFilter }}"
                        data-bulan="{{ $bulanKey }}"
                        data-bulan-label="{{ $bulanLabel }}">

                        <div class="student-history-icon {{ $isPrestasi ? 'achievement' : 'violation' }}">
                            <i class="fa-solid {{ $isPrestasi ? 'fa-trophy' : 'fa-triangle-exclamation' }}"></i>
                        </div>

                        <div class="student-history-detail">
                            <span class="student-history-badge {{ $isPrestasi ? 'achievement' : 'violation' }}">
                                {{ $isPrestasi ? 'PRESTASI' : 'PELANGGARAN' }}
                            </span>

                            <h4 class="student-history-title {{ $isPrestasi ? 'is-prestasi' : 'is-pelanggaran' }}">
                                {{ $judulCatatan }}
                            </h4>

                            <p>
                                <i class="fa-regular fa-calendar"></i>
                                {{ $tanggalTampil }} · {{ $bulanLabel }}
                            </p>
                        </div>

                        <div class="student-history-point {{ $isPrestasi ? 'positive' : 'negative' }}">
                            <strong>{{ $isPrestasi ? '+' : '-' }}{{ number_format($poinAbs, 0, ',', '.') }}</strong>
                            <span>{{ $isPrestasi ? 'Poin Tambahan' : 'Poin Dikurangi' }}</span>
                        </div>

                    </div>
                @empty
                    <div class="student-history-empty" id="studentHistoryInitialEmpty" style="display: flex;">
                        <i class="fa-solid fa-folder-open"></i>
                        <strong>Belum Ada Riwayat</strong>
                        <p>Belum ada catatan poin untuk akun ini.</p>
                    </div>
                @endforelse

            </div>


            <!-- KOSONG SAAT FILTER -->
            <div class="student-history-empty" id="studentHistoryEmpty"
                style="display: none;">
                <i class="fa-solid fa-folder-open"></i>
                <strong>Belum Ada Riwayat</strong>
                <p>Belum ada catatan pada filter kategori atau bulan ini.</p>
            </div>


            <!-- PAGINATION (10 RIWAYAT PER HALAMAN) -->
            <div id="studentHistoryPagination" class="student-history-pagination" style="display: none;">
                <span id="studentPaginationInfo" class="student-pagination-info"></span>
                <div id="studentPaginationButtons" class="student-pagination-buttons"></div>
            </div>

        </section>


        <!-- FOOTER -->
        <footer class="student-footer">
            <div>
                <i class="fa-solid fa-star"></i>
                <strong>StarPoin SMPIT Nurul Fikri</strong>
            </div>

            <p>
                Membangun karakter, menghargai prestasi,
                membentuk generasi berakhlak mulia.
            </p>
        </footer>

    </main>

</div>


<!-- MODAL KONFIRMASI KELUAR -->
<div class="student-logout-overlay" id="studentLogoutModal">

    <div class="student-logout-modal">

        <div class="student-logout-icon">
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>

        <h3>Keluar dari Akun?</h3>

        <p>
            Apakah kamu yakin ingin keluar dari portal siswa StarPoin?
        </p>

        <div class="student-logout-actions">
            <button type="button" class="student-cancel-logout"
                onclick="tutupModalKeluarSiswa()">
                Batal
            </button>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="student-confirm-logout">
                    Ya, Keluar
                </button>
            </form>
        </div>

    </div>

</div>


<script>
    const PER_HALAMAN_RIWAYAT = 10;
    let kategoriAktif = 'semua';
    let bulanAktif = 'semua';
    let halamanAktif = 1;

    function isiOpsiBulanRiwayat() {
        const selectBulan = document.getElementById('studentMonthFilter');
        const items = Array.from(document.querySelectorAll('.student-history-item'));
        if (!selectBulan || items.length === 0) return;

        const existingValues = new Set(
            Array.from(selectBulan.options).map(function (opt) { return opt.value; })
        );

        const mapBulan = new Map();
        items.forEach(function (item) {
            const key = item.dataset.bulan;
            const label = item.dataset.bulanLabel;
            if (key && key !== 'lainnya' && !existingValues.has(key) && !mapBulan.has(key)) {
                mapBulan.set(key, label);
            }
        });

        Array.from(mapBulan.keys()).sort().reverse().forEach(function (key) {
            const opt = document.createElement('option');
            opt.value = key;
            opt.textContent = mapBulan.get(key);
            selectBulan.appendChild(opt);
        });
    }

    function renderRiwayatDanPagination() {
        const items = Array.from(document.querySelectorAll('.student-history-item'));
        const pesanKosong = document.getElementById('studentHistoryEmpty');
        const paginationWrap = document.getElementById('studentHistoryPagination');
        const paginationInfo = document.getElementById('studentPaginationInfo');
        const paginationButtons = document.getElementById('studentPaginationButtons');

        if (items.length === 0) {
            if (paginationWrap) paginationWrap.style.display = 'none';
            return;
        }

        const cocokFilter = items.filter(function (item) {
            const cocokKategori = kategoriAktif === 'semua' || item.dataset.jenis === kategoriAktif;
            const cocokBulan = bulanAktif === 'semua' || item.dataset.bulan === bulanAktif;
            return cocokKategori && cocokBulan;
        });

        const totalData = cocokFilter.length;
        const totalHalaman = Math.max(1, Math.ceil(totalData / PER_HALAMAN_RIWAYAT));

        if (halamanAktif > totalHalaman) {
            halamanAktif = totalHalaman;
        }

        const mulaiIdx = (halamanAktif - 1) * PER_HALAMAN_RIWAYAT;
        const akhirIdx = mulaiIdx + PER_HALAMAN_RIWAYAT;

        items.forEach(function (item) {
            item.style.display = 'none';
        });

        cocokFilter.slice(mulaiIdx, akhirIdx).forEach(function (item) {
            item.style.display = 'flex';
        });

        if (pesanKosong) {
            pesanKosong.style.display = totalData === 0 ? 'flex' : 'none';
        }

        if (paginationWrap && paginationInfo && paginationButtons) {
            if (totalData === 0) {
                paginationWrap.style.display = 'none';
            } else {
                paginationWrap.style.display = 'flex';
                paginationInfo.textContent =
                    `Menampilkan ${mulaiIdx + 1}–${Math.min(akhirIdx, totalData)} dari ${totalData} riwayat (Halaman ${halamanAktif} dari ${totalHalaman})`;

                paginationButtons.innerHTML = '';

                const btnPrev = document.createElement('button');
                btnPrev.type = 'button';
                btnPrev.textContent = '← Sebelumnya';
                btnPrev.disabled = halamanAktif === 1;
                btnPrev.style.cssText = 'padding:6px 12px;border-radius:8px;border:1px solid #E8EAF2;background:#FFFFFF;color:#252641;font-family:"Plus Jakarta Sans",sans-serif;font-size:10px;font-weight:700;cursor:' + (halamanAktif === 1 ? 'not-allowed' : 'pointer') + ';opacity:' + (halamanAktif === 1 ? '0.5' : '1');
                btnPrev.addEventListener('click', function () {
                    if (halamanAktif > 1) {
                        halamanAktif--;
                        renderRiwayatDanPagination();
                    }
                });
                paginationButtons.appendChild(btnPrev);

                for (let p = 1; p <= totalHalaman; p++) {
                    const btnPage = document.createElement('button');
                    btnPage.type = 'button';
                    btnPage.textContent = String(p);
                    const aktif = p === halamanAktif;
                    btnPage.style.cssText = 'min-width:30px;height:30px;padding:0 8px;border-radius:8px;border:1px solid ' + (aktif ? '#30318B' : '#E8EAF2') + ';background:' + (aktif ? '#30318B' : '#FFFFFF') + ';color:' + (aktif ? '#FFFFFF' : '#252641') + ';font-family:"Plus Jakarta Sans",sans-serif;font-size:10px;font-weight:700;cursor:pointer;';
                    btnPage.addEventListener('click', function () {
                        halamanAktif = p;
                        renderRiwayatDanPagination();
                    });
                    paginationButtons.appendChild(btnPage);
                }

                const btnNext = document.createElement('button');
                btnNext.type = 'button';
                btnNext.textContent = 'Berikutnya →';
                btnNext.disabled = halamanAktif === totalHalaman;
                btnNext.style.cssText = 'padding:6px 12px;border-radius:8px;border:1px solid #E8EAF2;background:#FFFFFF;color:#252641;font-family:"Plus Jakarta Sans",sans-serif;font-size:10px;font-weight:700;cursor:' + (halamanAktif === totalHalaman ? 'not-allowed' : 'pointer') + ';opacity:' + (halamanAktif === totalHalaman ? '0.5' : '1');
                btnNext.addEventListener('click', function () {
                    if (halamanAktif < totalHalaman) {
                        halamanAktif++;
                        renderRiwayatDanPagination();
                    }
                });
                paginationButtons.appendChild(btnNext);
            }
        }
    }

    function filterRiwayatSiswa(jenis, tombol) {
        kategoriAktif = jenis;
        halamanAktif = 1;

        document.querySelectorAll('.student-history-filter button').forEach(function (btn) {
            btn.classList.remove('active');
        });

        if (tombol) {
            tombol.classList.add('active');
        }

        renderRiwayatDanPagination();
    }

    function gantiBulanRiwayatSiswa(bulan) {
        bulanAktif = bulan || 'semua';
        halamanAktif = 1;
        renderRiwayatDanPagination();
    }

    document.addEventListener('DOMContentLoaded', function () {
        isiOpsiBulanRiwayat();
        renderRiwayatDanPagination();
    });

    function bukaModalKeluarSiswa() {
        document.getElementById('studentLogoutModal').classList.add('show');
    }

    function tutupModalKeluarSiswa() {
        document.getElementById('studentLogoutModal').classList.remove('show');
    }

    document.getElementById('studentLogoutModal').addEventListener('click', function (event) {
        if (event.target === this) {
            tutupModalKeluarSiswa();
        }
    });
</script>

@endsection