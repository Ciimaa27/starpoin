<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PoinPrestasiController extends Controller
{
    private const KATEGORI_PRESTASI_ID = 1;

    private function formatKelas(?string $tingkat, ?string $namaKelas): string
    {
        $t = trim((string) $tingkat);
        $k = trim((string) $namaKelas);

        if ($t === '') {
            return $k;
        }
        if ($k === '') {
            return $t;
        }
        if (str_starts_with(mb_strtolower($k), mb_strtolower($t))) {
            return $k;
        }

        return $t . ' ' . $k;
    }

    private function slugBadge(?string $kategori): string
    {
        $key = mb_strtolower(trim((string) $kategori));

        return match (true) {
            str_contains($key, 'akademik') && !str_contains($key, 'non') => 'akademik',
            str_contains($key, 'ibadah') || str_contains($key, 'agama') => 'keagamaan',
            str_contains($key, 'olahraga') => 'olahraga',
            str_contains($key, 'seni') || str_contains($key, 'kreatif') => 'seni',
            str_contains($key, 'pimpin') || str_contains($key, 'organisasi') || str_contains($key, 'disiplin') => 'kepemimpinan',
            default => 'nonakademik',
        };
    }

    private function ambilPenggunaId(): ?int
    {
        $sessionUserId = session('auth_user_id');
        if (!empty($sessionUserId)) {
            return (int) $sessionUserId;
        }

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

    private function ambilNamaPencatat(?int $penggunaId): string
    {
        $sessionNama = trim((string) session('auth_nama'));
        if ($sessionNama !== '') {
            return $sessionNama;
        }

        if (!$penggunaId) {
            return '';
        }

        $pencatatRow = DB::table('pengguna')
            ->where('id', $penggunaId)
            ->select('nama', 'nama_pengguna')
            ->first();

        return $pencatatRow
            ? (trim((string) ($pencatatRow->nama ?: $pencatatRow->nama_pengguna)) ?: '')
            : '';
    }

    private function ambilTopTiga()
    {
        return DB::table('siswa')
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
                $s->kelas_tampilan = $this->formatKelas($s->tingkat, $s->nama_kelas);
                return $s;
            });
    }

    public function index()
    {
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
                $s->kelas_tampilan = $this->formatKelas($s->tingkat, $s->nama_kelas);
                return $s;
            });

        $topSiswa = $this->ambilTopTiga();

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
                $item->kategori_tampilan = $item->sub_kategori ?: 'Prestasi';
                $item->nama_tampilan = $item->jenis;
                $item->badge = $this->slugBadge($item->kategori_tampilan);
                return $item;
            });

        $riwayatPrestasi = DB::table('transaksi_poin')
            ->join('siswa', 'transaksi_poin.siswa_id', '=', 'siswa.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->leftJoin('aturan_poin', 'transaksi_poin.aturan_poin_id', '=', 'aturan_poin.id')
            ->leftJoin('pengguna', 'transaksi_poin.pengguna_id', '=', 'pengguna.id')
            ->where('transaksi_poin.kategori_id', self::KATEGORI_PRESTASI_ID)
            ->where('transaksi_poin.jenis', 'apresiasi')
            ->select(
                'transaksi_poin.id',
                'transaksi_poin.tanggal_transaksi',
                'transaksi_poin.poin',
                'transaksi_poin.keterangan',
                'siswa.id as siswa_id',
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
                $row->kelas_tampilan = $this->formatKelas($row->tingkat, $row->nama_kelas);
                $row->kategori_tampilan = $row->sub_kategori_prestasi ?: 'Prestasi';
                $row->jenis_tampilan = $row->jenis_prestasi ?: ($row->keterangan ?: 'Apresiasi Prestasi');
                $row->badge = $this->slugBadge($row->kategori_tampilan);
                $row->tanggal_iso = $row->tanggal_transaksi
                    ? date('Y-m-d', strtotime((string) $row->tanggal_transaksi))
                    : '';
                $row->tanggal_tampilan = $row->tanggal_transaksi
                    ? Carbon::parse($row->tanggal_transaksi)->locale('id')->translatedFormat('d M Y')
                    : '-';
                return $row;
            });

        $tahunRiwayat = $riwayatPrestasi
            ->pluck('tanggal_iso')
            ->filter()
            ->map(fn ($tgl) => substr($tgl, 0, 4))
            ->unique()
            ->sortDesc()
            ->values();

        $penggunaId = $this->ambilPenggunaId();
        $namaPencatatDefault = $this->ambilNamaPencatat($penggunaId);

        return view('guru.poin-prestasi', compact(
            'siswa',
            'topSiswa',
            'jenisPrestasi',
            'riwayatPrestasi',
            'tahunRiwayat',
            'namaPencatatDefault'
        ));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal_transaksi' => ['required', 'date'],
            'siswa' => ['required', 'array', 'min:1'],
            'siswa.*' => ['required', 'integer', 'distinct', 'exists:siswa,id'],
            'aturan_poin_id' => ['required', 'integer', 'exists:aturan_poin,id'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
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

        $penggunaId = $this->ambilPenggunaId();
        if (!$penggunaId) {
            return response()->json([
                'message' => 'Pengguna pencatat tidak ditemukan.',
            ], 422);
        }

        $namaPencatat = $this->ambilNamaPencatat($penggunaId);
        $dicatatOlehSimpan = $namaPencatat !== '' ? $namaPencatat : null;

        $catatanBaru = [];

        DB::transaction(function () use (
            $request,
            $aturan,
            $penggunaId,
            $dicatatOlehSimpan,
            $namaPencatat,
            &$catatanBaru
        ) {
            $now = now();

            foreach ($request->siswa as $siswaId) {
                $siswa = DB::table('siswa')
                    ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
                    ->where('siswa.id', $siswaId)
                    ->where('siswa.status', 'aktif')
                    ->select(
                        'siswa.id',
                        'siswa.nama_lengkap',
                        'siswa.poin_saat_ini',
                        'kelas.tingkat',
                        'kelas.nama_kelas'
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$siswa) {
                    throw new \RuntimeException('Salah satu siswa tidak aktif atau tidak ditemukan.');
                }

                $poinBaru = (int) $siswa->poin_saat_ini + (int) $aturan->nilai_poin;

                DB::table('siswa')
                    ->where('id', $siswaId)
                    ->update([
                        'poin_saat_ini' => $poinBaru,
                        'diperbarui_pada' => $now,
                    ]);

                $idTransaksi = DB::table('transaksi_poin')->insertGetId([
                    'siswa_id' => $siswaId,
                    'pengguna_id' => $penggunaId,
                    'kategori_id' => self::KATEGORI_PRESTASI_ID,
                    'aturan_poin_id' => $aturan->id,
                    'jenis' => 'apresiasi',
                    'poin' => (int) $aturan->nilai_poin,
                    'keterangan' => $request->keterangan ?? '',
                    'dicatat_oleh' => $dicatatOlehSimpan,
                    'tanggal_transaksi' => $request->tanggal_transaksi,
                    'dibuat_pada' => $now,
                    'diperbarui_pada' => $now,
                ]);

                $kategoriTampilan = $aturan->sub_kategori ?: 'Prestasi';
                $tanggalIso = date('Y-m-d', strtotime((string) $request->tanggal_transaksi));

                $catatanBaru[] = [
                    'id' => $idTransaksi,
                    'siswa_id' => (int) $siswa->id,
                    'tanggal_iso' => $tanggalIso,
                    'tanggal_tampilan' => Carbon::parse($tanggalIso)->locale('id')->translatedFormat('d M Y'),
                    'nama_siswa' => $siswa->nama_lengkap,
                    'kelas_tampilan' => $this->formatKelas($siswa->tingkat, $siswa->nama_kelas),
                    'kategori_tampilan' => $kategoriTampilan,
                    'badge' => $this->slugBadge($kategoriTampilan),
                    'jenis_tampilan' => $aturan->jenis,
                    'tingkat_prestasi' => $aturan->tingkat ?? '',
                    'pj' => $aturan->pj ?: '-',
                    'dicatat_oleh' => $namaPencatat !== '' ? $namaPencatat : '-',
                    'poin' => (int) $aturan->nilai_poin,
                    'poin_saat_ini' => $poinBaru,
                    'keterangan' => trim((string) ($request->keterangan ?? '')),
                ];
            }
        });

        $topTiga = $this->ambilTopTiga()->map(function ($s) {
            return [
                'id' => (int) $s->id,
                'nama_lengkap' => $s->nama_lengkap,
                'poin_saat_ini' => (int) $s->poin_saat_ini,
                'kelas_tampilan' => $s->kelas_tampilan,
            ];
        });

        return response()->json([
            'message' => 'Catatan prestasi berhasil disimpan.',
            'catatan' => $catatanBaru,
            'top_tiga' => $topTiga,
        ]);
    }
}