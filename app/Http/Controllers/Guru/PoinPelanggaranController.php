<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PoinPelanggaranController extends Controller
{
    private const KATEGORI_PELANGGARAN_ID = 2;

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

    private function ambilTopTigaPelanggar()
    {
        return DB::table('transaksi_poin as tp')
            ->join('siswa as s', 'tp.siswa_id', '=', 's.id')
            ->leftJoin('kelas as k', 's.kelas_id', '=', 'k.id')
            ->where('tp.kategori_id', self::KATEGORI_PELANGGARAN_ID)
            ->where('tp.jenis', 'pelanggaran')
            ->where('s.status', 'aktif')
            ->select(
                's.id',
                's.nama_lengkap',
                's.poin_saat_ini',
                'k.tingkat',
                'k.nama_kelas',
                DB::raw('SUM(ABS(COALESCE(tp.poin, 0))) as total_poin_pelanggaran')
            )
            ->groupBy('s.id', 's.nama_lengkap', 's.poin_saat_ini', 'k.tingkat', 'k.nama_kelas')
            ->orderByDesc('total_poin_pelanggaran')
            ->orderBy('s.nama_lengkap')
            ->limit(3)
            ->get()
            ->map(function ($item) {
                $item->kelas_tampilan = $this->formatKelas($item->tingkat, $item->nama_kelas);
                $item->total_poin_pelanggaran = (int) $item->total_poin_pelanggaran;
                return $item;
            });
    }

    public function index()
    {
        $daftarSiswa = DB::table('siswa')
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

        $topPelanggar = $this->ambilTopTigaPelanggar();

        $aturanPelanggaran = DB::table('aturan_poin')
            ->where('kategori_id', self::KATEGORI_PELANGGARAN_ID)
            ->where('status_aturan', 'aktif')
            ->select(
                'id',
                'sub_kategori',
                'jenis',
                'jenis_sanksi',
                'sanksi',
                'pj',
                'nilai_poin'
            )
            ->orderBy('sub_kategori')
            ->orderBy('jenis')
            ->get();

        $riwayatPelanggaran = DB::table('transaksi_poin')
            ->join('siswa', 'transaksi_poin.siswa_id', '=', 'siswa.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->leftJoin('aturan_poin', 'transaksi_poin.aturan_poin_id', '=', 'aturan_poin.id')
            ->leftJoin('pengguna', 'transaksi_poin.pengguna_id', '=', 'pengguna.id')
            ->where('transaksi_poin.kategori_id', self::KATEGORI_PELANGGARAN_ID)
            ->where('transaksi_poin.jenis', 'pelanggaran')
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
                'aturan_poin.sub_kategori',
                'aturan_poin.jenis as nama_jenis_aturan',
                'aturan_poin.jenis_sanksi',
                'aturan_poin.sanksi',
                'aturan_poin.pj',
                DB::raw("COALESCE(NULLIF(TRIM(transaksi_poin.dicatat_oleh), ''), pengguna.nama, pengguna.nama_pengguna, '-') as dicatat_oleh")
            )
            ->orderByDesc('transaksi_poin.tanggal_transaksi')
            ->orderByDesc('transaksi_poin.id')
            ->get()
            ->map(function ($row) {
                $row->kelas_tampilan = $this->formatKelas($row->tingkat, $row->nama_kelas);
                return $row;
            });

        $tahunRiwayat = $riwayatPelanggaran
            ->pluck('tanggal_transaksi')
            ->filter()
            ->map(fn ($tgl) => Carbon::parse($tgl)->format('Y'))
            ->unique()
            ->sortDesc()
            ->values();

        $penggunaId = $this->ambilPenggunaId();
        $namaPencatatDefault = $this->ambilNamaPencatat($penggunaId);

        return view('guru.pelanggaran', compact(
            'daftarSiswa',
            'topPelanggar',
            'aturanPelanggaran',
            'riwayatPelanggaran',
            'tahunRiwayat',
            'namaPencatatDefault'
        ));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal_transaksi' => ['required', 'date'],
            'siswa_ids' => ['required', 'array', 'min:1'],
            'siswa_ids.*' => ['required', 'integer', 'distinct', 'exists:siswa,id'],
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
            ->where('kategori_id', self::KATEGORI_PELANGGARAN_ID)
            ->where('status_aturan', 'aktif')
            ->first();

        if (!$aturan) {
            return response()->json([
                'message' => 'Jenis pelanggaran tidak ditemukan atau sudah nonaktif.',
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
        $potonganPoin = abs((int) $aturan->nilai_poin);

        $catatanBaru = [];

        DB::transaction(function () use (
            $request,
            $aturan,
            $penggunaId,
            $dicatatOlehSimpan,
            $potonganPoin,
            &$catatanBaru
        ) {
            $now = now();

            foreach ($request->siswa_ids as $siswaId) {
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

                $poinBaru = max(0, (int) $siswa->poin_saat_ini - $potonganPoin);

                DB::table('siswa')
                    ->where('id', $siswaId)
                    ->update([
                        'poin_saat_ini' => $poinBaru,
                        'diperbarui_pada' => $now,
                    ]);

                $idTransaksi = DB::table('transaksi_poin')->insertGetId([
                    'siswa_id' => $siswaId,
                    'pengguna_id' => $penggunaId,
                    'kategori_id' => self::KATEGORI_PELANGGARAN_ID,
                    'aturan_poin_id' => $aturan->id,
                    'jenis' => 'pelanggaran',
                    'poin' => -$potonganPoin,
                    'keterangan' => $request->keterangan ?? '',
                    'dicatat_oleh' => $dicatatOlehSimpan,
                    'tanggal_transaksi' => $request->tanggal_transaksi,
                    'dibuat_pada' => $now,
                    'diperbarui_pada' => $now,
                ]);

                $catatanBaru[] = [
                    'id' => $idTransaksi,
                    'siswa_id' => (int) $siswa->id,
                    'nama_siswa' => $siswa->nama_lengkap,
                    'kelas_tampilan' => $this->formatKelas($siswa->tingkat, $siswa->nama_kelas),
                    'poin' => -$potonganPoin,
                    'poin_sesudah' => $poinBaru,
                ];
            }
        });

        return response()->json([
            'message' => 'Catatan pelanggaran berhasil disimpan.',
            'catatan' => $catatanBaru,
            'top_pelanggar' => $this->ambilTopTigaPelanggar(),
        ]);
    }
}