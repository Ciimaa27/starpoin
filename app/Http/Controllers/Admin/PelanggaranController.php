<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PelanggaranController extends Controller
{
    private function ambilPenggunaId(): ?int
    {
        $sessionUserId = session('auth_user_id');
        if (!empty($sessionUserId)) {
            return (int) $sessionUserId;
        }

        $authId = Auth::id();
        if ($authId) {
            return (int) $authId;
        }

        if (Schema::hasTable('pengguna')) {
            $id = DB::table('pengguna')
                ->whereIn('peran', ['admin', 'guru', 'walas', 'wali_kelas', 'kesiswaan'])
                ->orderBy('id')
                ->value('id');

            return $id ? (int) $id : null;
        }

        return null;
    }

    private function ambilNamaPencatat(?int $penggunaId): string
    {
        $sessionNama = trim((string) session('auth_nama'));
        if ($sessionNama !== '') {
            return $sessionNama;
        }

        $authUser = Auth::user();
        if ($authUser) {
            $authNama = trim((string) ($authUser->nama ?? $authUser->nama_lengkap ?? $authUser->name ?? $authUser->nama_pengguna ?? ''));
            if ($authNama !== '') {
                return $authNama;
            }
        }

        if ($penggunaId && Schema::hasTable('pengguna')) {
            $row = DB::table('pengguna')
                ->where('id', $penggunaId)
                ->first();

            if ($row) {
                $dbNama = trim((string) ($row->nama ?? $row->nama_lengkap ?? $row->name ?? $row->nama_pengguna ?? ''));
                if ($dbNama !== '') {
                    return $dbNama;
                }
            }
        }

        return 'Pengguna';
    }

    private function ambilTopTigaPelanggar()
    {
        $hasPenggunaJoin = Schema::hasTable('transaksi_poin') && Schema::hasColumn('transaksi_poin', 'pengguna_id') && Schema::hasTable('pengguna');

        $query = DB::table('transaksi_poin as tp')
            ->join('siswa as s', 'tp.siswa_id', '=', 's.id')
            ->leftJoin('kelas as k', 's.kelas_id', '=', 'k.id');

        if ($hasPenggunaJoin) {
            $query->leftJoin('pengguna as p', 'tp.pengguna_id', '=', 'p.id');
        }

        $pencatatExpr = $hasPenggunaJoin
            ? "COALESCE(NULLIF(TRIM(tp.dicatat_oleh), ''), NULLIF(TRIM(p.nama), ''), NULLIF(TRIM(p.nama_pengguna), ''), 'Pengguna')"
            : "COALESCE(NULLIF(TRIM(tp.dicatat_oleh), ''), 'Pengguna')";

        return $query
            ->where('tp.kategori_id', 2)
            ->where('tp.jenis', 'pelanggaran')
            ->where('s.status', 'aktif')
            ->select(
                's.id',
                's.nama_lengkap',
                's.poin_saat_ini',
                'k.tingkat',
                'k.nama_kelas',
                DB::raw('SUM(ABS(COALESCE(tp.poin, 0))) as total_poin_pelanggaran'),
                DB::raw("MAX({$pencatatExpr}) as pencatat_terakhir")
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
        $hasPenggunaJoin = Schema::hasTable('transaksi_poin') && Schema::hasColumn('transaksi_poin', 'pengguna_id') && Schema::hasTable('pengguna');

        $queryRiwayat = DB::table('transaksi_poin as tp')
            ->join('siswa as s', 'tp.siswa_id', '=', 's.id')
            ->leftJoin('kelas as k', 's.kelas_id', '=', 'k.id')
            ->leftJoin('aturan_poin as ap', 'tp.aturan_poin_id', '=', 'ap.id');

        if ($hasPenggunaJoin) {
            $queryRiwayat->leftJoin('pengguna as p', 'tp.pengguna_id', '=', 'p.id');
        }

        $dicatatOlehSelect = $hasPenggunaJoin
            ? DB::raw("COALESCE(NULLIF(TRIM(tp.dicatat_oleh), ''), NULLIF(TRIM(p.nama), ''), NULLIF(TRIM(p.nama_pengguna), ''), 'Pengguna') as dicatat_oleh")
            : DB::raw("COALESCE(NULLIF(TRIM(tp.dicatat_oleh), ''), 'Pengguna') as dicatat_oleh");

        $riwayatPelanggaran = $queryRiwayat
            ->where('tp.kategori_id', 2)
            ->where('tp.jenis', 'pelanggaran')
            ->select([
                'tp.id',
                'tp.siswa_id',
                'tp.aturan_poin_id',
                'tp.jenis',
                'tp.poin',
                'tp.poin_sesudah',
                'tp.keterangan',
                $dicatatOlehSelect,
                'tp.sanksi',
                'tp.tanggal_transaksi',
                's.nama_lengkap',
                's.nisn',
                'k.tingkat',
                'k.nama_kelas',
                'ap.jenis as nama_jenis_aturan',
                'ap.jenis_sanksi',
                'ap.sub_kategori',
                'ap.pj',
            ])
            ->orderByDesc('tp.tanggal_transaksi')
            ->orderByDesc('tp.id')
            ->get()
            ->map(function ($row) {
                $row->kelas_tampilan = $this->formatKelas($row->tingkat, $row->nama_kelas);
                return $row;
            });

        $aturanPelanggaran = DB::table('aturan_poin')
            ->where('kategori_id', 2)
            ->where('status_aturan', 'aktif')
            ->orderBy('sub_kategori')
            ->orderBy('jenis')
            ->get();

        $daftarSiswa = DB::table('siswa as s')
            ->leftJoin('kelas as k', 's.kelas_id', '=', 'k.id')
            ->where('s.status', 'aktif')
            ->select([
                's.id',
                's.nisn',
                's.nama_lengkap',
                's.poin_saat_ini',
                'k.tingkat',
                'k.nama_kelas',
            ])
            ->orderBy('s.nama_lengkap')
            ->get()
            ->map(function ($s) {
                $s->kelas_tampilan = $this->formatKelas($s->tingkat, $s->nama_kelas);
                return $s;
            });

        $topPelanggar = $this->ambilTopTigaPelanggar();

        $penggunaId = $this->ambilPenggunaId();
        $namaPencatatDefault = $this->ambilNamaPencatat($penggunaId);

        return view('admin.pelanggaran', compact(
            'riwayatPelanggaran',
            'aturanPelanggaran',
            'daftarSiswa',
            'topPelanggar',
            'namaPencatatDefault'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'aturan_poin_id'    => ['required', 'integer', 'exists:aturan_poin,id'],
            'keterangan'        => ['nullable', 'string'],
            'siswa_ids'         => ['required', 'array', 'min:1'],
            'siswa_ids.*'       => ['integer', 'exists:siswa,id'],
        ]);

        $aturan = DB::table('aturan_poin')
            ->where('id', $validated['aturan_poin_id'])
            ->where('kategori_id', 2)
            ->first();

        if (!$aturan) {
            return response()->json(['message' => 'Aturan pelanggaran tidak ditemukan.'], 404);
        }

        $penggunaId = $this->ambilPenggunaId() ?? 1;
        $namaPencatat = $this->ambilNamaPencatat($penggunaId);
        $poinKurang = abs((int) $aturan->nilai_poin);
        $now = Carbon::now();
        $items = [];

        DB::transaction(function () use ($validated, $aturan, $penggunaId, $namaPencatat, $poinKurang, $now, &$items) {
            foreach ($validated['siswa_ids'] as $siswaId) {
                $siswa = DB::table('siswa as s')
                    ->leftJoin('kelas as k', 's.kelas_id', '=', 'k.id')
                    ->where('s.id', $siswaId)
                    ->select('s.*', 'k.tingkat', 'k.nama_kelas')
                    ->lockForUpdate()
                    ->first();

                if (!$siswa) {
                    continue;
                }

                $poinSesudah = max(0, (int) $siswa->poin_saat_ini - $poinKurang);

                DB::table('siswa')
                    ->where('id', $siswa->id)
                    ->update([
                        'poin_saat_ini'   => $poinSesudah,
                        'diperbarui_pada' => $now,
                    ]);

                $transaksiId = DB::table('transaksi_poin')->insertGetId([
                    'siswa_id'          => $siswa->id,
                    'pengguna_id'       => $penggunaId,
                    'kategori_id'       => 2,
                    'aturan_poin_id'    => $aturan->id,
                    'jenis'             => 'pelanggaran',
                    'poin'              => $poinKurang,
                    'poin_sesudah'      => $poinSesudah,
                    'keterangan'        => $validated['keterangan'] ?? '',
                    'dicatat_oleh'      => $namaPencatat,
                    'sanksi'            => $aturan->sanksi,
                    'tanggal_transaksi' => $validated['tanggal_transaksi'],
                    'dibuat_pada'       => $now,
                    'diperbarui_pada'   => $now,
                ]);

                $items[] = [
                    'id'                => $transaksiId,
                    'siswa_id'          => (int) $siswa->id,
                    'nama_lengkap'      => $siswa->nama_lengkap,
                    'nisn'              => $siswa->nisn ?? '',
                    'kelas_tampilan'    => $this->formatKelas($siswa->tingkat, $siswa->nama_kelas),
                    'aturan_poin_id'    => (int) $aturan->id,
                    'jenis_nama'        => $aturan->jenis,
                    'jenis_sanksi'      => $aturan->jenis_sanksi,
                    'sanksi'            => $aturan->sanksi,
                    'poin'              => $poinKurang,
                    'poin_sesudah'      => $poinSesudah,
                    'keterangan'        => $validated['keterangan'] ?? '',
                    'dicatat_oleh'      => $namaPencatat,
                    'tanggal_transaksi' => $validated['tanggal_transaksi'],
                ];
            }
        });

        return response()->json([
            'message'       => 'Catatan pelanggaran berhasil disimpan.',
            'items'         => $items,
            'top_pelanggar' => $this->ambilTopTigaPelanggar(),
        ], 201);
    }

    public function destroy($id)
    {
        $now = Carbon::now();

        DB::transaction(function () use ($id, $now) {
            $transaksi = DB::table('transaksi_poin')
                ->where('id', $id)
                ->where('kategori_id', 2)
                ->where('jenis', 'pelanggaran')
                ->lockForUpdate()
                ->first();

            if (!$transaksi) {
                abort(404, 'Catatan pelanggaran tidak ditemukan.');
            }

            $siswa = DB::table('siswa')
                ->where('id', $transaksi->siswa_id)
                ->lockForUpdate()
                ->first();

            if ($siswa) {
                DB::table('siswa')
                    ->where('id', $siswa->id)
                    ->update([
                        'poin_saat_ini'   => (int) $siswa->poin_saat_ini + abs((int) $transaksi->poin),
                        'diperbarui_pada' => $now,
                    ]);
            }

            DB::table('transaksi_poin')
                ->where('id', $id)
                ->delete();
        });

        return response()->json([
            'message'       => 'Catatan pelanggaran berhasil dihapus.',
            'top_pelanggar' => $this->ambilTopTigaPelanggar(),
        ]);
    }

    public function storeJenis(Request $request)
    {
        $validated = $request->validate([
            'sub_kategori' => ['required', 'string', 'max:100'],
            'jenis'        => ['required', 'string', 'max:255'],
            'jenis_sanksi' => ['required', 'in:ringan,sedang,berat'],
            'nilai_poin'   => ['required', 'integer', 'min:0', 'max:1000'],
            'pj'           => ['nullable', 'string', 'max:100'],
            'sanksi'       => ['nullable', 'string'],
        ]);

        $now = Carbon::now();
        $data = [
            'kategori_id'     => 2,
            'sub_kategori'    => $validated['sub_kategori'],
            'jenis'           => $validated['jenis'],
            'tingkat'         => null,
            'pj'              => $validated['pj'] ?? 'Semua Guru',
            'jenis_sanksi'    => $validated['jenis_sanksi'],
            'sanksi'          => $validated['sanksi'] ?? '-',
            'status_aturan'   => 'aktif',
            'nilai_poin'      => (int) $validated['nilai_poin'],
            'dibuat_pada'     => $now,
            'diperbarui_pada' => $now,
        ];

        $id = DB::table('aturan_poin')->insertGetId($data);
        $data['id'] = $id;

        return response()->json([
            'message' => 'Jenis pelanggaran berhasil ditambahkan.',
            'data'    => $data,
        ], 201);
    }

    public function destroyJenis($id)
    {
        $affected = DB::table('aturan_poin')
            ->where('id', $id)
            ->where('kategori_id', 2)
            ->update([
                'status_aturan'   => 'nonaktif',
                'diperbarui_pada' => Carbon::now(),
            ]);

        if (!$affected) {
            return response()->json(['message' => 'Jenis pelanggaran tidak ditemukan.'], 404);
        }

        return response()->json(['message' => 'Jenis pelanggaran berhasil dihapus.']);
    }

    private function formatKelas($tingkat, $namaKelas): string
    {
        $t = trim((string) ($tingkat ?? ''));
        $k = trim((string) ($namaKelas ?? ''));
        if ($t === '') return $k !== '' ? $k : '-';
        if ($k === '') return $t;
        if (stripos($k, $t) === 0) return $k;
        return "{$t} {$k}";
    }
}