@extends('layouts.app')

@section('title', 'Poin Prestasi | StarPoin')
@section('page-title', 'Poin Prestasi')

@section('content')

@php
    $riwayatPrestasi = $riwayatPrestasi ?? collect();
    $tanggalHariIni = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y');
    $tanggalHariIniISO = \Carbon\Carbon::today()->format('Y-m-d');
    $pencatatDefault = $namaPencatatDefault ?? '';
@endphp

<div class="prestasi-wrapper">

    <!-- HEADER HALAMAN -->
    <div class="prestasi-heading">
        <div>
            <h2>Apresiasi & Prestasi Siswa</h2>
            <p>Catat dan pantau pencapaian prestasi siswa SMP.</p>
        </div>

        <div class="prestasi-date">
            <i class="fa-regular fa-calendar"></i>
            <span>{{ $tanggalHariIni }}</span>
        </div>
    </div>

    <!-- TOP 3 SISWA -->
    <div class="leaderboard-grid">
        @php
            $kelasPeringkat = ['rank-one', 'rank-two', 'rank-three'];
            $labelPeringkat = ['PERINGKAT 1', 'PERINGKAT 2', 'PERINGKAT 3'];
        @endphp

        @forelse ($topSiswa as $index => $item)
            <div class="leaderboard-card {{ $kelasPeringkat[$index] }}">
                <div class="leaderboard-top">
                    <span class="rank-label">
                        @if ($index === 0)
                            <i class="fa-solid fa-crown"></i>
                        @else
                            <i class="fa-solid fa-medal"></i>
                        @endif
                        {{ $labelPeringkat[$index] }}
                    </span>
                    <i class="fa-solid fa-trophy trophy-decoration"></i>
                </div>

                <div class="leaderboard-points">
                    {{ number_format($item->poin_saat_ini, 0, ',', '.') }}
                    <small>poin</small>
                </div>

                <h3>{{ $item->nama_lengkap }}</h3>
                <p>{{ $item->kelas_tampilan ?? ($item->tingkat . ' ' . $item->nama_kelas) }}</p>

                <div class="rank-number">0{{ $index + 1 }}</div>
            </div>
        @empty
            <div class="leaderboard-card rank-one">
                <div class="leaderboard-top">
                    <span class="rank-label">BELUM ADA DATA</span>
                </div>
                <div class="leaderboard-points">0 <small>poin</small></div>
                <h3>Belum ada siswa</h3>
                <p>-</p>
                <div class="rank-number">01</div>
            </div>
        @endforelse

    </div>

    <!-- BAR PENCARIAN DAN AKSI -->
    <div class="prestasi-action-bar">

        <div class="prestasi-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchPrestasi"
                placeholder="Cari nama siswa, sub kategori, kegiatan, PJ, ket, atau pencatat...">
        </div>

        <div class="prestasi-action-buttons">
            <button type="button" class="btn-jenis-prestasi" onclick="bukaJenisPrestasi()">
                <i class="fa-solid fa-list"></i>
                Daftar Jenis Prestasi
            </button>

            <button type="button" class="btn-catat-prestasi" onclick="bukaModalPrestasi()">
                <i class="fa-solid fa-plus"></i>
                Catat Poin Prestasi
            </button>
        </div>

    </div>

    <!-- RIWAYAT PRESTASI -->
    <div class="prestasi-table-card">

        <div class="prestasi-table-heading">
            <div>
                <h3>Riwayat Catatan Prestasi</h3>
                <p>Daftar pencatatan poin prestasi siswa berdasarkan periode.</p>
            </div>

            <div class="prestasi-filter">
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

        <div class="prestasi-table-wrapper">
            <table class="prestasi-table" id="prestasiTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Sub Kategori</th>
                        <th>Jenis Prestasi</th>
                        <th>PJ</th>
                        <th>Dicatat Oleh</th>
                        <th>Ket</th>
                        <th>Poin (+)</th>
                        <th>Total Poin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($riwayatPrestasi as $i => $row)
                        @php
                            $tglIso = \Carbon\Carbon::parse($row->tanggal_transaksi)->format('Y-m-d');
                            $tglIndo = \Carbon\Carbon::parse($row->tanggal_transaksi)->locale('id')->translatedFormat('d M Y');
                            $subKategoriRow = $row->sub_kategori_prestasi ?? '-';
                            $namaPrestasi = $row->jenis_prestasi ?? '-';
                            $pjRow = !empty($row->pj) ? $row->pj : '-';
                            $pencatatRow = !empty($row->dicatat_oleh) ? $row->dicatat_oleh : '-';
                            $ketRow = !empty($row->keterangan) ? $row->keterangan : '-';
                        @endphp
                        <tr data-date="{{ $tglIso }}" data-id="{{ $row->id }}">
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $tglIndo }}</td>
                            <td class="student-name">{{ $row->nama_lengkap }}</td>
                            <td>{{ $row->kelas_tampilan ?? ($row->tingkat . ' ' . $row->nama_kelas) }}</td>
                            <td>{{ $subKategoriRow }}</td>
                            <td>
                                <div>{{ $namaPrestasi }}</div>
                                @if (!empty($row->tingkat_prestasi))
                                    <small class="text-muted">Tingkat: {{ $row->tingkat_prestasi }}</small>
                                @endif
                            </td>
                            <td>{{ $pjRow }}</td>
                            <td>{{ $pencatatRow }}</td>
                            <td>{{ $ketRow }}</td>
                            <td class="point-positive">+{{ number_format($row->poin, 0, ',', '.') }}</td>
                            <td><strong>{{ number_format($row->poin_saat_ini, 0, ',', '.') }}</strong></td>
                            <td>
                                <button type="button" class="btn-hapus-prestasi"
                                    onclick="bukaKonfirmasiHapusPrestasi({{ $row->id }}, @js($row->nama_lengkap), @js($namaPrestasi))"
                                    title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="prestasi-empty" id="prestasiEmpty" style="display:none;">
                <i class="fa-solid fa-folder-open"></i>
                <p>Data prestasi tidak ditemukan.</p>
            </div>
        </div>

        <div class="prestasi-table-footer" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <span id="prestasiCount">Menampilkan {{ min(10, $riwayatPrestasi->count()) }} dari {{ $riwayatPrestasi->count() }} catatan prestasi</span>
            <div class="report-pagination-buttons" id="prestasiPagination"></div>
        </div>

    </div>

</div>

<!-- MODAL CATAT PRESTASI -->
<div class="prestasi-modal" id="modalPrestasi">
    <div class="prestasi-modal-content">

        <div class="prestasi-modal-header">
            <div>
                <h3>Catat Poin Prestasi</h3>
                <p>Pilih sub kategori terlebih dahulu, lalu tentukan jenis kegiatan.</p>
            </div>
            <button type="button" onclick="tutupModalPrestasi()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="formPrestasi">

            <div class="prestasi-form-group">
                <label for="inputTanggal">Tanggal Prestasi</label>
                <input type="date" id="inputTanggal" value="{{ $tanggalHariIniISO }}" required>
            </div>

            <div class="prestasi-form-group student-picker-group">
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
                <small class="prestasi-field-hint">Kamu bisa memilih lebih dari satu siswa. Kelas akan terisi otomatis.</small>
            </div>

            <div class="prestasi-form-group">
                <label for="inputSubKategori">Sub Kategori</label>
                <select id="inputSubKategori" required>
                    <option value="">Pilih sub kategori</option>
                </select>
            </div>

            <div class="prestasi-form-group">
                <label for="inputJenis">Jenis Kegiatan / Prestasi</label>
                <select id="inputJenis" required disabled>
                    <option value="">Pilih sub kategori dulu</option>
                </select>
            </div>

            <div class="prestasi-form-row">
                <div class="prestasi-form-group">
                    <label for="inputTingkat">Tingkat Kegiatan</label>
                    <input type="text" id="inputTingkat" readonly placeholder="Terisi otomatis">
                </div>
                <div class="prestasi-form-group">
                    <label for="inputPoin">Jumlah Poin</label>
                    <input type="number" id="inputPoin" min="1" readonly placeholder="Terisi otomatis" required>
                </div>
            </div>

            <div class="prestasi-form-row">
                <div class="prestasi-form-group">
                    <label for="inputPj">Penanggung Jawab (PJ)</label>
                    <input type="text" id="inputPj" readonly placeholder="Terisi otomatis">
                </div>
                <div class="prestasi-form-group">
                    <label for="inputDicatatOleh">Dicatat Oleh</label>
                    <input type="text" id="inputDicatatOleh" value="{{ $pencatatDefault }}" readonly placeholder="Terisi otomatis">
                </div>
            </div>

            <div class="prestasi-form-group">
                <label for="inputKeterangan">Keterangan Tambahan <span class="optional-label">(opsional)</span></label>
                <textarea id="inputKeterangan" rows="3" placeholder="Tambahkan keterangan jika diperlukan..."></textarea>
            </div>

            <div class="prestasi-modal-actions">
                <button type="button" class="btn-batal-modal" onclick="tutupModalPrestasi()">Batal</button>
                <button type="submit" class="btn-simpan-modal">Simpan Catatan</button>
            </div>

        </form>
    </div>
</div>

<!-- MODAL DAFTAR JENIS PRESTASI -->
<div class="prestasi-modal" id="modalJenisPrestasi">
    <div class="prestasi-modal-content modal-jenis-content">
        <div class="prestasi-modal-header">
            <div>
                <h3>Daftar Jenis Prestasi</h3>
                <p>Kelola jenis prestasi dan jumlah poin berdasarkan sub kategori.</p>
            </div>
            <button type="button" onclick="tutupJenisPrestasi()" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="jenis-prestasi-toolbar">
            <span class="jenis-prestasi-total" id="jumlahJenisPrestasi">{{ $jenisPrestasi->count() }} jenis prestasi</span>
            <button type="button" class="btn-tambah-jenis" onclick="bukaTambahJenisPrestasi()">
                <i class="fa-solid fa-plus"></i> Tambah Jenis Baru
            </button>
        </div>

        <div class="jenis-subkategori-filter" id="filterSubKategoriJenis"></div>

        <div class="jenis-prestasi-list" id="daftarJenisPrestasi"></div>
        <div class="jenis-prestasi-kosong" id="jenisPrestasiKosong" style="display:none;">
            <i class="fa-solid fa-folder-open"></i>
            <p>Belum ada jenis prestasi pada sub kategori ini.</p>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH JENIS PRESTASI -->
<div class="prestasi-modal modal-lapisan-atas" id="modalTambahJenis">
    <div class="prestasi-modal-content modal-tambah-jenis-content">
        <div class="prestasi-modal-header">
            <div>
                <h3>Tambah Jenis Prestasi</h3>
                <p>Tambahkan aturan prestasi baru beserta sub kategori, tingkat, PJ, dan poinnya.</p>
            </div>
            <button type="button" onclick="tutupTambahJenis()" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="formTambahJenis">
            <div class="prestasi-form-group">
                <label for="kategoriJenisBaru">Sub Kategori</label>
                <select id="kategoriJenisBaru" required>
                    <option value="Akademik">Akademik</option>
                    <option value="Non Akademik">Non Akademik</option>
                    <option value="Murid Teladan">Murid Teladan</option>
                    <option value="Ibadah">Ibadah</option>
                    <option value="Kedisiplinan">Kedisiplinan</option>
                    <option value="Akhlak">Akhlak</option>
                    <option value="Aktif Berorganisasi">Aktif Berorganisasi</option>
                    <option value="Kemasyarakatan">Kemasyarakatan</option>
                </select>
            </div>
            <div class="prestasi-form-group">
                <label for="namaJenisBaru">Nama Jenis Prestasi</label>
                <input type="text" id="namaJenisBaru" maxlength="255"
                    placeholder="Contoh: Juara 1 Lomba Pidato Bahasa Arab" required>
            </div>
            <div class="prestasi-form-row">
                <div class="prestasi-form-group">
                    <label for="tingkatJenisBaru">Tingkat <span class="optional-label">(opsional)</span></label>
                    <select id="tingkatJenisBaru">
                        <option value="">-</option>
                        <option value="Kelas">Kelas</option>
                        <option value="Sekolah">Sekolah</option>
                        <option value="Kecamatan">Kecamatan</option>
                        <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                        <option value="Provinsi">Provinsi</option>
                        <option value="Nasional">Nasional</option>
                        <option value="Internasional">Internasional</option>
                    </select>
                </div>
                <div class="prestasi-form-group">
                    <label for="pjJenisBaru">PJ <span class="optional-label">(opsional)</span></label>
                    <input type="text" id="pjJenisBaru" maxlength="100" value="Semua Guru" placeholder="Contoh: Wakasis / Walas">
                </div>
            </div>
            <div class="prestasi-form-group">
                <label for="poinJenisBaru">Jumlah Poin</label>
                <div class="jenis-poin-input">
                    <input type="number" id="poinJenisBaru" min="1" max="9999" value="5" required>
                    <span>poin</span>
                </div>
            </div>
            <div class="prestasi-modal-actions">
                <button type="button" class="btn-batal-modal" onclick="tutupTambahJenis()">Batal</button>
                <button type="submit" class="btn-simpan-modal">Simpan Jenis</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS JENIS PRESTASI -->
<div class="prestasi-modal modal-lapisan-atas" id="modalHapusJenis">
    <div class="prestasi-modal-content modal-konfirmasi-jenis-content">
        <div class="konfirmasi-jenis-icon"><i class="fa-solid fa-trash"></i></div>
        <h3>Hapus Jenis Prestasi?</h3>
        <p>Apakah kamu yakin ingin menghapus <strong id="namaJenisAkanDihapus"></strong> dari daftar jenis prestasi?</p>
        <small>Jenis ini akan dinonaktifkan dan tidak muncul lagi untuk pencatatan baru.</small>
        <div class="prestasi-modal-actions">
            <button type="button" class="btn-batal-modal" onclick="tutupKonfirmasiHapusJenis()">Batal</button>
            <button type="button" class="btn-konfirmasi-hapus-jenis" id="btnKonfirmasiHapusJenis">Ya, Hapus</button>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS RIWAYAT PRESTASI -->
<div class="prestasi-modal modal-lapisan-atas" id="modalHapusRiwayat">
    <div class="prestasi-modal-content modal-konfirmasi-jenis-content">
        <div class="konfirmasi-jenis-icon"><i class="fa-solid fa-trash"></i></div>
        <h3>Hapus Catatan Prestasi?</h3>
        <p>Apakah kamu yakin ingin menghapus catatan prestasi <strong id="detailRiwayatAkanDihapus"></strong>?</p>
        <small>Poin siswa akan dikurangi kembali sesuai catatan yang dihapus.</small>
        <div class="prestasi-modal-actions">
            <button type="button" class="btn-batal-modal" onclick="tutupKonfirmasiHapusPrestasi()">Batal</button>
            <button type="button" class="btn-konfirmasi-hapus-jenis" id="btnKonfirmasiHapusRiwayat">Ya, Hapus</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    const routes = {
        store: "{{ route('admin.poin-prestasi.store') }}",
        destroy: "{{ url('admin/poin-prestasi') }}",
        storeJenis: "{{ route('admin.poin-prestasi.jenis.store') }}",
        destroyJenis: "{{ url('admin/poin-prestasi/jenis') }}"
    };

    const searchPrestasi = document.getElementById('searchPrestasi');
    const filterBulan = document.getElementById('filterBulan');
    const filterTahun = document.getElementById('filterTahun');
    const prestasiTable = document.getElementById('prestasiTable');
    const prestasiEmpty = document.getElementById('prestasiEmpty');
    const prestasiCount = document.getElementById('prestasiCount');
    const prestasiPagination = document.getElementById('prestasiPagination');

    const allPrestasiRows = Array.from(prestasiTable.querySelectorAll('tbody tr'));
    const rowsPerPage = 10;
    let filteredPrestasiRows = [...allPrestasiRows];
    let currentPrestasiPage = 1;

    const modalPrestasi = document.getElementById('modalPrestasi');
    const formPrestasi = document.getElementById('formPrestasi');
    const inputTanggal = document.getElementById('inputTanggal');
    const cariNamaSiswa = document.getElementById('cariNamaSiswa');
    const hasilCariSiswa = document.getElementById('hasilCariSiswa');
    const siswaTerpilihContainer = document.getElementById('siswaTerpilih');
    const inputSubKategori = document.getElementById('inputSubKategori');
    const inputJenis = document.getElementById('inputJenis');
    const inputPoin = document.getElementById('inputPoin');
    const inputTingkat = document.getElementById('inputTingkat');
    const inputPj = document.getElementById('inputPj');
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

    const daftarSiswa = @json($siswa).map(s => ({
        id: Number(s.id),
        nama: s.nama_lengkap,
        kelas: s.kelas_tampilan || formatKelasJS(s.tingkat, s.nama_kelas)
    }));

    const badgeKategori = {
        'Ibadah': 'keagamaan',
        'Akademik': 'akademik',
        'Non Akademik': 'nonakademik',
        'Murid Teladan': 'kepemimpinan',
        'Kedisiplinan': 'nonakademik',
        'Akhlak': 'keagamaan',
        'Aktif Berorganisasi': 'kepemimpinan',
        'Kemasyarakatan': 'nonakademik'
    };

    let daftarKegiatan = @json($jenisPrestasi).map(j => {
        const subKat = j.sub_kategori || j.kategori_tampilan || 'Prestasi';
        const nama = j.nama_tampilan || j.jenis || '-';
        const tingkat = j.tingkat || '';
        const pj = j.pj || '';
        return {
            id: Number(j.id),
            nama: nama,
            poin: Number(j.nilai_poin ?? 0),
            kategori: subKat,
            tingkat: tingkat,
            pj: pj,
            badge: badgeKategori[subKat] || 'nonakademik'
        };
    });

    let indeksJenisAkanDihapus = null;
    let idRiwayatAkanDihapus = null;
    let siswaTerpilih = [];
    let subKategoriAktifJenis = 'SEMUA';

    const daftarJenisPrestasiEl = document.getElementById('daftarJenisPrestasi');
    const filterSubKategoriJenisEl = document.getElementById('filterSubKategoriJenis');
    const jumlahJenisPrestasiEl = document.getElementById('jumlahJenisPrestasi');
    const jenisPrestasiKosongEl = document.getElementById('jenisPrestasiKosong');
    const modalTambahJenis = document.getElementById('modalTambahJenis');
    const modalHapusJenis = document.getElementById('modalHapusJenis');
    const modalHapusRiwayat = document.getElementById('modalHapusRiwayat');
    const formTambahJenis = document.getElementById('formTambahJenis');
    const namaJenisBaru = document.getElementById('namaJenisBaru');
    const kategoriJenisBaru = document.getElementById('kategoriJenisBaru');
    const tingkatJenisBaru = document.getElementById('tingkatJenisBaru');
    const pjJenisBaru = document.getElementById('pjJenisBaru');
    const poinJenisBaru = document.getElementById('poinJenisBaru');
    const namaJenisAkanDihapus = document.getElementById('namaJenisAkanDihapus');
    const detailRiwayatAkanDihapus = document.getElementById('detailRiwayatAkanDihapus');
    const btnKonfirmasiHapusJenis = document.getElementById('btnKonfirmasiHapusJenis');
    const btnKonfirmasiHapusRiwayat = document.getElementById('btnKonfirmasiHapusRiwayat');

    function ambilKegiatan(id) {
        return daftarKegiatan.find(item => Number(item.id) === Number(id));
    }

    function labelOpsiKegiatan(item) {
        return item.tingkat ? `${item.nama} (${item.tingkat})` : item.nama;
    }

    function resetDetailKegiatan() {
        inputPoin.value = '';
        inputTingkat.value = '';
        inputPj.value = '';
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
        inputJenis.innerHTML = '<option value="">Pilih jenis prestasi</option>' +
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

    function renderFilterSubKategoriJenis() {
        const daftarSub = [...new Set(daftarKegiatan.map(item => item.kategori).filter(Boolean))];

        if (subKategoriAktifJenis !== 'SEMUA' && !daftarSub.includes(subKategoriAktifJenis)) {
            subKategoriAktifJenis = 'SEMUA';
        }

        const tombolSub = ['SEMUA', ...daftarSub].map(sub => {
            const aktif = subKategoriAktifJenis === sub ? 'active' : '';
            const jumlah = sub === 'SEMUA'
                ? daftarKegiatan.length
                : daftarKegiatan.filter(i => i.kategori === sub).length;
            const label = sub === 'SEMUA' ? 'Semua' : sub;

            return `<button type="button" class="btn-filter-subkategori ${aktif}" data-sub="${escapeHTML(sub)}">
                ${escapeHTML(label)} <small>(${jumlah})</small>
            </button>`;
        });

        filterSubKategoriJenisEl.innerHTML = tombolSub.join('');
    }

    function renderDaftarJenisPrestasi() {
        renderFilterSubKategoriJenis();

        const itemTersaring = subKategoriAktifJenis === 'SEMUA'
            ? daftarKegiatan
            : daftarKegiatan.filter(item => item.kategori === subKategoriAktifJenis);

        jumlahJenisPrestasiEl.textContent = subKategoriAktifJenis === 'SEMUA'
            ? `${daftarKegiatan.length} jenis prestasi`
            : `${itemTersaring.length} dari ${daftarKegiatan.length} jenis prestasi`;

        jenisPrestasiKosongEl.style.display = itemTersaring.length ? 'none' : 'block';
        daftarJenisPrestasiEl.style.display = itemTersaring.length ? 'flex' : 'none';

        if (!itemTersaring.length) {
            daftarJenisPrestasiEl.innerHTML = '';
            return;
        }

        const grupSub = [...new Set(itemTersaring.map(item => item.kategori))];

        daftarJenisPrestasiEl.innerHTML = grupSub.map(sub => {
            const items = itemTersaring.filter(item => item.kategori === sub);
            const rowsHtml = items.map(item => {
                const indexAsli = daftarKegiatan.findIndex(k => Number(k.id) === Number(item.id));
                const meta = [
                    item.tingkat ? `Tingkat: ${item.tingkat}` : '',
                    item.pj ? `PJ: ${item.pj}` : ''
                ].filter(Boolean).join(' • ');

                return `
                    <div class="jenis-prestasi-item">
                        <div class="jenis-prestasi-info">
                            <span class="prestasi-badge ${item.badge}">${escapeHTML(item.nama)}</span>
                            ${meta ? `<small>${escapeHTML(meta)}</small>` : ''}
                        </div>
                        <div class="jenis-prestasi-kanan">
                            <strong>+${item.poin} poin</strong>
                            <button type="button" class="btn-hapus-jenis" data-index="${indexAsli}"
                                aria-label="Hapus ${escapeHTML(item.nama)}" title="Hapus jenis prestasi">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');

            return `
                <div class="jenis-subkategori-group">
                    <div class="jenis-subkategori-header">
                        <span>${escapeHTML(sub)}</span>
                        <small>${items.length} aturan</small>
                    </div>
                    <div class="jenis-subkategori-items">${rowsHtml}</div>
                </div>
            `;
        }).join('');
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

    function renderPrestasiPagination(totalPages) {
        if (!prestasiPagination) return;
        prestasiPagination.innerHTML = '';
        if (totalPages <= 1) return;

        const prevButton = document.createElement('button');
        prevButton.type = 'button';
        prevButton.className = 'page-btn page-prev';
        prevButton.innerHTML = '<i class="fa-solid fa-chevron-left"></i>';
        prevButton.disabled = currentPrestasiPage === 1;
        prevButton.addEventListener('click', function () {
            if (currentPrestasiPage > 1) {
                currentPrestasiPage--;
                renderPrestasiTable();
            }
        });
        prestasiPagination.appendChild(prevButton);

        getCompactPages(currentPrestasiPage, totalPages).forEach(function (item) {
            if (item === '...') {
                const dots = document.createElement('span');
                dots.className = 'page-dots';
                dots.textContent = '...';
                dots.style.padding = '0 6px';
                dots.style.color = '#64748B';
                prestasiPagination.appendChild(dots);
                return;
            }

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'page-btn' + (item === currentPrestasiPage ? ' active' : '');
            button.textContent = item;
            button.addEventListener('click', function () {
                currentPrestasiPage = item;
                renderPrestasiTable();
            });
            prestasiPagination.appendChild(button);
        });

        const nextButton = document.createElement('button');
        nextButton.type = 'button';
        nextButton.className = 'page-btn page-next';
        nextButton.innerHTML = '<i class="fa-solid fa-chevron-right"></i>';
        nextButton.disabled = currentPrestasiPage === totalPages;
        nextButton.addEventListener('click', function () {
            if (currentPrestasiPage < totalPages) {
                currentPrestasiPage++;
                renderPrestasiTable();
            }
        });
        prestasiPagination.appendChild(nextButton);
    }

    function renderPrestasiTable() {
        const total = filteredPrestasiRows.length;
        const totalPages = Math.ceil(total / rowsPerPage);

        if (currentPrestasiPage > totalPages && totalPages > 0) {
            currentPrestasiPage = totalPages;
        }

        allPrestasiRows.forEach(row => {
            row.style.display = 'none';
        });

        const startIndex = (currentPrestasiPage - 1) * rowsPerPage;
        const endIndex = Math.min(startIndex + rowsPerPage, total);

        filteredPrestasiRows.slice(startIndex, endIndex).forEach((row, index) => {
            row.style.display = '';
            row.cells[0].textContent = startIndex + index + 1;
        });

        prestasiTable.style.display = total ? 'table' : 'none';
        prestasiEmpty.style.display = total ? 'none' : 'block';
        prestasiCount.textContent = total
            ? `Menampilkan ${startIndex + 1} sampai ${endIndex} dari ${total} catatan prestasi`
            : 'Menampilkan 0 catatan prestasi';

        renderPrestasiPagination(totalPages);
    }

    function filterPrestasi() {
        const keyword = searchPrestasi.value.toLowerCase();
        const bulan = filterBulan.value;
        const tahun = filterTahun.value;

        filteredPrestasiRows = allPrestasiRows.filter(row => {
            const tanggal = row.dataset.date || '';
            const cocokKata = row.innerText.toLowerCase().includes(keyword);
            const cocokBulan = !bulan || tanggal.substring(5, 7) === bulan;
            const cocokTahun = !tahun || tanggal.substring(0, 4) === tahun;
            return cocokKata && cocokBulan && cocokTahun;
        });

        currentPrestasiPage = 1;
        renderPrestasiTable();
    }

    searchPrestasi.addEventListener('input', filterPrestasi);
    filterBulan.addEventListener('change', filterPrestasi);
    filterTahun.addEventListener('change', filterPrestasi);

    window.bukaModalPrestasi = function () {
        inputTanggal.value = tanggalHariIni;
        inputDicatatOleh.value = pencatatDefault || '-';
        modalPrestasi.classList.add('show');
        setTimeout(() => cariNamaSiswa.focus(), 100);
    };

    window.tutupModalPrestasi = function () {
        modalPrestasi.classList.remove('show');
    };

    window.bukaJenisPrestasi = function () {
        renderDaftarJenisPrestasi();
        renderPilihanSubKategori();
        document.getElementById('modalJenisPrestasi').classList.add('show');
    };

    window.tutupJenisPrestasi = function () {
        document.getElementById('modalJenisPrestasi').classList.remove('show');
    };

    window.bukaTambahJenisPrestasi = function () {
        formTambahJenis.reset();
        poinJenisBaru.value = 5;
        pjJenisBaru.value = 'Semua Guru';
        modalTambahJenis.classList.add('show');
        setTimeout(() => namaJenisBaru.focus(), 100);
    };

    window.tutupTambahJenis = function () {
        modalTambahJenis.classList.remove('show');
    };

    window.tutupKonfirmasiHapusJenis = function () {
        modalHapusJenis.classList.remove('show');
        indeksJenisAkanDihapus = null;
    };

    window.bukaKonfirmasiHapusPrestasi = function (id, namaSiswa, namaKegiatan) {
        idRiwayatAkanDihapus = Number(id);
        const label = [namaSiswa, namaKegiatan].filter(Boolean).join(' — ');
        detailRiwayatAkanDihapus.textContent = label || 'ini';
        modalHapusRiwayat.classList.add('show');
    };

    window.tutupKonfirmasiHapusPrestasi = function () {
        modalHapusRiwayat.classList.remove('show');
        idRiwayatAkanDihapus = null;
    };

    btnKonfirmasiHapusRiwayat.addEventListener('click', async function () {
        if (!idRiwayatAkanDihapus) return;
        const id = idRiwayatAkanDihapus;

        try {
            const res = await fetch(`${routes.destroy}/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();

            if (!res.ok) {
                alert(data.message || 'Gagal menghapus catatan prestasi.');
                return;
            }

            tutupKonfirmasiHapusPrestasi();
            window.location.reload();
        } catch (err) {
            alert('Terjadi kesalahan saat menghapus catatan prestasi.');
        }
    });

    filterSubKategoriJenisEl.addEventListener('click', function (e) {
        const tombol = e.target.closest('.btn-filter-subkategori');
        if (!tombol) return;

        subKategoriAktifJenis = tombol.dataset.sub || 'SEMUA';
        renderDaftarJenisPrestasi();
    });

    daftarJenisPrestasiEl.addEventListener('click', function (e) {
        const tombol = e.target.closest('.btn-hapus-jenis');
        if (!tombol) return;

        indeksJenisAkanDihapus = Number(tombol.dataset.index);
        const kegiatan = daftarKegiatan[indeksJenisAkanDihapus];
        if (!kegiatan) return;

        namaJenisAkanDihapus.textContent = labelOpsiKegiatan(kegiatan);
        modalHapusJenis.classList.add('show');
    });

    btnKonfirmasiHapusJenis.addEventListener('click', async function () {
        if (indeksJenisAkanDihapus === null) return;
        const kegiatan = daftarKegiatan[indeksJenisAkanDihapus];
        if (!kegiatan) return;

        try {
            const res = await fetch(`${routes.destroyJenis}/${kegiatan.id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();

            if (!res.ok) {
                alert(data.message || 'Gagal menghapus jenis prestasi.');
                return;
            }

            daftarKegiatan.splice(indeksJenisAkanDihapus, 1);
            indeksJenisAkanDihapus = null;

            renderDaftarJenisPrestasi();
            renderPilihanSubKategori();
            modalHapusJenis.classList.remove('show');
        } catch (err) {
            alert('Terjadi kesalahan saat menghapus jenis prestasi.');
        }
    });

    formTambahJenis.addEventListener('submit', async function (e) {
        e.preventDefault();

        const nama = namaJenisBaru.value.trim();
        const kategori = kategoriJenisBaru.value;
        const tingkat = tingkatJenisBaru.value.trim();
        const pj = pjJenisBaru.value.trim();
        const poin = Number(poinJenisBaru.value);

        if (!nama || !Number.isInteger(poin) || poin < 1) {
            alert('Isi nama jenis prestasi dan jumlah poin minimal 1.');
            return;
        }

        try {
            const res = await fetch(routes.storeJenis, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    nama,
                    kategori,
                    tingkat: tingkat || null,
                    pj: pj || null,
                    poin
                })
            });
            const data = await res.json();

            if (!res.ok) {
                alert(data.message || 'Gagal menyimpan jenis prestasi.');
                return;
            }

            const createdId = Number(data.id ?? data.data?.id ?? Date.now());

            daftarKegiatan.push({
                id: createdId,
                nama,
                poin,
                kategori,
                tingkat,
                pj,
                badge: badgeKategori[kategori] || 'nonakademik'
            });

            renderDaftarJenisPrestasi();
            renderPilihanSubKategori();
            tutupTambahJenis();
        } catch (err) {
            alert('Terjadi kesalahan saat menyimpan jenis prestasi.');
        }
    });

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
        inputTingkat.value = kegiatan.tingkat || '-';
        inputPj.value = kegiatan.pj || '-';
    });

    formPrestasi.addEventListener('submit', async function (e) {
        e.preventDefault();

        const tanggal = inputTanggal.value;
        const kegiatan = ambilKegiatan(inputJenis.value);
        const keterangan = inputKeterangan.value.trim();

        if (!tanggal || !siswaTerpilih.length || !kegiatan) {
            alert('Mohon pilih tanggal, minimal satu siswa, sub kategori, dan jenis kegiatan.');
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
                    siswa: siswaTerpilih.map(s => s.id),
                    aturan_poin_id: kegiatan.id,
                    keterangan: keterangan || null
                })
            });

            const data = await res.json();

            if (!res.ok) {
                alert(data.message || 'Gagal menyimpan catatan prestasi.');
                return;
            }

            window.location.reload();
        } catch (err) {
            alert('Terjadi kesalahan saat menyimpan catatan prestasi.');
        }
    });

    document.querySelectorAll('.prestasi-modal').forEach(modal => {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) modal.classList.remove('show');
        });
    });

    renderPilihanSubKategori();
    renderDaftarJenisPrestasi();
    filterPrestasi();
});
</script>
@endpush