<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporanSiswa = collect();
        $daftarTingkat = collect();

        if (Schema::hasTable('siswa')) {
            $hasKelasTable = Schema::hasTable('kelas');

            $query = DB::table('siswa')
                ->when($hasKelasTable && Schema::hasColumn('siswa', 'kelas_id'), function ($q) {
                    $q->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id');
                });

            $selects = ['siswa.id'];

            $selects[] = Schema::hasColumn('siswa', 'nis')
                ? 'siswa.nis'
                : DB::raw("'' as nis");

            $selects[] = Schema::hasColumn('siswa', 'nisn')
                ? 'siswa.nisn'
                : DB::raw("'' as nisn");

            if (Schema::hasColumn('siswa', 'nama_lengkap')) {
                $selects[] = 'siswa.nama_lengkap';
            } elseif (Schema::hasColumn('siswa', 'nama')) {
                $selects[] = DB::raw('siswa.nama as nama_lengkap');
            } else {
                $selects[] = DB::raw("'Siswa' as nama_lengkap");
            }

            if (Schema::hasColumn('siswa', 'poin_saat_ini')) {
                $selects[] = DB::raw('COALESCE(siswa.poin_saat_ini, 0) as poin_aktif');
            } elseif (Schema::hasColumn('siswa', 'poin')) {
                $selects[] = DB::raw('COALESCE(siswa.poin, 0) as poin_aktif');
            } else {
                $selects[] = DB::raw('0 as poin_aktif');
            }

            if ($hasKelasTable && Schema::hasColumn('kelas', 'tingkat')) {
                $selects[] = 'kelas.tingkat';
            } elseif (Schema::hasColumn('siswa', 'tingkat')) {
                $selects[] = 'siswa.tingkat';
            } else {
                $selects[] = DB::raw("'' as tingkat");
            }

            if ($hasKelasTable && Schema::hasColumn('kelas', 'nama_kelas')) {
                $selects[] = 'kelas.nama_kelas';
            } elseif (Schema::hasColumn('siswa', 'nama_kelas')) {
                $selects[] = 'siswa.nama_kelas';
            } else {
                $selects[] = DB::raw("'' as nama_kelas");
            }

            $rows = $query->select($selects)->get();

            [$rekapPrestasi, $rekapPelanggaran] = $this->hitungRekapTransaksiPoin();

            $laporanSiswa = $rows->map(function ($row) use ($rekapPrestasi, $rekapPelanggaran) {
                $siswaId = (int) $row->id;
                $tingkat = trim((string) ($row->tingkat ?? ''));
                $namaKelas = trim((string) ($row->nama_kelas ?? ''));

                if ($tingkat && $namaKelas) {
                    $kelasTampilan = str_starts_with(strtolower($namaKelas), strtolower($tingkat))
                        ? $namaKelas
                        : "{$tingkat} {$namaKelas}";
                } else {
                    $kelasTampilan = $namaKelas ?: ($tingkat ?: '-');
                }

                $poin = (int) ($row->poin_aktif ?? 0);
                $totalPrestasi = (int) ($rekapPrestasi[$siswaId] ?? 0);
                $totalPelanggaran = (int) ($rekapPelanggaran[$siswaId] ?? 0);
                [$predikatLabel, $predikatClass] = $this->tentukanPredikat($poin);

                $nis = trim((string) ($row->nis ?? ''));
                $nisn = trim((string) ($row->nisn ?? ''));
                $nisNisnGabung = collect([$nis, $nisn])->filter()->implode(' / ');

                return (object) [
                    'id' => $siswaId,
                    'nis' => $nis,
                    'nisn' => $nisn,
                    'nis_nisn' => $nisNisnGabung ?: '-',
                    'nama_lengkap' => $row->nama_lengkap ?? '-',
                    'tingkat' => $tingkat,
                    'nama_kelas' => $namaKelas,
                    'kelas_tampilan' => $kelasTampilan,
                    'total_prestasi' => $totalPrestasi,
                    'total_pelanggaran' => $totalPelanggaran,
                    'poin_aktif' => $poin,
                    'predikat_label' => $predikatLabel,
                    'predikat_class' => $predikatClass,
                ];
            })->sortByDesc('poin_aktif')->values();

            $daftarTingkat = $laporanSiswa
                ->map(function ($item) {
                    if ($item->tingkat) {
                        return $item->tingkat;
                    }
                    $parts = preg_split('/\s+/', trim((string) $item->kelas_tampilan));
                    return $parts[0] ?? '';
                })
                ->filter()
                ->unique()
                ->values();
        }

        $viewName = ($request->is('guru/*') || $request->routeIs('guru.*'))
            ? 'guru.laporan'
            : 'admin.laporan';

        return view($viewName, compact('laporanSiswa', 'daftarTingkat'));
    }

    private function hitungRekapTransaksiPoin(): array
    {
        $prestasiBySiswa = [];
        $pelanggaranBySiswa = [];

        if (Schema::hasTable('transaksi_poin')) {
            $hasAturanTable = Schema::hasTable('aturan_poin') && Schema::hasColumn('transaksi_poin', 'aturan_poin_id');

            $ekspresiPoin = 'ABS(COALESCE(NULLIF(transaksi_poin.poin, 0), 0))';
            if ($hasAturanTable) {
                $kolomAturanPoin = Schema::hasColumn('aturan_poin', 'nilai_poin')
                    ? 'aturan_poin.nilai_poin'
                    : (Schema::hasColumn('aturan_poin', 'poin') ? 'aturan_poin.poin' : null);

                if ($kolomAturanPoin) {
                    $ekspresiPoin = "ABS(COALESCE(NULLIF(transaksi_poin.poin, 0), {$kolomAturanPoin}, 0))";
                }
            }

            $query = DB::table('transaksi_poin')
                ->when($hasAturanTable, function ($q) {
                    $q->leftJoin('aturan_poin', 'transaksi_poin.aturan_poin_id', '=', 'aturan_poin.id');
                });

            $rows = $query
                ->select(
                    'transaksi_poin.siswa_id',
                    'transaksi_poin.jenis',
                    DB::raw("SUM({$ekspresiPoin}) as total")
                )
                ->groupBy('transaksi_poin.siswa_id', 'transaksi_poin.jenis')
                ->get();

            foreach ($rows as $r) {
                $sid = (int) $r->siswa_id;
                $jenis = strtolower(trim((string) $r->jenis));
                $nilai = abs((int) $r->total);

                if (in_array($jenis, ['apresiasi', 'prestasi'], true)) {
                    $prestasiBySiswa[$sid] = ($prestasiBySiswa[$sid] ?? 0) + $nilai;
                } elseif ($jenis === 'pelanggaran') {
                    $pelanggaranBySiswa[$sid] = ($pelanggaranBySiswa[$sid] ?? 0) + $nilai;
                }
            }
        }

        return [$prestasiBySiswa, $pelanggaranBySiswa];
    }

    private function tentukanPredikat(int $poin): array
    {
        if ($poin >= 750) {
            return ['Sangat Baik', 'very-good'];
        }
        if ($poin >= 500) {
            return ['Baik', 'good'];
        }
        if ($poin >= 300) {
            return ['Cukup', 'enough'];
        }

        return ['Perlu Pembinaan', 'needs-guidance'];
    }
}