<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PoinPrestasiController extends Controller
{
    private const KATEGORI_PRESTASI_ID = 1;

    /**
     * Format tampilan kelas agar tidak dobel (misal tingkat 7 + kelas 7B -> 7B).
     */
    private function formatKelas(?string $tingkat, ?string $namaKelas): string
    {
        $t = trim((string)$tingkat);
        $k = trim((string)$namaKelas);

        if ($t === '') {
            return $k;
        }
        if ($k === '') {
            return $t;
        }
        if (str_starts_with(mb_strtolower($k), mb_strtolower($t))) {
            return $k;
        }

        return $t . ' ' .$k;
    }

    /**
     * Menampilkan halaman Poin Prestasi.
     */
    public function index()
    {
        // ==========================================
        // DATA SISWA
        // ==========================================
        $siswa = DB::table('siswa')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->where('siswa.status', 'aktif')
            ->select(
                'siswa.id',
                'siswa.nisn',
                'siswa.nama_lengkap',
                'siswa.poin_saat_ini',
                'kelas.tingkat',
                'kelas.nama_kelas'
            )
            ->orderBy('siswa.nama_lengkap')
            ->get()
            ->map(function ($s) {
                $s->kelas_tampilan =$this->formatKelas($s->tingkat,$s->nama_kelas);
                return $s;
            });

        // ==========================================
        // TOP 3 SISWA
        // ==========================================
        $topSiswa = DB::table('siswa')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->where('siswa.status', 'aktif')
            ->select(
                'siswa.id',
                'siswa.nama_lengkap',
                'siswa.poin_saat_ini',
                'kelas.tingkat',
                'kelas.nama_kelas'
            )
            ->orderByDesc('siswa.poin_saat_ini')
            ->orderBy('siswa.nama_lengkap')
            ->limit(3)
            ->get()
            ->map(function ($s) {
                $s->kelas_tampilan =$this->formatKelas($s->tingkat,$s->nama_kelas);
                return $s;
            });

        // ==========================================
        // JENIS PRESTASI
        // ==========================================
        $jenisPrestasi = DB::table('aturan_poin')
            ->where('kategori_id', self::KATEGORI_PRESTASI_ID)
            ->where('status_aturan', 'aktif')
            ->select(
                'id',
                'sub_kategori',
                'jenis',
                'tingkat',
                'pj',
                'nilai_poin'
            )
            ->orderBy('sub_kategori')
            ->orderBy('jenis')
            ->get()
            ->map(function ($item) {
                $item->kategori_tampilan =$item->sub_kategori ?: 'Prestasi';
                $item->nama_tampilan =$item->jenis;

                return $item;
            });

        // ==========================================
        // RIWAYAT PRESTASI
        // ==========================================
        $riwayatPrestasi = DB::table('transaksi_poin')
            ->join(
                'siswa',
                'transaksi_poin.siswa_id',
                '=',
                'siswa.id'
            )
            ->join(
                'kelas',
                'siswa.kelas_id',
                '=',
                'kelas.id'
            )
            ->leftJoin(
                'aturan_poin',
                'transaksi_poin.aturan_poin_id',
                '=',
                'aturan_poin.id'
            )
            ->leftJoin(
                'pengguna',
                'transaksi_poin.pengguna_id',
                '=',
                'pengguna.id'
            )
            ->where(
                'transaksi_poin.kategori_id',
                self::KATEGORI_PRESTASI_ID
            )
            ->where('transaksi_poin.jenis', 'apresiasi')
            ->select(
                'transaksi_poin.id',
                'transaksi_poin.tanggal_transaksi',
                'transaksi_poin.poin',
                'transaksi_poin.keterangan',
                'transaksi_poin.dicatat_oleh as dicatat_oleh_manual',
                'siswa.nama_lengkap',
                'siswa.poin_saat_ini',
                'kelas.tingkat',
                'kelas.nama_kelas',
                'aturan_poin.jenis as jenis_prestasi',
                'aturan_poin.sub_kategori as sub_kategori_prestasi',
                'aturan_poin.tingkat as tingkat_prestasi',
                'aturan_poin.pj',
                DB::raw("COALESCE(NULLIF(TRIM(transaksi_poin.dicatat_oleh), ''), pengguna.nama, pengguna.nama_pengguna, '-') as dicatat_oleh")
            )
            ->orderByDesc('transaksi_poin.tanggal_transaksi')
            ->orderByDesc('transaksi_poin.id')
            ->get()
            ->map(function ($row) {
                $row->kelas_tampilan =$this->formatKelas($row->tingkat,$row->nama_kelas);
                return $row;
            });

        // ==========================================
        // TAHUN RIWAYAT
        // ==========================================
        $tahunRiwayat =$riwayatPrestasi
            ->pluck('tanggal_transaksi')
            ->filter()
            ->map(function ($tanggal) {
                return date('Y', strtotime($tanggal));
            })
            ->unique()
            ->sortDesc()
            ->values();

        // ==========================================
        // NAMA PENCATAT DEFAULT (USER LOGIN)
        // ==========================================
        $penggunaAktif = Auth::user();
        $namaPencatatDefault =$penggunaAktif->nama
            ?? $penggunaAktif->nama_pengguna
            ?? DB::table('pengguna')
                ->whereIn('peran', ['admin', 'guru'])
                ->where('status', 'aktif')
                ->orderBy('id')
                ->value('nama')
            ?? '';

        // ==========================================
        // KIRIM DATA KE BLADE
        // ==========================================
        return view('admin.poin-prestasi', [
            'siswa' => $siswa,
            'topSiswa' => $topSiswa,
            'jenisPrestasi' => $jenisPrestasi,
            'riwayatPrestasi' => $riwayatPrestasi,
            'tahunRiwayat' => $tahunRiwayat,
            'namaPencatatDefault' => $namaPencatatDefault,
        ]);
    }

    /**
     * Mengambil ID pengguna pencatat.
     */
    private function ambilPenggunaId(): ?int
    {
        $id = Auth::id();

        if ($id) {
            return (int) $id;
        }

        $id = DB::table('pengguna')
            ->whereIn('peran', ['admin', 'guru'])
            ->where('status', 'aktif')
            ->orderBy('id')
            ->value('id');

        return $id ? (int) $id : null;
    }

    /**
     * Menyimpan catatan prestasi siswa.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal_transaksi' => [
                'required',
                'date',
            ],
            'siswa' => [
                'required',
                'array',
                'min:1',
            ],
            'siswa.*' => [
                'required',
                'integer',
                'distinct',
                'exists:siswa,id',
            ],
            'aturan_poin_id' => [
                'required',
                'integer',
                'exists:aturan_poin,id',
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data yang dimasukkan belum valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $aturan = DB::table('aturan_poin')
            ->where('id', $request->aturan_poin_id)
            ->where('kategori_id', self::KATEGORI_PRESTASI_ID)
            ->where('status_aturan', 'aktif')
            ->first();

        if (!$aturan) {
            return response()->json([
                'message' => 'Jenis prestasi tidak ditemukan atau sudah nonaktif.',
            ], 422);
        }

        $penggunaId =$this->ambilPenggunaId();

        if (!$penggunaId) {
            return response()->json([
                'message' => 'Pengguna pencatat tidak ditemukan. Periksa data pengguna aktif.',
            ], 422);
        }

        $pencatatRow = DB::table('pengguna')
            ->where('id', $penggunaId)
            ->select('nama', 'nama_pengguna')
            ->first();

        $dicatatOlehSimpan =$pencatatRow
            ? (trim((string) ($pencatatRow->nama ?: $pencatatRow->nama_pengguna)) ?: null)
            : null;

        DB::transaction(function () use (
            $request,$aturan,
            $penggunaId,$dicatatOlehSimpan
        ) {
            foreach ($request->siswa as $siswaId) {$siswa = DB::table('siswa')
                    ->where('id', $siswaId)
                    ->where('status', 'aktif')
                    ->lockForUpdate()
                    ->first();

                if (!$siswa) {
                    throw new \RuntimeException(
                        'Salah satu siswa tidak aktif atau tidak ditemukan.'
                    );
                }

                $poinBaru = (int) $siswa->poin_saat_ini + (int)$aturan->nilai_poin;

                DB::table('siswa')
                    ->where('id', $siswaId)
                    ->update([
                        'poin_saat_ini' => $poinBaru,
                    ]);

                DB::table('transaksi_poin')->insert([
                    'siswa_id' => $siswaId,
                    'pengguna_id' => $penggunaId,
                    'kategori_id' => self::KATEGORI_PRESTASI_ID,
                    'aturan_poin_id' => $aturan->id,
                    'jenis' => 'apresiasi',
                    'poin' => (int) $aturan->nilai_poin,
                    'keterangan' => $request->keterangan ?? '',
                    'dicatat_oleh' => $dicatatOlehSimpan,
                    'tanggal_transaksi' => $request->tanggal_transaksi,
                    'dibuat_pada' => now(),
                    'diperbarui_pada' => now(),
                ]);
            }
        });

        return response()->json([
            'message' => 'Catatan prestasi berhasil disimpan.',
        ]);
    }

    /**
     * Menghapus transaksi prestasi dan mengurangi kembali poin siswa.
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {$transaksi = DB::table('transaksi_poin')
                ->where('id', $id)
                ->where('kategori_id', self::KATEGORI_PRESTASI_ID)
                ->where('jenis', 'apresiasi')
                ->lockForUpdate()
                ->first();

            if (!$transaksi) {
                abort(404, 'Catatan prestasi tidak ditemukan.');
            }

            $siswa = DB::table('siswa')
                ->where('id', $transaksi->siswa_id)
                ->lockForUpdate()
                ->first();

            if ($siswa) {$poinBaru = max(
                    0,
                    (int) $siswa->poin_saat_ini - (int)$transaksi->poin
                );

                DB::table('siswa')
                    ->where('id', $siswa->id)
                    ->update([
                        'poin_saat_ini' => $poinBaru,
                    ]);
            }

            DB::table('transaksi_poin')
                ->where('id', $id)
                ->delete();
        });

        return response()->json([
            'message' => 'Catatan prestasi berhasil dihapus.',
        ]);
    }

    /**
     * Menambahkan jenis prestasi baru.
     */
    public function storeJenis(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => [
                'required',
                'string',
                'max:255',
            ],
            'kategori' => [
                'required',
                'in:Murid Teladan,Akademik,Non Akademik,Ibadah,Kedisiplinan,Akhlak,Aktif Berorganisasi,Kemasyarakatan',
            ],
            'tingkat' => [
                'nullable',
                'string',
                'max:50',
            ],
            'pj' => [
                'nullable',
                'string',
                'max:100',
            ],
            'poin' => [
                'required',
                'integer',
                'min:1',
                'max:9999',
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data jenis prestasi belum valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $namaBersih = trim($request->nama);$kategoriBersih = trim($request->kategori);$tingkatBersih = $request->filled('tingkat') ? trim($request->tingkat) : null;
        $pjBersih = $request->filled('pj') ? trim($request->pj) : null;

        $sudahAda = DB::table('aturan_poin')
            ->where('kategori_id', self::KATEGORI_PRESTASI_ID)
            ->where('status_aturan', 'aktif')
            ->whereRaw('LOWER(jenis) = ?', [mb_strtolower($namaBersih)])
            ->whereRaw('LOWER(COALESCE(sub_kategori, \'\')) = ?', [mb_strtolower($kategoriBersih)])
            ->whereRaw('LOWER(COALESCE(tingkat, \'\')) = ?', [mb_strtolower($tingkatBersih ?? '')])
            ->exists();

        if ($sudahAda) {
            return response()->json([
                'message' => 'Jenis prestasi tersebut sudah terdaftar.',
            ], 422);
        }

        $id = DB::table('aturan_poin')->insertGetId([
            'kategori_id' => self::KATEGORI_PRESTASI_ID,
            'sub_kategori' => $kategoriBersih,
            'jenis' => $namaBersih,
            'tingkat' => $tingkatBersih,
            'pj' => $pjBersih,
            'jenis_sanksi' => null,
            'sanksi' => null,
            'status_aturan' => 'aktif',
            'nilai_poin' => (int) $request->poin,
            'dibuat_pada' => now(),
            'diperbarui_pada' => now(),
        ]);

        return response()->json([
            'message' => 'Jenis prestasi berhasil ditambahkan.',
            'id' => $id,
        ]);
    }

    /**
     * Menonaktifkan jenis prestasi.
     * Tidak menghapus permanen agar riwayat lama tetap aman.
     */
    public function destroyJenis($id)
    {
        $aturan = DB::table('aturan_poin')
            ->where('id', $id)
            ->where('kategori_id', self::KATEGORI_PRESTASI_ID)
            ->where('status_aturan', 'aktif')
            ->first();

        if (!$aturan) {
            return response()->json([
                'message' => 'Jenis prestasi tidak ditemukan.',
            ], 404);
        }

        DB::table('aturan_poin')
            ->where('id', $id)
            ->update([
                'status_aturan' => 'nonaktif',
                'diperbarui_pada' => now(),
            ]);

        return response()->json([
            'message' => 'Jenis prestasi berhasil dinonaktifkan.',
        ]);
    }
}