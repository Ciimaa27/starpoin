@extends('layouts.app')

@section('title', 'Laporan Akhir Poin Siswa | StarPoin')
@section('page-title', 'Laporan Akhir Poin Siswa')
@section('page-subtitle', 'Unduh rekapitulasi sisa poin serta predikat karakter siswa per kelas')

@section('content')
@php
    $laporanSiswa = $laporanSiswa ?? collect();
    $daftarTingkat = $daftarTingkat ?? collect();

    $resolvePredikat = function (int $poin): array {
        if ($poin <= 100) {
            return ['key' => 'needs-guidance', 'class' => 'needs-guidance', 'label' => 'Perlu Pembinaan'];
        }
        if ($poin <= 250) {
            return ['key' => 'enough', 'class' => 'enough', 'label' => 'Cukup'];
        }
        if ($poin <= 550) {
            return ['key' => 'good', 'class' => 'good', 'label' => 'Baik'];
        }
        return ['key' => 'very-good', 'class' => 'very-good', 'label' => 'Sangat Baik'];
    };
@endphp

<div class="report-wrapper">
    <!-- BAGIAN TANGGAL -->
    <div class="report-top-info">
        <div class="report-breadcrumb">
            <span>Menu Utama</span>
            <i class="fa-solid fa-chevron-right"></i>
            <strong>Laporan</strong>
        </div>

        <div class="report-date">
            <i class="fa-regular fa-calendar"></i>
            <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
        </div>
    </div>

    <!-- FILTER DAN PENCARIAN -->
    <div class="report-filter-card">
        <div class="report-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchSiswa" placeholder="Cari NIS, NISN, atau Nama Siswa...">
        </div>

        <!-- FILTER KELAS -->
        <div class="report-class-filter">
            <i class="fa-solid fa-filter"></i>
            <select id="filterKelas">
                <option value="">Semua Kelas</option>
                @forelse ($daftarTingkat as $tingkat)
                    <option value="{{ $tingkat }}">Kelas {{ $tingkat }}</option>
                @empty
                    <option value="VII">Kelas VII</option>
                    <option value="VIII">Kelas VIII</option>
                    <option value="IX">Kelas IX</option>
                @endforelse
            </select>
        </div>

        <!-- FILTER POIN DAN PREDIKAT -->
        <div class="report-class-filter">
            <i class="fa-solid fa-arrow-down-wide-short"></i>
            <select id="filterPoinPredikat">
                <option value="">Semua Predikat</option>
                <option value="terendah">Poin Paling Rendah</option>
                <option value="tertinggi">Poin Paling Tinggi</option>
                <option value="needs-guidance">Perlu Pembinaan (&le; 100)</option>
                <option value="enough">Cukup (101&ndash;250)</option>
                <option value="good">Baik (251&ndash;550)</option>
                <option value="very-good">Sangat Baik (&gt; 550)</option>
            </select>
        </div>

        <button type="button" class="report-btn-search" id="btnCari">
            <i class="fa-solid fa-magnifying-glass"></i>
            Cari
        </button>

        <button type="button" class="report-btn-reset" id="btnReset">
            Reset Filter
        </button>
    </div>

    <!-- KARTU DATA LAPORAN -->
    <div class="report-data-card">
        <div class="report-card-header">
            <div>
                <div class="report-title-row">
                    <h2>Daftar Sisa Poin Siswa</h2>
                    <span class="report-total-badge" id="totalSiswa">{{ $laporanSiswa->count() }} Siswa</span>
                </div>
                <p>Rekap saldo akhir poin kedisiplinan dan karakter siswa</p>
            </div>

            <button type="button" class="report-btn-export" id="btnExport">
                <i class="fa-solid fa-file-excel"></i>
                Download Excel
            </button>
        </div>

        <!-- TABEL -->
        <div class="report-table-container">
            <table class="report-table">
                <thead>
                    <tr>
                        <th class="text-center">NO</th>
                        <th>NIS / NISN</th>
                        <th>NAMA SISWA</th>
                        <th>KELAS</th>
                        <th>TOTAL PRESTASI (+)</th>
                        <th>TOTAL PELANGGARAN (-)</th>
                        <th>SISA POIN AKTIF</th>
                        <th>PREDIKAT KARAKTER</th>
                    </tr>
                </thead>

                <tbody id="reportTableBody">
                    @foreach ($laporanSiswa as $index => $siswa)
                        @php
                            $totalPrestasi = (int) ($siswa->total_prestasi ?? 0);
                            $totalPelanggaran = (int) ($siswa->total_pelanggaran ?? 0);
                            $poinAktif = (int) ($siswa->poin_aktif ?? 0);
                            $predikat = $resolvePredikat($poinAktif);
                        @endphp
                        <tr
                            data-nis="{{ $siswa->nis }}"
                            data-nisn="{{ $siswa->nisn }}"
                            data-nama="{{ $siswa->nama_lengkap }}"
                            data-kelas="{{ $siswa->kelas_tampilan }}"
                            data-prestasi="{{ $totalPrestasi }}"
                            data-pelanggaran="{{ $totalPelanggaran }}"
                            data-poin="{{ $poinAktif }}"
                            data-predikat-key="{{ $predikat['key'] }}"
                            data-predikat-label="{{ $predikat['label'] }}"
                        >
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $siswa->nis_nisn }}</td>
                            <td class="report-student-name">{{ $siswa->nama_lengkap }}</td>
                            <td><span class="report-class-badge">{{ $siswa->kelas_tampilan }}</span></td>
                            <td>+{{ number_format($totalPrestasi, 0, ',', '.') }}</td>
                            <td>-{{ number_format($totalPelanggaran, 0, ',', '.') }}</td>
                            <td>
                                <span class="report-point-badge">
                                    <i class="fa-solid fa-star"></i>
                                    {{ number_format($poinAktif, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                <span class="report-predicate {{ $predikat['class'] }}">
                                    {{ $predikat['label'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- DATA KOSONG -->
            <div class="report-empty" id="reportEmpty" style="display: none;">
                <i class="fa-solid fa-folder-open"></i>
                <strong>Data siswa tidak ditemukan</strong>
                <span>Coba gunakan kata kunci atau filter yang berbeda.</span>
            </div>
        </div>

        <!-- PAGINATION -->
        <div class="report-pagination">
            <p id="reportPaginationInfo">
                @if ($laporanSiswa->count() > 0)
                    Menampilkan 1 sampai {{ min(10, $laporanSiswa->count()) }} dari {{ $laporanSiswa->count() }} siswa
                @else
                    Tidak ada data yang ditampilkan
                @endif
            </p>
            <div class="report-pagination-buttons" id="paginationButtons"></div>
        </div>
    </div>

    <!-- KETERANGAN -->
    <div class="report-note">
        <i class="fa-solid fa-circle-info"></i>
        <span>
            Predikat poin: Perlu Pembinaan (&le; 100), Cukup (101&ndash;250), Baik (251&ndash;550), Sangat Baik (&gt; 550).
            Sisa poin aktif merupakan saldo poin siswa setelah memperhitungkan poin prestasi dan poin pelanggaran yang tercatat.
        </span>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchSiswa');
    const filterKelas = document.getElementById('filterKelas');
    const filterPoinPredikat = document.getElementById('filterPoinPredikat');
    const btnCari = document.getElementById('btnCari');
    const btnReset = document.getElementById('btnReset');
    const btnExport = document.getElementById('btnExport');
    const tableBody = document.getElementById('reportTableBody');
    const emptyMessage = document.getElementById('reportEmpty');
    const totalSiswa = document.getElementById('totalSiswa');
    const paginationInfo = document.getElementById('reportPaginationInfo');
    const paginationButtons = document.getElementById('paginationButtons');

    const allRows = Array.from(tableBody.querySelectorAll('tr'));
    const rowsPerPage = 10;
    let filteredRows = [...allRows];
    let currentPage = 1;

    function getStudentPoints(row) {
        if (row.dataset.poin !== undefined && row.dataset.poin !== '') {
            return parseInt(row.dataset.poin, 10) || 0;
        }
        const pointElement = row.querySelector('.report-point-badge');
        return pointElement ? (parseInt(pointElement.innerText.replace(/[^\d-]/g, ''), 10) || 0) : 0;
    }

    function getStudentPrestasi(row) {
        return parseInt(row.dataset.prestasi, 10) || 0;
    }

    function getStudentPelanggaran(row) {
        return parseInt(row.dataset.pelanggaran, 10) || 0;
    }

    // Range predikat:
    // <= 100 : Perlu Pembinaan
    // 101 - 250 : Cukup
    // 251 - 550 : Baik
    // > 550 : Sangat Baik
    function getPredikatByPoints(poin) {
        const nilai = Number(poin) || 0;
        if (nilai <= 100) {
            return {
                key: 'needs-guidance',
                className: 'needs-guidance',
                label: 'Perlu Pembinaan',
                style: 'background:#FEE2E2;color:#991B1B;border:1px solid #FCA5A5;',
                tindakLanjut: 'Pembinaan khusus / koordinasi BK & ortu'
            };
        }
        if (nilai <= 250) {
            return {
                key: 'enough',
                className: 'enough',
                label: 'Cukup',
                style: 'background:#FEF3C7;color:#92400E;border:1px solid #FCD34D;',
                tindakLanjut: 'Pemantauan rutin wali kelas'
            };
        }
        if (nilai <= 550) {
            return {
                key: 'good',
                className: 'good',
                label: 'Baik',
                style: 'background:#DBEAFE;color:#1E40AF;border:1px solid #93C5FD;',
                tindakLanjut: 'Pertahankan kedisiplinan'
            };
        }
        return {
            key: 'very-good',
            className: 'very-good',
            label: 'Sangat Baik',
            style: 'background:#DCFCE7;color:#166534;border:1px solid #86EFAC;',
            tindakLanjut: 'Pertahankan & apresiasi prestasi'
        };
    }

    function syncRowPredicate(row) {
        const poin = getStudentPoints(row);
        const pred = getPredikatByPoints(poin);
        row.dataset.predikatKey = pred.key;
        row.dataset.predikatLabel = pred.label;

        const badge = row.querySelector('.report-predicate');
        if (badge) {
            badge.className = `report-predicate ${pred.className}`;
            badge.textContent = pred.label;
        }
        return pred;
    }

    allRows.forEach(syncRowPredicate);

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function filterData() {
        const keyword = searchInput.value.trim().toLowerCase();
        const selectedClass = filterKelas.value;
        const selectedFilter = filterPoinPredikat.value;
        const predicateKeys = ['needs-guidance', 'enough', 'good', 'very-good'];

        filteredRows = allRows.filter(function (row) {
            const nis = (row.dataset.nis || '').toLowerCase();
            const nisn = (row.dataset.nisn || '').toLowerCase();
            const nama = (row.dataset.nama || '').toLowerCase();
            const kelas = row.dataset.kelas || '';
            const pred = syncRowPredicate(row);

            const cocokKataKunci = !keyword || nis.includes(keyword) || nisn.includes(keyword) || nama.includes(keyword);
            const cocokKelas = !selectedClass || kelas.toLowerCase().startsWith(selectedClass.toLowerCase());
            const cocokPredikat = !predicateKeys.includes(selectedFilter) || pred.key === selectedFilter;

            return cocokKataKunci && cocokKelas && cocokPredikat;
        });

        if (selectedFilter === 'terendah') {
            filteredRows.sort(function (a, b) {
                return getStudentPoints(a) - getStudentPoints(b);
            });
        }

        if (selectedFilter === 'tertinggi') {
            filteredRows.sort(function (a, b) {
                return getStudentPoints(b) - getStudentPoints(a);
            });
        }

        currentPage = 1;
        renderTable();
    }

    function renderTable() {
        const total = filteredRows.length;
        const totalPages = Math.ceil(total / rowsPerPage);

        allRows.forEach(function (row) {
            row.style.display = 'none';
        });

        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = Math.min(startIndex + rowsPerPage, total);

        filteredRows.slice(startIndex, endIndex).forEach(function (row, index) {
            row.style.display = '';
            const noCell = row.querySelector('td:first-child');
            if (noCell) noCell.textContent = startIndex + index + 1;
        });

        totalSiswa.textContent = total + ' Siswa';

        if (total === 0) {
            emptyMessage.style.display = 'flex';
            paginationInfo.textContent = 'Tidak ada data yang ditampilkan';
        } else {
            emptyMessage.style.display = 'none';
            paginationInfo.textContent = `Menampilkan ${startIndex + 1} sampai ${endIndex} dari ${total} siswa`;
        }

        renderPagination(totalPages);
    }

    function getCompactPages(current, total) {
        if (total <= 5) {
            return Array.from({ length: total }, (_, i) => i + 1);
        }

        const pages = new Set([1, total, current - 1, current, current + 1]);
        const sorted = Array.from(pages)
            .filter(p => p >= 1 && p <= total)
            .sort((a, b) => a - b);

        const result = [];
        let prev = 0;

        for (const page of sorted) {
            if (prev && page - prev > 1) {
                result.push('...');
            }
            result.push(page);
            prev = page;
        }

        return result;
    }

    function renderPagination(totalPages) {
        paginationButtons.innerHTML = '';
        if (totalPages <= 1) return;

        const prevButton = document.createElement('button');
        prevButton.type = 'button';
        prevButton.className = 'page-btn page-prev';
        prevButton.innerHTML = '<i class="fa-solid fa-chevron-left"></i>';
        prevButton.disabled = currentPage === 1;
        prevButton.addEventListener('click', function () {
            if (currentPage > 1) {
                currentPage--;
                renderTable();
            }
        });
        paginationButtons.appendChild(prevButton);

        getCompactPages(currentPage, totalPages).forEach(function (item) {
            if (item === '...') {
                const dots = document.createElement('span');
                dots.className = 'page-dots';
                dots.textContent = '...';
                dots.style.padding = '0 6px';
                dots.style.color = '#64748B';
                paginationButtons.appendChild(dots);
                return;
            }

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'page-btn' + (item === currentPage ? ' active' : '');
            button.textContent = item;
            button.addEventListener('click', function () {
                currentPage = item;
                renderTable();
            });
            paginationButtons.appendChild(button);
        });

        const nextButton = document.createElement('button');
        nextButton.type = 'button';
        nextButton.className = 'page-btn page-next';
        nextButton.innerHTML = '<i class="fa-solid fa-chevron-right"></i>';
        nextButton.disabled = currentPage === totalPages;
        nextButton.addEventListener('click', function () {
            if (currentPage < totalPages) {
                currentPage++;
                renderTable();
            }
        });
        paginationButtons.appendChild(nextButton);
    }

    btnCari.addEventListener('click', filterData);

    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') filterData();
    });

    filterKelas.addEventListener('change', filterData);
    filterPoinPredikat.addEventListener('change', filterData);

    btnReset.addEventListener('click', function () {
        searchInput.value = '';
        filterKelas.value = '';
        filterPoinPredikat.value = '';
        filteredRows = [...allRows];
        currentPage = 1;
        renderTable();
    });

    btnExport.addEventListener('click', function () {
        if (filteredRows.length === 0) {
            alert('Tidak ada data siswa untuk diekspor.');
            return;
        }

        const now = new Date();
        const tanggalCetak = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
        const jamCetak = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit'
        });

        const labelKelas = filterKelas.value ? `Kelas ${filterKelas.value}` : 'Semua Kelas';
        const labelFilter = filterPoinPredikat.options[filterPoinPredikat.selectedIndex]?.text || 'Semua Predikat';
        const kataKunci = searchInput.value.trim() || '-';

        let totalPoin = 0;
        let totalSemuaPrestasi = 0;
        let totalSemuaPelanggaran = 0;
        let maxPoin = -Infinity;
        let minPoin = Infinity;
        const rekapPredikat = {
            sangatBaik: 0,
            baik: 0,
            cukup: 0,
            perluPembinaan: 0
        };

        const rowsHtml = filteredRows.map(function (row, index) {
            const nis = (row.dataset.nis || '').trim() || '-';
            const nisn = (row.dataset.nisn || '').trim() || '-';
            const nama = (row.dataset.nama || '').trim() || '-';
            const kelas = (row.dataset.kelas || '').trim() || '-';
            const prestasi = getStudentPrestasi(row);
            const pelanggaran = getStudentPelanggaran(row);
            const poin = getStudentPoints(row);
            const info = getPredikatByPoints(poin);
            const bgRow = index % 2 === 1 ? '#F8FAFC' : '#FFFFFF';

            totalPoin += poin;
            totalSemuaPrestasi += prestasi;
            totalSemuaPelanggaran += pelanggaran;
            if (poin > maxPoin) maxPoin = poin;
            if (poin < minPoin) minPoin = poin;

            if (info.key === 'very-good') rekapPredikat.sangatBaik++;
            else if (info.key === 'good') rekapPredikat.baik++;
            else if (info.key === 'enough') rekapPredikat.cukup++;
            else rekapPredikat.perluPembinaan++;

            return `
                <tr style="background:${bgRow};">
                    <td style="border:1px solid #CBD5E1;padding:7px 8px;text-align:center;">${index + 1}</td>
                    <td style="border:1px solid #CBD5E1;padding:7px 8px;text-align:center;mso-number-format:'\\@';">${escapeHtml(nis)}</td>
                    <td style="border:1px solid #CBD5E1;padding:7px 8px;text-align:center;mso-number-format:'\\@';">${escapeHtml(nisn)}</td>
                    <td style="border:1px solid #CBD5E1;padding:7px 8px;font-weight:600;color:#0F172A;">${escapeHtml(nama)}</td>
                    <td style="border:1px solid #CBD5E1;padding:7px 8px;text-align:center;">${escapeHtml(kelas)}</td>
                    <td style="border:1px solid #CBD5E1;padding:7px 8px;text-align:right;font-weight:700;color:#15803D;mso-number-format:'+#,##0';">${prestasi}</td>
                    <td style="border:1px solid #CBD5E1;padding:7px 8px;text-align:right;font-weight:700;color:#B91C1C;mso-number-format:'-#,##0';">${pelanggaran}</td>
                    <td style="border:1px solid #CBD5E1;padding:7px 8px;text-align:right;font-weight:700;color:#0F172A;mso-number-format:'#,##0';">${poin}</td>
                    <td style="border:1px solid #CBD5E1;padding:7px 8px;text-align:center;">
                        <span style="display:inline-block;padding:2px 9px;border-radius:999px;font-size:10.5px;font-weight:700;${info.style}">
                            ${escapeHtml(info.label)}
                        </span>
                    </td>
                    <td style="border:1px solid #CBD5E1;padding:7px 8px;color:#475569;font-size:11px;">${escapeHtml(info.tindakLanjut)}</td>
                </tr>
            `;
        }).join('');

        const jumlahSiswa = filteredRows.length;
        const rataRataPoin = (totalPoin / jumlahSiswa).toFixed(1).replace('.', ',');

        const excelHtml = `
            <html xmlns:o="urn:schemas-microsoft-com:office:office"
                  xmlns:x="urn:schemas-microsoft-com:office:excel"
                  xmlns="http://www.w3.org/TR/REC-html40">
            <head>
                <meta charset="UTF-8">
            </head>
            <body style="font-family:Calibri, Arial, sans-serif;color:#1E293B;">
                <table style="border-collapse:collapse;width:100%;margin-bottom:10px;">
                    <tr>
                        <td colspan="10" style="background:#3730A3;color:#FFFFFF;font-size:15px;font-weight:700;padding:11px 14px;border:1px solid #312E81;">
                            STARPOIN — LAPORAN AKHIR SISA POIN &amp; PREDIKAT KARAKTER SISWA
                        </td>
                    </tr>
                    <tr>
                        <td colspan="10" style="background:#EEF2FF;color:#312E81;font-size:11px;padding:7px 14px;border:1px solid #C7D2FE;">
                            <strong>Tanggal Cetak:</strong> ${escapeHtml(tanggalCetak)} (${escapeHtml(jamCetak)} WITA) &nbsp;|&nbsp;
                            <strong>Filter Kelas:</strong> ${escapeHtml(labelKelas)} &nbsp;|&nbsp;
                            <strong>Filter Predikat/Urutan:</strong> ${escapeHtml(labelFilter)} &nbsp;|&nbsp;
                            <strong>Pencarian:</strong> ${escapeHtml(kataKunci)}
                        </td>
                    </tr>
                </table>

                <table style="border-collapse:collapse;width:100%;margin-bottom:12px;font-size:11px;">
                    <tr style="background:#F8FAFC;">
                        <td style="border:1px solid #CBD5E1;padding:6px 10px;"><strong>Jumlah Siswa:</strong> ${jumlahSiswa}</td>
                        <td style="border:1px solid #CBD5E1;padding:6px 10px;background:#F0FDF4;color:#166534;"><strong>Total Prestasi (+):</strong> +${totalSemuaPrestasi}</td>
                        <td style="border:1px solid #CBD5E1;padding:6px 10px;background:#FEF2F2;color:#991B1B;"><strong>Total Pelanggaran (-):</strong> -${totalSemuaPelanggaran}</td>
                        <td style="border:1px solid #CBD5E1;padding:6px 10px;"><strong>Rata-Rata Poin:</strong> ${rataRataPoin}</td>
                        <td style="border:1px solid #CBD5E1;padding:6px 10px;"><strong>Tertinggi / Terendah:</strong> ${maxPoin} / ${minPoin}</td>
                        <td style="border:1px solid #CBD5E1;padding:6px 10px;background:#DCFCE7;color:#166534;"><strong>Sangat Baik (&gt;550):</strong> ${rekapPredikat.sangatBaik}</td>
                        <td style="border:1px solid #CBD5E1;padding:6px 10px;background:#DBEAFE;color:#1E40AF;"><strong>Baik (251–550):</strong> ${rekapPredikat.baik}</td>
                        <td style="border:1px solid #CBD5E1;padding:6px 10px;background:#FEF3C7;color:#92400E;"><strong>Cukup (101–250):</strong> ${rekapPredikat.cukup}</td>
                        <td colspan="2" style="border:1px solid #CBD5E1;padding:6px 10px;background:#FEE2E2;color:#991B1B;"><strong>Perlu Pembinaan (&le;100):</strong> ${rekapPredikat.perluPembinaan}</td>
                    </tr>
                </table>

                <table style="border-collapse:collapse;width:100%;">
                    <thead>
                        <tr style="background:#1E293B;color:#FFFFFF;font-size:11.5px;">
                            <th style="border:1px solid #0F172A;padding:8px 8px;text-align:center;width:45px;">NO</th>
                            <th style="border:1px solid #0F172A;padding:8px 8px;text-align:center;width:110px;">NIS</th>
                            <th style="border:1px solid #0F172A;padding:8px 8px;text-align:center;width:130px;">NISN</th>
                            <th style="border:1px solid #0F172A;padding:8px 8px;text-align:left;width:210px;">NAMA SISWA</th>
                            <th style="border:1px solid #0F172A;padding:8px 8px;text-align:center;width:95px;">KELAS</th>
                            <th style="border:1px solid #0F172A;padding:8px 8px;text-align:right;width:125px;">TOTAL PRESTASI (+)</th>
                            <th style="border:1px solid #0F172A;padding:8px 8px;text-align:right;width:135px;">TOTAL PELANGGARAN (-)</th>
                            <th style="border:1px solid #0F172A;padding:8px 8px;text-align:right;width:125px;">SISA POIN AKTIF</th>
                            <th style="border:1px solid #0F172A;padding:8px 8px;text-align:center;width:145px;">PREDIKAT KARAKTER</th>
                            <th style="border:1px solid #0F172A;padding:8px 8px;text-align:left;width:230px;">KETERANGAN / TINDAK LANJUT</th>
                        </tr>
                    </thead>
                    <tbody style="font-size:11.5px;">
                        ${rowsHtml}
                    </tbody>
                    <tfoot>
                        <tr style="background:#E2E8F0;font-weight:700;color:#0F172A;font-size:11.5px;">
                            <td colspan="5" style="border:1px solid #94A3B8;padding:8px 10px;text-align:right;">
                                TOTAL SISWA: ${jumlahSiswa} &nbsp;|&nbsp; RATA-RATA POIN: ${rataRataPoin}
                            </td>
                            <td style="border:1px solid #94A3B8;padding:8px 10px;text-align:right;color:#15803D;mso-number-format:'+#,##0';">${totalSemuaPrestasi}</td>
                            <td style="border:1px solid #94A3B8;padding:8px 10px;text-align:right;color:#B91C1C;mso-number-format:'-#,##0';">${totalSemuaPelanggaran}</td>
                            <td style="border:1px solid #94A3B8;padding:8px 10px;text-align:right;mso-number-format:'#,##0';">${totalPoin}</td>
                            <td colspan="2" style="border:1px solid #94A3B8;padding:8px 10px;text-align:left;font-weight:600;color:#334155;">
                                Rekap sesuai filter aktif
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </body>
            </html>
        `;

        const blob = new Blob(['\uFEFF' + excelHtml], {
            type: 'application/vnd.ms-excel;charset=utf-8;'
        });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        const tglFile = now.toISOString().slice(0, 10);
        link.href = url;
        link.download = `laporan-sisa-poin-siswa-${tglFile}.xls`;
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
    });

    renderTable();
});
</script>
@endpush