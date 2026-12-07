@extends('layouts.app')

@section('title', 'Arsip | StarPoin')
@section('page-title', 'Arsip Alumni & Siswa Keluar')
@section('page-subtitle', 'Histori data alumni serta siswa yang pindah sekolah')

@section('content')

@php
    $daftarArsip = collect($dataArsip ?? []);

    $arsipMutasi = $daftarArsip->filter(function ($item) {
        return strtolower((string) ($item->jenis_arsip ?? '')) === 'pindah';
    })->values();

    $arsipAlumni = $daftarArsip->filter(function ($item) {
        return strtolower((string) ($item->jenis_arsip ?? '')) === 'lulus';
    })->values();

    $grupAlumni = $arsipAlumni->groupBy(function ($item) {
        $tahun = trim((string) ($item->tahun_kelulusan ?? ''));
        $angkatan = trim((string) ($item->nama_angkatan ?? ''));
        return $tahun !== '' ? $tahun : ($angkatan !== '' ? $angkatan : 'Lainnya');
    })->sortKeysDesc();

    $totalMutasiCount = isset($totalPindah) ? (int) $totalPindah : $arsipMutasi->count();
@endphp

<div class="archive-wrapper">

    @if (session('success'))
        <div class="archive-note" style="background: #F0F9E5; border-color: #C8E69E;">
            <i class="fa-solid fa-circle-check" style="color: #4E8C13;"></i>
            <p style="color: #2E5A08; font-weight: 600;">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="archive-note" style="background: #FFF0F2; border-color: #FFD6DD;">
            <i class="fa-solid fa-circle-exclamation" style="color: #E85D75;"></i>
            <p style="color: #B4233C; font-weight: 600;">{{ session('error') }}</p>
        </div>
    @endif

    <!-- INFORMASI HALAMAN -->
    <div class="archive-intro">
        <div class="archive-intro-icon">
            <i class="fa-solid fa-box-archive"></i>
        </div>

        <div>
            <h2>Arsip Data Siswa</h2>
            <p>
                Kelola dan simpan riwayat data siswa yang telah lulus
                maupun siswa yang pindah atau keluar dari sekolah.
            </p>
        </div>
    </div>

    <!-- PENCARIAN -->
    <div class="archive-search-card">
        <div class="archive-search-input">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="text"
                id="archiveSearch"
                value="{{ $cari ?? '' }}"
                placeholder="Cari folder angkatan, tahun lulus, atau nama siswa..."
            >
        </div>
    </div>

    <!-- FOLDER DISEMATKAN -->
    <div class="archive-section">

        <div class="archive-section-heading pinned-heading">
            <div class="archive-heading-icon">
                <i class="fa-solid fa-thumbtack"></i>
            </div>

            <div>
                <h3>Folder Disematkan</h3>
                <p>Folder khusus untuk arsip siswa yang pindah atau keluar</p>
            </div>

            <span class="archive-section-label">PINNED</span>
        </div>

        <div class="archive-folder-grid">

            <!-- FOLDER SISWA PINDAH -->
            <div
                class="archive-folder-card pinned-folder"
                data-search="siswa pindah keluar mutasi {{ $arsipMutasi->pluck('nama_lengkap')->implode(' ') }} {{ $arsipMutasi->pluck('nis')->implode(' ') }}"
                onclick="openArchiveFolder('mutasi')"
                role="button"
                tabindex="0"
                onkeydown="if(event.key === 'Enter' || event.key === ' '){event.preventDefault();openArchiveFolder('mutasi')}"
            >

                <div class="archive-folder-pin">
                    <i class="fa-solid fa-thumbtack"></i>
                </div>

                <div class="archive-folder-icon transfer-folder-icon">
                    <i class="fa-solid fa-person-walking-arrow-right"></i>
                </div>

                <div class="archive-folder-info">
                    <h4>Siswa Pindah / Keluar</h4>
                    <p id="totalMutasi">{{ $totalMutasiCount }} Siswa Mutasi</p>
                    <span class="archive-folder-description">
                        Arsip siswa yang pindah sekolah atau keluar
                    </span>
                </div>

                <i class="fa-solid fa-chevron-right archive-folder-arrow"></i>
            </div>

        </div>

    </div>

    <!-- FOLDER ALUMNI -->
    <div class="archive-section">

        <div class="archive-section-heading">
            <div class="archive-heading-icon alumni-heading-icon">
                <i class="fa-solid fa-folder-open"></i>
            </div>

            <div>
                <h3>Folder Alumni Kelulusan</h3>
                <p>Arsip siswa yang telah menyelesaikan pendidikan jenjang SMP</p>
            </div>
        </div>

        <div class="archive-folder-grid" id="alumniFolderGrid">

            @forelse ($grupAlumni as $tahunKey => $itemsAlumni)
                @php
                    $folderSlug = 'alumni-' . \Illuminate\Support\Str::slug((string) $tahunKey);
                    $contohAngkatan = trim((string) ($itemsAlumni->first()->nama_angkatan ?? ''));
                    $judulFolder = $contohAngkatan !== '' ? $contohAngkatan : 'Angkatan ' . $tahunKey;
                    $searchMeta = strtolower(
                        'angkatan ' . $tahunKey . ' ' . $judulFolder . ' tahun lulus ' . $tahunKey . ' kelas ix alumni ' .
                        $itemsAlumni->pluck('nama_lengkap')->implode(' ') . ' ' .
                        $itemsAlumni->pluck('nis')->implode(' ')
                    );
                @endphp

                <div
                    class="archive-folder-card alumni-folder"
                    data-folder-key="{{ $folderSlug }}"
                    data-search="{{ $searchMeta }}"
                    onclick="openArchiveFolder('{{ $folderSlug }}')"
                    role="button"
                    tabindex="0"
                    onkeydown="if(event.key === 'Enter' || event.key === ' '){event.preventDefault();openArchiveFolder('{{ $folderSlug }}')}"
                >

                    <div class="archive-folder-icon alumni-folder-icon">
                        <i class="fa-solid fa-folder"></i>
                    </div>

                    <div class="archive-folder-info">
                        <h4>{{ $judulFolder }}</h4>
                        <p>{{ $itemsAlumni->count() }} Siswa Alumni</p>
                        <span class="archive-folder-description">
                            Tahun kelulusan {{ $tahunKey }}
                        </span>
                    </div>

                    <i class="fa-solid fa-chevron-right archive-folder-arrow"></i>
                </div>
            @empty
                <div
                    class="archive-folder-card alumni-folder"
                    data-folder-key="alumni-2026"
                    data-search="angkatan 2026 tahun lulus 2026 kelas ix alumni"
                    onclick="openArchiveFolder('alumni-2026')"
                    role="button"
                    tabindex="0"
                    onkeydown="if(event.key === 'Enter' || event.key === ' '){event.preventDefault();openArchiveFolder('alumni-2026')}"
                >

                    <div class="archive-folder-icon alumni-folder-icon">
                        <i class="fa-solid fa-folder"></i>
                    </div>

                    <div class="archive-folder-info">
                        <h4>Angkatan 2026</h4>
                        <p>0 Siswa Alumni</p>
                        <span class="archive-folder-description">
                            Tahun kelulusan 2026
                        </span>
                    </div>

                    <i class="fa-solid fa-chevron-right archive-folder-arrow"></i>
                </div>
            @endforelse

        </div>

        <div class="archive-empty" id="archiveEmpty" style="display: none;">
            <div class="archive-empty-icon">
                <i class="fa-regular fa-folder-open"></i>
            </div>

            <h4>Belum ada folder alumni</h4>
            <p>Folder alumni akan ditampilkan setelah data kelulusan tersedia.</p>
        </div>

    </div>

    <!-- CATATAN -->
    <div class="archive-note">
        <i class="fa-solid fa-circle-info"></i>
        <p>
            Data yang telah diarsipkan tetap disimpan sebagai riwayat.
            Informasi poin prestasi, pelanggaran, dan identitas siswa
            dapat digunakan sebagai dokumentasi sekolah.
        </p>
    </div>

</div>

<!-- MODAL DETAIL FOLDER -->
<div class="archive-modal-overlay" id="archiveModal">

    <div class="archive-modal" style="max-width: 700px;">

        <div class="archive-modal-header">
            <div>
                <span class="archive-modal-label">DETAIL ARSIP</span>
                <h3 id="archiveModalTitle">Folder Arsip</h3>
            </div>

            <button type="button" class="archive-modal-close" onclick="closeArchiveFolder()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="archive-modal-content" id="archiveModalEmptyState" style="display: flex;">
            <div class="archive-modal-empty-icon">
                <i class="fa-regular fa-folder-open"></i>
            </div>

            <h4 id="archiveModalEmptyTitle">Belum ada data</h4>

            <p id="archiveModalDescription">
                Data siswa yang diarsipkan akan ditampilkan di sini.
            </p>
        </div>

        <div id="archiveModalTableWrap" class="archive-modal-table-wrap" style="display: none;">
            <table class="archive-detail-table">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas Terakhir</th>
                        <th>Poin Akhir</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody id="archiveModalTableBody"></tbody>
            </table>
        </div>

        <div class="archive-modal-footer archive-modal-footer-actions">
            <button type="button" id="btnDownloadArchiveExcel" class="archive-btn-excel" onclick="downloadCurrentArchiveExcel()" disabled>
                <i class="fa-solid fa-file-excel"></i>
                Download Excel
            </button>

            <button type="button" class="archive-btn-close" onclick="closeArchiveFolder()">
                Tutup
            </button>
        </div>

    </div>

</div>

@endsection

@push('styles')
<style>
.archive-modal-table-wrap {
    padding: 18px 21px;
    max-height: 420px;
    overflow: auto;
}

.archive-detail-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
    text-align: left;
}

.archive-detail-table thead th {
    padding: 9px 10px;
    background: #F7F8FC;
    color: #77798D;
    font-size: 10px;
    font-weight: 700;
    border-bottom: 1px solid #E8EAF2;
    white-space: nowrap;
}

.archive-detail-table tbody td {
    padding: 9px 10px;
    border-bottom: 1px solid #F0F1F7;
    color: #55576B;
    vertical-align: middle;
}

.archive-detail-table tbody tr:hover {
    background: #FAFAFF;
}

.archive-detail-nis {
    color: #55576B;
    font-weight: 600;
    white-space: nowrap;
}

.archive-detail-name {
    color: #30314F;
    font-weight: 700;
}

.archive-detail-point {
    color: #30318B;
    font-weight: 800;
    white-space: nowrap;
}

.archive-detail-note {
    color: #77798D;
}

.archive-modal-footer-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
}

.archive-btn-excel {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 14px;
    border: none;
    border-radius: 8px;
    background: #15803D;
    color: #FFFFFF;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.archive-btn-excel:hover:not(:disabled) {
    background: #166534;
    transform: translateY(-1px);
}

.archive-btn-excel:disabled {
    background: #BBF7D0;
    color: #166534;
    cursor: not-allowed;
    transform: none;
}

.archive-btn-close {
    padding: 9px 15px;
    border: 1px solid #E8EAF2;
    border-radius: 8px;
    background: #F7F8FC;
    color: #475569;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.archive-btn-close:hover {
    background: #EEF0F7;
    color: #252641;
}
</style>
@endpush

@push('scripts')
@php
    $payloadFolders = [
        'mutasi' => [
            'title' => 'Siswa Pindah / Keluar',
            'emptyTitle' => 'Belum ada data siswa mutasi',
            'description' => 'Riwayat siswa kelas VII, VIII, atau IX yang pindah sekolah maupun keluar akan ditampilkan di folder ini.',
            'items' => $arsipMutasi->map(function ($row) {
                return [
                    'nis' => $row->nis ?? '-',
                    'nama_lengkap' => $row->nama_lengkap ?? '-',
                    'kelas_terakhir' => $row->kelas_terakhir ?? '-',
                    'poin_akhir' => (int) ($row->poin_akhir ?? 0),
                    'catatan_status' => $row->catatan_status ?? '-',
                ];
            })->values()->all(),
        ],
    ];

    foreach ($grupAlumni as $tahunKey => $itemsAlumni) {
        $folderSlug = 'alumni-' . \Illuminate\Support\Str::slug((string) $tahunKey);
        $contohAngkatan = trim((string) ($itemsAlumni->first()->nama_angkatan ?? ''));
        $judulFolder = $contohAngkatan !== '' ? $contohAngkatan : 'Angkatan ' . $tahunKey;

        $payloadFolders[$folderSlug] = [
            'title' => $judulFolder . ' (' . $tahunKey . ')',
            'emptyTitle' => 'Belum ada data alumni',
            'description' => 'Daftar siswa yang telah lulus pada tahun ' . $tahunKey . ' akan ditampilkan di folder ini.',
            'items' => $itemsAlumni->map(function ($row) {
                return [
                    'nis' => $row->nis ?? '-',
                    'nama_lengkap' => $row->nama_lengkap ?? '-',
                    'kelas_terakhir' => $row->kelas_terakhir ?? '-',
                    'poin_akhir' => (int) ($row->poin_akhir ?? 0),
                    'catatan_status' => $row->catatan_status ?? '-',
                ];
            })->values()->all(),
        ];
    }

    if (!isset($payloadFolders['alumni-2026'])) {
        $payloadFolders['alumni-2026'] = [
            'title' => 'Alumni Angkatan 2026',
            'emptyTitle' => 'Belum ada data alumni',
            'description' => 'Daftar siswa kelas IX yang telah lulus pada tahun 2026 akan ditampilkan di folder ini.',
            'items' => [],
        ];
    }
@endphp

<script>
const ARCHIVE_FOLDERS_DATA = @json($payloadFolders);
let currentArchiveFolderKey = null;

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('archiveSearch');
    const folderCards = document.querySelectorAll('.archive-folder-card');
    const archiveEmpty = document.getElementById('archiveEmpty');
    const alumniGrid = document.getElementById('alumniFolderGrid');
    const pinnedCard = document.querySelector('.pinned-folder');

    function jalankanFilterFolder() {
        const keyword = (searchInput.value || '').toLowerCase().trim();
        let visibleAlumni = 0;

        folderCards.forEach(function (card) {
            const searchText = (card.dataset.search || '').toLowerCase();
            const title = (card.querySelector('h4')?.textContent || '').toLowerCase();

            const isMatch = keyword === '' || searchText.includes(keyword) || title.includes(keyword);
            card.style.display = isMatch ? 'flex' : 'none';

            if (isMatch && card.classList.contains('alumni-folder')) {
                visibleAlumni++;
            }
        });

        const pinnedMatch = !pinnedCard || keyword === '' ||
            (pinnedCard.dataset.search || '').toLowerCase().includes(keyword);

        if (archiveEmpty && alumniGrid) {
            if (visibleAlumni === 0 && keyword !== '' && !pinnedMatch) {
                archiveEmpty.style.display = 'flex';
                alumniGrid.style.display = 'none';
            } else {
                archiveEmpty.style.display = 'none';
                alumniGrid.style.display = 'grid';
            }
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', jalankanFilterFolder);
        if (searchInput.value.trim() !== '') {
            jalankanFilterFolder();
        }
    }
});

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text == null ? '' : String(text);
    return div.innerHTML;
}

function sanitizeFormulaValue(value) {
    const str = value == null ? '' : String(value);
    return /^[=+\-@]/.test(str) ? `'${str}` : str;
}

function downloadCurrentArchiveExcel() {
    if (!currentArchiveFolderKey) return;

    const cfg = ARCHIVE_FOLDERS_DATA[currentArchiveFolderKey];
    const items = cfg && Array.isArray(cfg.items) ? cfg.items : [];
    if (items.length === 0) return;

    const folderTitle = sanitizeFormulaValue(cfg.title || 'Arsip Siswa');
    const tanggalCetak = new Date().toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    });

    const totalPoin = items.reduce(function (sum, item) {
        return sum + (Number(item.poin_akhir) || 0);
    }, 0);

    const bodyRowsHtml = items.map(function (item, idx) {
        const rowBg = idx % 2 === 1 ? '#F8FAFC' : '#FFFFFF';
        const nisText = sanitizeFormulaValue(item.nis ?? '-');
        const namaText = sanitizeFormulaValue(item.nama_lengkap ?? '-');
        const kelasText = sanitizeFormulaValue(item.kelas_terakhir ?? '-');
        const poinAngka = Number(item.poin_akhir) || 0;
        const catatanText = sanitizeFormulaValue(item.catatan_status ?? '-');

        return `
            <tr>
                <td style="background:${rowBg};border:1px solid #CBD5E1;padding:7px 9px;text-align:center;color:#334155;">${idx + 1}</td>
                <td style="background:${rowBg};border:1px solid #CBD5E1;padding:7px 9px;text-align:left;color:#1E293B;mso-number-format:'\\@';">${escapeHtml(nisText)}</td>
                <td style="background:${rowBg};border:1px solid #CBD5E1;padding:7px 9px;text-align:left;font-weight:bold;color:#1E293B;">${escapeHtml(namaText)}</td>
                <td style="background:${rowBg};border:1px solid #CBD5E1;padding:7px 9px;text-align:center;color:#334155;">${escapeHtml(kelasText)}</td>
                <td style="background:${rowBg};border:1px solid #CBD5E1;padding:7px 9px;text-align:right;font-weight:bold;color:#30318B;">${poinAngka}</td>
                <td style="background:${rowBg};border:1px solid #CBD5E1;padding:7px 9px;text-align:left;color:#475569;">${escapeHtml(catatanText)}</td>
            </tr>
        `;
    }).join('');

    const excelHtml = `
        <html>
        <head>
            <meta http-equiv="content-type" content="application/vnd.ms-excel; charset=UTF-8">
        </head>
        <body style="font-family:Calibri,Arial,sans-serif;font-size:11pt;color:#1E293B;">
            <table style="border-collapse:collapse;">
                <colgroup>
                    <col style="width:45px;">
                    <col style="width:125px;">
                    <col style="width:240px;">
                    <col style="width:110px;">
                    <col style="width:95px;">
                    <col style="width:250px;">
                </colgroup>
                <tr>
                    <td style="font-size:15pt;font-weight:bold;color:#1E293B;padding:6px 4px;white-space:nowrap;">
                        STARPOIN — REKAP ARSIP: ${escapeHtml(folderTitle.toUpperCase())}
                    </td>
                </tr>
                <tr>
                    <td style="font-size:10pt;color:#64748B;padding:2px 4px 12px 4px;white-space:nowrap;">
                        Tanggal Unduh: ${escapeHtml(tanggalCetak)} | Total Siswa: ${items.length} Siswa
                    </td>
                </tr>
                <tr>
                    <th style="background:#15803D;color:#FFFFFF;font-weight:bold;border:1px solid #166534;padding:8px 10px;text-align:center;">No</th>
                    <th style="background:#15803D;color:#FFFFFF;font-weight:bold;border:1px solid #166534;padding:8px 10px;text-align:left;">NIS</th>
                    <th style="background:#15803D;color:#FFFFFF;font-weight:bold;border:1px solid #166534;padding:8px 10px;text-align:left;">Nama Siswa</th>
                    <th style="background:#15803D;color:#FFFFFF;font-weight:bold;border:1px solid #166534;padding:8px 10px;text-align:center;">Kelas Terakhir</th>
                    <th style="background:#15803D;color:#FFFFFF;font-weight:bold;border:1px solid #166534;padding:8px 10px;text-align:right;">Poin Akhir</th>
                    <th style="background:#15803D;color:#FFFFFF;font-weight:bold;border:1px solid #166534;padding:8px 10px;text-align:left;">Catatan</th>
                </tr>
                ${bodyRowsHtml}
                <tr>
                    <td colspan="4" style="background:#EEF2FF;font-weight:bold;color:#1E293B;border:1px solid #CBD5E1;padding:8px 10px;text-align:right;">
                        Total Poin Akhir (${items.length} Siswa)
                    </td>
                    <td style="background:#EEF2FF;font-weight:bold;border:1px solid #CBD5E1;padding:8px 10px;text-align:right;color:#30318B;">
                        ${totalPoin}
                    </td>
                    <td style="background:#EEF2FF;font-weight:bold;border:1px solid #CBD5E1;padding:8px 10px;text-align:left;color:#64748B;">
                        Dokumen Arsip StarPoin
                    </td>
                </tr>
            </table>
        </body>
        </html>
    `;

    const blob = new Blob(['\uFEFF', excelHtml], {
        type: 'application/vnd.ms-excel;charset=utf-8;'
    });
    const url = URL.createObjectURL(blob);

    const safeName = (cfg.title || currentArchiveFolderKey)
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');

    const link = document.createElement('a');
    link.href = url;
    link.download = `arsip-${safeName || 'data'}-${new Date().toISOString().slice(0, 10)}.xls`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}

function openArchiveFolder(folder) {
    currentArchiveFolderKey = folder;

    const modal = document.getElementById('archiveModal');
    const title = document.getElementById('archiveModalTitle');
    const emptyState = document.getElementById('archiveModalEmptyState');
    const emptyTitle = document.getElementById('archiveModalEmptyTitle');
    const description = document.getElementById('archiveModalDescription');
    const tableWrap = document.getElementById('archiveModalTableWrap');
    const tableBody = document.getElementById('archiveModalTableBody');
    const btnExcel = document.getElementById('btnDownloadArchiveExcel');

    const cfg = ARCHIVE_FOLDERS_DATA[folder] || {
        title: 'Folder Arsip',
        emptyTitle: 'Belum ada data',
        description: 'Data siswa yang diarsipkan akan ditampilkan di sini.',
        items: []
    };

    title.textContent = cfg.title;
    emptyTitle.textContent = cfg.emptyTitle;
    description.textContent = cfg.description;

    const items = Array.isArray(cfg.items) ? cfg.items : [];

    if (btnExcel) {
        btnExcel.disabled = items.length === 0;
    }

    if (items.length === 0) {
        emptyState.style.display = 'flex';
        tableWrap.style.display = 'none';
        tableBody.innerHTML = '';
    } else {
        emptyState.style.display = 'none';
        tableWrap.style.display = 'block';
        tableBody.innerHTML = items.map(function (item) {
            return `
                <tr>
                    <td class="archive-detail-nis">${escapeHtml(item.nis)}</td>
                    <td class="archive-detail-name">${escapeHtml(item.nama_lengkap)}</td>
                    <td>${escapeHtml(item.kelas_terakhir)}</td>
                    <td class="archive-detail-point">${escapeHtml(item.poin_akhir)}</td>
                    <td class="archive-detail-note">${escapeHtml(item.catatan_status)}</td>
                </tr>
            `;
        }).join('');
    }

    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeArchiveFolder() {
    document.getElementById('archiveModal').classList.remove('show');
    document.body.style.overflow = '';
}

document.getElementById('archiveModal').addEventListener('click', function (event) {
    if (event.target === this) {
        closeArchiveFolder();
    }
});

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeArchiveFolder();
    }
});
</script>
@endpush