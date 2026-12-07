@extends('layouts.app')

@section('title', 'Pelanggaran | StarPoin')
@section('page-title', 'Pelanggaran')

@section('content')

@php
    $riwayatPelanggaran = $riwayatPelanggaran ?? collect();
    $aturanPelanggaran = $aturanPelanggaran ?? collect();
    $daftarSiswa = $daftarSiswa ?? collect();
    $topPelanggar = $topPelanggar ?? collect();
    $tahunRiwayat = $tahunRiwayat ?? $riwayatPelanggaran
        ->pluck('tanggal_transaksi')
        ->filter()
        ->map(fn($t) => \Carbon\Carbon::parse($t)->format('Y'))
        ->unique()
        ->sortDesc()
        ->values();

    $tanggalHariIni = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y');
    $tanggalHariIniISO = \Carbon\Carbon::today()->format('Y-m-d');
    $pencatatDefault = $namaPencatatDefault ?? '';
@endphp

<div class="pelanggaran-wrapper">

    <!-- HEADER HALAMAN -->
    <div class="pelanggaran-heading">
        <div>
            <h2>Pelanggaran Siswa</h2>
            <p>Catat dan pantau catatan pelanggaran siswa SMP.</p>
        </div>

        <div class="pelanggaran-date">
            <i class="fa-regular fa-calendar"></i>
            <span>{{ $tanggalHariIni }}</span>
        </div>
    </div>

    <!-- TOP 3 PELANGGARAN TERBESAR -->
    <div class="leaderboard-grid">
        @php
            $kelasPeringkat = ['rank-one', 'rank-two', 'rank-three'];
            $labelPeringkat = ['TERBESAR 1', 'TERBESAR 2', 'TERBESAR 3'];
        @endphp

        @forelse ($topPelanggar as $index => $item)
            <div class="leaderboard-card {{ $kelasPeringkat[$index] }}">
                <div class="leaderboard-top">
                    <span class="rank-label">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        {{ $labelPeringkat[$index] }}
                    </span>
                    <i class="fa-solid fa-shield-halved trophy-decoration"></i>
                </div>

                <div class="leaderboard-points">
                    -{{ number_format((int) $item->total_poin_pelanggaran, 0, ',', '.') }}
                    <small>poin</small>
                </div>

                <h3>{{ $item->nama_lengkap }}</h3>
                <p>{{ $item->kelas_tampilan }} • Sisa: {{ number_format((int) $item->poin_saat_ini, 0, ',', '.') }} poin</p>

                <div class="rank-number">0{{ $index + 1 }}</div>
            </div>
        @empty
            <div class="leaderboard-card rank-one">
                <div class="leaderboard-top">
                    <span class="rank-label">BELUM ADA DATA</span>
                </div>
                <div class="leaderboard-points">0 <small>poin</small></div>
                <h3>Belum ada catatan pelanggaran</h3>
                <p>-</p>
                <div class="rank-number">01</div>
            </div>
        @endforelse
    </div>

    <!-- BAR PENCARIAN DAN AKSI -->
    <div class="pelanggaran-action-bar">

        <div class="pelanggaran-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchPelanggaran"
                placeholder="Cari nama siswa, sub kategori, pelanggaran, sanksi, PJ, ket, atau pencatat...">
        </div>

        <div class="pelanggaran-action-buttons">
            <button type="button" class="btn-catat-pelanggaran" onclick="bukaModalPelanggaran()">
                <i class="fa-solid fa-plus"></i>
                Catat Pelanggaran
            </button>
        </div>

    </div>

    <!-- RIWAYAT PELANGGARAN -->
    <div class="pelanggaran-table-card">

        <div class="pelanggaran-table-heading">
            <div>
                <h3>Riwayat Catatan Pelanggaran</h3>
                <p>Daftar pencatatan poin pelanggaran siswa berdasarkan periode.</p>
            </div>

            <div class="pelanggaran-filter">
                <i class="fa-regular fa-calendar-days"></i>
                <select id="filterBulan">
                    <option value="">Semua Bulan</option>
                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06">Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>

                <select id="filterTahun">
                    <option value="">Semua Tahun</option>
                    @forelse ($tahunRiwayat as $thn)
                        <option value="{{ $thn }}" {{ (string) $thn === date('Y') ? 'selected' : '' }}>{{ $thn }}</option>
                    @empty
                        <option value="{{ date('Y') }}" selected>{{ date('Y') }}</option>
                    @endforelse
                </select>
            </div>
        </div>

        <div class="pelanggaran-table-wrapper">
            <table class="pelanggaran-table" id="pelanggaranTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Sub Kategori</th>
                        <th>Jenis Pelanggaran</th>
                        <th>PJ</th>
                        <th>Dicatat Oleh</th>
                        <th>Ket</th>
                        <th>Poin (-)</th>
                        <th>Total Poin</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($riwayatPelanggaran as $i => $row)
                        @php
                            $tglIso = \Carbon\Carbon::parse($row->tanggal_transaksi)->format('Y-m-d');
                            $tglIndo = \Carbon\Carbon::parse($row->tanggal_transaksi)->locale('id')->translatedFormat('d M Y');
                            $subKategoriRow = $row->sub_kategori ?? '-';
                            $namaPelanggaran = $row->nama_jenis_aturan ?? $row->jenis ?? '-';
                            $pjRow = !empty($row->pj) ? $row->pj : '-';
                            $pencatatRow = !empty($row->dicatat_oleh) ? $row->dicatat_oleh : '-';
                            $ketRow = !empty($row->keterangan) ? $row->keterangan : '-';
                            $poinMinus = abs((int) $row->poin);
                        @endphp
                        <tr data-date="{{ $tglIso }}" data-id="{{ $row->id }}">
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $tglIndo }}</td>
                            <td class="pelanggaran-student-name">{{ $row->nama_lengkap }}</td>
                            <td>{{ $row->kelas_tampilan ?? trim(($row->tingkat ?? '') . ' ' . ($row->nama_kelas ?? '')) }}</td>
                            <td>{{ $subKategoriRow }}</td>
                            <td>
                                <div>{{ $namaPelanggaran }}</div>
                                @if (!empty($row->jenis_sanksi))
                                    <small class="text-muted">Jenis Sanksi: {{ ucfirst($row->jenis_sanksi) }}</small>
                                @endif
                                @if (!empty($row->sanksi))
                                    <div><small class="text-muted">Sanksi: {{ $row->sanksi }}</small></div>
                                @endif
                            </td>
                            <td>{{ $pjRow }}</td>
                            <td>{{ $pencatatRow }}</td>
                            <td>{{ $ketRow }}</td>
                            <td class="pelanggaran-point">-{{ number_format($poinMinus, 0, ',', '.') }}</td>
                            <td><strong>{{ number_format((int) ($row->poin_sesudah ?? $row->poin_saat_ini ?? 0), 0, ',', '.') }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pelanggaran-empty" id="pelanggaranEmpty" style="display:none;">
                <i class="fa-regular fa-folder-open"></i>
                <p>Data pelanggaran tidak ditemukan.</p>
            </div>
        </div>

        <div class="pelanggaran-table-footer" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <span id="pelanggaranCount">Menampilkan {{ min(10, $riwayatPelanggaran->count()) }} dari {{ $riwayatPelanggaran->count() }} catatan pelanggaran</span>
            <div class="report-pagination-buttons" id="pelanggaranPagination"></div>
        </div>

    </div>

</div>

<!-- MODAL CATAT PELANGGARAN -->
<div class="pelanggaran-modal" id="modalPelanggaran">
    <div class="pelanggaran-modal-content">

        <div class="pelanggaran-modal-header">
            <div>
                <h3>Catat Pelanggaran</h3>
                <p>Pilih sub kategori terlebih dahulu, lalu tentukan jenis pelanggaran.</p>
            </div>
            <button type="button" onclick="tutupModalPelanggaran()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="formPelanggaran">

            <div class="pelanggaran-form-group">
                <label for="inputTanggal">Tanggal Pelanggaran</label>
                <input type="date" id="inputTanggal" value="{{ $tanggalHariIniISO }}" required>
            </div>

            <div class="pelanggaran-form-group student-picker-group">
                <label for="cariNamaSiswa">Nama Siswa</label>
                <div class="student-picker">
                    <div class="student-picker-input-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="cariNamaSiswa" autocomplete="off"
                            placeholder="Cari nama siswa..." aria-label="Cari nama siswa">
                    </div>
                    <div class="student-search-results" id="hasilCariSiswa"></div>
                </div>
                <div class="selected-students" id="siswaTerpilih">
                    <span class="selected-students-empty">Belum ada siswa yang dipilih.</span>
                </div>
                <small class="pelanggaran-field-hint">Kamu bisa memilih lebih dari satu siswa. Kelas akan terisi otomatis.</small>
            </div>

            <div class="pelanggaran-form-group">
                <label for="inputSubKategori">Sub Kategori</label>
                <select id="inputSubKategori" required>
                    <option value="">Pilih sub kategori</option>
                </select>
            </div>

            <div class="pelanggaran-form-group">
                <label for="inputJenis">Jenis Pelanggaran</label>
                <select id="inputJenis" required disabled>
                    <option value="">Pilih sub kategori dulu</option>
                </select>
            </div>

            <div class="pelanggaran-form-row">
                <div class="pelanggaran-form-group">
                    <label for="inputJenisSanksi">Jenis Sanksi</label>
                    <input type="text" id="inputJenisSanksi" readonly placeholder="Terisi otomatis">
                </div>
                <div class="pelanggaran-form-group">
                    <label for="inputPoin">Pengurangan Poin</label>
                    <input type="number" id="inputPoin" min="0" readonly placeholder="Terisi otomatis" required>
                </div>
            </div>

            <div class="pelanggaran-form-row">
                <div class="pelanggaran-form-group">
                    <label for="inputPj">Penanggung Jawab (PJ)</label>
                    <input type="text" id="inputPj" readonly placeholder="Terisi otomatis">
                </div>
                <div class="pelanggaran-form-group">
                    <label for="inputDicatatOleh">Dicatat Oleh</label>
                    <input type="text" id="inputDicatatOleh" value="{{ $pencatatDefault }}" readonly placeholder="Terisi otomatis">
                </div>
            </div>

            <div class="pelanggaran-form-group">
                <label for="inputSanksi">Sanksi <span class="optional-label">(otomatis / opsional)</span></label>
                <input type="text" id="inputSanksi" readonly placeholder="Terisi otomatis">
            </div>

            <div class="pelanggaran-form-group">
                <label for="inputKeterangan">Keterangan Tambahan <span class="optional-label">(opsional)</span></label>
                <textarea id="inputKeterangan" rows="3" placeholder="Tambahkan keterangan jika diperlukan..."></textarea>
            </div>

            <div class="pelanggaran-modal-actions">
                <button type="button" class="btn-batal-modal" onclick="tutupModalPelanggaran()">Batal</button>
                <button type="submit" class="btn-simpan-modal">Simpan Catatan</button>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    const routes = {
        store: "{{ route('guru.pelanggaran.store') }}"
    };

    const searchPelanggaran = document.getElementById('searchPelanggaran');
    const filterBulan = document.getElementById('filterBulan');
    const filterTahun = document.getElementById('filterTahun');
    const pelanggaranTable = document.getElementById('pelanggaranTable');
    const pelanggaranEmpty = document.getElementById('pelanggaranEmpty');
    const pelanggaranCount = document.getElementById('pelanggaranCount');
    const pelanggaranPagination = document.getElementById('pelanggaranPagination');

    const allPelanggaranRows = Array.from(pelanggaranTable.querySelectorAll('tbody tr'));
    const rowsPerPage = 10;
    let filteredPelanggaranRows = [...allPelanggaranRows];
    let currentPelanggaranPage = 1;

    const modalPelanggaran = document.getElementById('modalPelanggaran');
    const formPelanggaran = document.getElementById('formPelanggaran');
    const inputTanggal = document.getElementById('inputTanggal');
    const cariNamaSiswa = document.getElementById('cariNamaSiswa');
    const hasilCariSiswa = document.getElementById('hasilCariSiswa');
    const siswaTerpilihContainer = document.getElementById('siswaTerpilih');
    const inputSubKategori = document.getElementById('inputSubKategori');
    const inputJenis = document.getElementById('inputJenis');
    const inputPoin = document.getElementById('inputPoin');
    const inputJenisSanksi = document.getElementById('inputJenisSanksi');
    const inputPj = document.getElementById('inputPj');
    const inputSanksi = document.getElementById('inputSanksi');
    const inputDicatatOleh = document.getElementById('inputDicatatOleh');
    const inputKeterangan = document.getElementById('inputKeterangan');

    const tanggalHariIni = @json($tanggalHariIniISO);
    const pencatatDefault = @json($pencatatDefault);

    function formatKelasJS(tingkat, namaKelas) {
        const t = String(tingkat || '').trim();
        const k = String(namaKelas || '').trim();
        if (!t) return k;
        if (!k) return t;
        if (k.toLowerCase().startsWith(t.toLowerCase())) return k;
        return `${t} ${k}`;
    }

    const daftarSiswa = @json($daftarSiswa).map(s => ({
        id: Number(s.id),
        nama: s.nama_lengkap,
        kelas: s.kelas_tampilan || formatKelasJS(s.tingkat, s.nama_kelas)
    }));

    const daftarKegiatan = @json($aturanPelanggaran).map(j => {
        const subKat = j.sub_kategori || 'Pelanggaran';
        const nama = j.jenis || '-';
        const jenisSanksi = (j.jenis_sanksi || '').toLowerCase();
        const sanksi = j.sanksi || '';
        const pj = j.pj || '';
        return {
            id: Number(j.id),
            nama: nama,
            poin: Number(j.nilai_poin ?? 0),
            kategori: subKat,
            jenisSanksi: jenisSanksi,
            sanksi: sanksi,
            pj: pj
        };
    });

    let siswaTerpilih = [];

    function ambilKegiatan(id) {
        return daftarKegiatan.find(item => Number(item.id) === Number(id));
    }

    function labelOpsiKegiatan(item) {
        return item.jenisSanksi ? `${item.nama} (${item.jenisSanksi})` : item.nama;
    }

    function resetDetailKegiatan() {
        inputPoin.value = '';
        inputJenisSanksi.value = '';
        inputPj.value = '';
        inputSanksi.value = '';
    }

    function renderPilihanSubKategori() {
        const subKatDipilih = inputSubKategori.value;
        const subKategoriUnik = [...new Set(
            daftarKegiatan.map(item => item.kategori).filter(Boolean)
        )];

        inputSubKategori.innerHTML = '<option value="">Pilih sub kategori</option>' +
            subKategoriUnik.map(sub =>
                `<option value="${escapeHTML(sub)}">${escapeHTML(sub)}</option>`
            ).join('');

        if (subKatDipilih && subKategoriUnik.includes(subKatDipilih)) {
            inputSubKategori.value = subKatDipilih;
        } else {
            inputSubKategori.value = '';
        }

        renderPilihanJenisBySubKategori();
    }

    function renderPilihanJenisBySubKategori(idKegiatanTerpilih = null) {
        const subKat = inputSubKategori.value;

        if (!subKat) {
            inputJenis.innerHTML = '<option value="">Pilih sub kategori dulu</option>';
            inputJenis.value = '';
            inputJenis.disabled = true;
            resetDetailKegiatan();
            return;
        }

        const itemSesuaiSub = daftarKegiatan.filter(item => item.kategori === subKat);
        inputJenis.disabled = false;
        inputJenis.innerHTML = '<option value="">Pilih jenis pelanggaran</option>' +
            itemSesuaiSub.map(item =>
                `<option value="${item.id}">${escapeHTML(labelOpsiKegiatan(item))}</option>`
            ).join('');

        const targetId = idKegiatanTerpilih ?? inputJenis.value;
        if (targetId && itemSesuaiSub.some(item => Number(item.id) === Number(targetId))) {
            inputJenis.value = String(targetId);
            inputJenis.dispatchEvent(new Event('change'));
        } else {
            inputJenis.value = '';
            resetDetailKegiatan();
        }
    }

    function escapeHTML(teks) {
        return String(teks ?? '').replace(/[&<>"']/g, karakter => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[karakter]);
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

    function renderPelanggaranPagination(totalPages) {
        if (!pelanggaranPagination) return;
        pelanggaranPagination.innerHTML = '';
        if (totalPages <= 1) return;

        const prevButton = document.createElement('button');
        prevButton.type = 'button';
        prevButton.className = 'page-btn page-prev';
        prevButton.innerHTML = '<i class="fa-solid fa-chevron-left"></i>';
        prevButton.disabled = currentPelanggaranPage === 1;
        prevButton.addEventListener('click', function () {
            if (currentPelanggaranPage > 1) {
                currentPelanggaranPage--;
                renderPelanggaranTable();
            }
        });
        pelanggaranPagination.appendChild(prevButton);

        getCompactPages(currentPelanggaranPage, totalPages).forEach(function (item) {
            if (item === '...') {
                const dots = document.createElement('span');
                dots.className = 'page-dots';
                dots.textContent = '...';
                dots.style.padding = '0 6px';
                dots.style.color = '#64748B';
                pelanggaranPagination.appendChild(dots);
                return;
            }

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'page-btn' + (item === currentPelanggaranPage ? ' active' : '');
            button.textContent = item;
            button.addEventListener('click', function () {
                currentPelanggaranPage = item;
                renderPelanggaranTable();
            });
            pelanggaranPagination.appendChild(button);
        });

        const nextButton = document.createElement('button');
        nextButton.type = 'button';
        nextButton.className = 'page-btn page-next';
        nextButton.innerHTML = '<i class="fa-solid fa-chevron-right"></i>';
        nextButton.disabled = currentPelanggaranPage === totalPages;
        nextButton.addEventListener('click', function () {
            if (currentPelanggaranPage < totalPages) {
                currentPelanggaranPage++;
                renderPelanggaranTable();
            }
        });
        pelanggaranPagination.appendChild(nextButton);
    }

    function renderPelanggaranTable() {
        const total = filteredPelanggaranRows.length;
        const totalPages = Math.ceil(total / rowsPerPage);

        if (currentPelanggaranPage > totalPages && totalPages > 0) {
            currentPelanggaranPage = totalPages;
        }

        allPelanggaranRows.forEach(row => {
            row.style.display = 'none';
        });

        const startIndex = (currentPelanggaranPage - 1) * rowsPerPage;
        const endIndex = Math.min(startIndex + rowsPerPage, total);

        filteredPelanggaranRows.slice(startIndex, endIndex).forEach((row, index) => {
            row.style.display = '';
            row.cells[0].textContent = startIndex + index + 1;
        });

        pelanggaranTable.style.display = total ? 'table' : 'none';
        pelanggaranEmpty.style.display = total ? 'none' : 'block';
        pelanggaranCount.textContent = total
            ? `Menampilkan ${startIndex + 1} sampai ${endIndex} dari ${total} catatan pelanggaran`
            : 'Menampilkan 0 catatan pelanggaran';

        renderPelanggaranPagination(totalPages);
    }

    function filterPelanggaran() {
        const keyword = searchPelanggaran.value.toLowerCase();
        const bulan = filterBulan.value;
        const tahun = filterTahun.value;

        filteredPelanggaranRows = allPelanggaranRows.filter(row => {
            const tanggal = row.dataset.date || '';
            const cocokKata = row.innerText.toLowerCase().includes(keyword);
            const cocokBulan = !bulan || tanggal.substring(5, 7) === bulan;
            const cocokTahun = !tahun || tanggal.substring(0, 4) === tahun;
            return cocokKata && cocokBulan && cocokTahun;
        });

        currentPelanggaranPage = 1;
        renderPelanggaranTable();
    }

    searchPelanggaran.addEventListener('input', filterPelanggaran);
    filterBulan.addEventListener('change', filterPelanggaran);
    filterTahun.addEventListener('change', filterPelanggaran);

    window.bukaModalPelanggaran = function () {
        inputTanggal.value = tanggalHariIni;
        inputDicatatOleh.value = pencatatDefault || '-';
        modalPelanggaran.classList.add('show');
        setTimeout(() => cariNamaSiswa.focus(), 100);
    };

    window.tutupModalPelanggaran = function () {
        modalPelanggaran.classList.remove('show');
    };

    function tampilkanHasilSiswa(keyword = '') {
        const kata = keyword.trim().toLowerCase();
        const hasil = daftarSiswa.filter(siswa =>
            siswa.nama.toLowerCase().includes(kata) &&
            !siswaTerpilih.some(pilihan => pilihan.id === siswa.id)
        );

        if (!hasil.length) {
            hasilCariSiswa.innerHTML = '<div class="student-search-empty">Nama siswa tidak ditemukan.</div>';
            hasilCariSiswa.classList.add('active');
            return;
        }

        hasilCariSiswa.innerHTML = hasil.map(siswa => `
            <button type="button" class="student-search-option" data-id="${siswa.id}">
                <span class="student-option-avatar"><i class="fa-solid fa-user"></i></span>
                <span class="student-option-info">
                    <strong>${escapeHTML(siswa.nama)}</strong>
                    <small>Kelas ${escapeHTML(siswa.kelas)}</small>
                </span>
                <i class="fa-solid fa-plus student-option-plus"></i>
            </button>
        `).join('');

        hasilCariSiswa.classList.add('active');
    }

    function renderSiswaTerpilih() {
        if (!siswaTerpilih.length) {
            siswaTerpilihContainer.innerHTML = '<span class="selected-students-empty">Belum ada siswa yang dipilih.</span>';
            return;
        }

        siswaTerpilihContainer.innerHTML = siswaTerpilih.map(siswa => `
            <span class="selected-student-chip">
                <span class="selected-student-details">
                    <strong>${escapeHTML(siswa.nama)}</strong>
                    <small>${escapeHTML(siswa.kelas)}</small>
                </span>
                <button type="button" class="remove-selected-student" data-id="${siswa.id}" aria-label="Hapus ${escapeHTML(siswa.nama)}">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </span>
        `).join('');
    }

    cariNamaSiswa.addEventListener('focus', () => tampilkanHasilSiswa(cariNamaSiswa.value));
    cariNamaSiswa.addEventListener('input', () => tampilkanHasilSiswa(cariNamaSiswa.value));

    hasilCariSiswa.addEventListener('click', function (e) {
        const tombol = e.target.closest('.student-search-option');
        if (!tombol) return;

        const siswa = daftarSiswa.find(item => Number(item.id) === Number(tombol.dataset.id));
        if (!siswa || siswaTerpilih.some(item => item.id === siswa.id)) return;

        siswaTerpilih.push(siswa);
        renderSiswaTerpilih();
        cariNamaSiswa.value = '';
        tampilkanHasilSiswa('');
        cariNamaSiswa.focus();
    });

    siswaTerpilihContainer.addEventListener('click', function (e) {
        const tombol = e.target.closest('.remove-selected-student');
        if (!tombol) return;

        siswaTerpilih = siswaTerpilih.filter(item => item.id !== Number(tombol.dataset.id));
        renderSiswaTerpilih();
        tampilkanHasilSiswa(cariNamaSiswa.value);
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.student-picker')) {
            hasilCariSiswa.classList.remove('active');
        }
    });

    inputSubKategori.addEventListener('change', function () {
        renderPilihanJenisBySubKategori(null);
    });

    inputJenis.addEventListener('change', function () {
        const kegiatan = ambilKegiatan(this.value);

        if (!kegiatan) {
            resetDetailKegiatan();
            return;
        }

        inputPoin.value = kegiatan.poin;
        inputJenisSanksi.value = kegiatan.jenisSanksi ? kegiatan.jenisSanksi.toUpperCase() : '-';
        inputPj.value = kegiatan.pj || '-';
        inputSanksi.value = kegiatan.sanksi || '-';
    });

    formPelanggaran.addEventListener('submit', async function (e) {
        e.preventDefault();

        const tanggal = inputTanggal.value;
        const kegiatan = ambilKegiatan(inputJenis.value);
        const keterangan = inputKeterangan.value.trim();

        if (!tanggal || !siswaTerpilih.length || !kegiatan) {
            alert('Mohon pilih tanggal, minimal satu siswa, sub kategori, dan jenis pelanggaran.');
            return;
        }

        try {
            const res = await fetch(routes.store, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    tanggal_transaksi: tanggal,
                    siswa_ids: siswaTerpilih.map(s => s.id),
                    aturan_poin_id: kegiatan.id,
                    keterangan: keterangan || null
                })
            });

            const data = await res.json();

            if (!res.ok) {
                alert(data.message || 'Gagal menyimpan catatan pelanggaran.');
                return;
            }

            window.location.reload();
        } catch (err) {
            alert('Terjadi kesalahan saat menyimpan catatan pelanggaran.');
        }
    });

    document.querySelectorAll('.pelanggaran-modal').forEach(modal => {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) modal.classList.remove('show');
        });
    });

    renderPilihanSubKategori();
    filterPelanggaran();
});
</script>
@endpush