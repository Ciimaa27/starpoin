<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->input('q', ''));
        $jenisArsip = trim((string) $request->input('jenis_arsip', ''));
        $kelasTerakhir = trim((string) $request->input('kelas_terakhir', ''));
        $tahunKelulusan = trim((string) $request->input('tahun_kelulusan', ''));

        $tabelArsip = $this->cariTabelArsip();

        $dataArsip = collect();
        $daftarKelas = collect();
        $daftarTahun = collect();

        $totalArsip = 0;
        $totalLulus = 0;
        $totalPindah = 0;

        if ($tabelArsip) {
            $baseQuery = DB::table($tabelArsip);

            $totalArsip = (clone $baseQuery)->count();
            if (Schema::hasColumn($tabelArsip, 'jenis_arsip')) {
                $totalLulus = (clone $baseQuery)->where('jenis_arsip', 'lulus')->count();
                $totalPindah = (clone $baseQuery)->where('jenis_arsip', 'pindah')->count();
            }

            if (Schema::hasColumn($tabelArsip, 'kelas_terakhir')) {
                $daftarKelas = DB::table($tabelArsip)
                    ->whereNotNull('kelas_terakhir')
                    ->where('kelas_terakhir', '!=', '')
                    ->distinct()
                    ->orderBy('kelas_terakhir')
                    ->pluck('kelas_terakhir');
            }

            if (Schema::hasColumn($tabelArsip, 'tahun_kelulusan')) {
                $daftarTahun = DB::table($tabelArsip)
                    ->whereNotNull('tahun_kelulusan')
                    ->where('tahun_kelulusan', '!=', '')
                    ->distinct()
                    ->orderByDesc('tahun_kelulusan')
                    ->pluck('tahun_kelulusan');
            }

            $query = DB::table($tabelArsip);

            if ($jenisArsip !== '' && in_array($jenisArsip, ['lulus', 'pindah'], true) && Schema::hasColumn($tabelArsip, 'jenis_arsip')) {
                $query->where('jenis_arsip', $jenisArsip);
            }

            if ($kelasTerakhir !== '' && Schema::hasColumn($tabelArsip, 'kelas_terakhir')) {
                $query->where('kelas_terakhir', $kelasTerakhir);
            }

            if ($tahunKelulusan !== '' && Schema::hasColumn($tabelArsip, 'tahun_kelulusan')) {
                $query->where('tahun_kelulusan', $tahunKelulusan);
            }

            if ($cari !== '') {
                $query->where(function ($q) use ($tabelArsip, $cari) {
                    $first = true;
                    foreach (['nama_lengkap', 'nis', 'kelas_terakhir', 'nama_angkatan', 'catatan_status'] as $kolom) {
                        if (Schema::hasColumn($tabelArsip, $kolom)) {
                            if ($first) {
                                $q->where($kolom, 'like', "%{$cari}%");
                                $first = false;
                            } else {
                                $q->orWhere($kolom, 'like', "%{$cari}%");
                            }
                        }
                    }
                });
            }

            if (Schema::hasColumn($tabelArsip, 'diarsipkan_pada')) {
                $query->orderByDesc('diarsipkan_pada');
            }

            $dataArsip = $query->orderByDesc('id')->get();
        }

        return view('admin.arsip', compact(
            'dataArsip',
            'daftarKelas',
            'daftarTahun',
            'totalArsip',
            'totalLulus',
            'totalPindah',
            'cari',
            'jenisArsip',
            'kelasTerakhir',
            'tahunKelulusan'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => ['nullable', 'integer'],
            'nis' => ['nullable', 'string', 'max:70'],
            'nisn' => ['nullable', 'string', 'max:70'],
            'nama_lengkap' => ['nullable', 'string', 'max:255'],
            'kelas_terakhir' => ['nullable', 'string', 'max:50'],
            'poin_akhir' => ['nullable', 'integer'],
            'jenis_arsip' => ['required', 'in:lulus,pindah'],
            'tahun_kelulusan' => ['nullable', 'string', 'max:10'],
            'nama_angkatan' => ['nullable', 'string', 'max:50'],
            'catatan_status' => ['nullable', 'string', 'max:255'],
        ], [
            'jenis_arsip.required' => 'Jenis arsip wajib dipilih.',
            'jenis_arsip.in' => 'Jenis arsip harus lulus atau pindah.',
        ]);

        $tabelArsip = $this->cariTabelArsip();
        if (!$tabelArsip) {
            return response()->json([
                'message' => 'Tabel arsip belum ditemukan di database.',
            ], 422);
        }

        $siswa = null;
        if (!empty($validated['siswa_id']) && Schema::hasTable('siswa')) {
            $siswa = DB::table('siswa')->where('id', $validated['siswa_id'])->first();
        }

        $nis = trim((string) ($validated['nis'] ?? $validated['nisn'] ?? ($siswa->nisn ?? $siswa->induk ?? '-')));
        $namaLengkap = trim((string) ($validated['nama_lengkap'] ?? ($siswa->nama_lengkap ?? $siswa->nama ?? '')));
        $kelasTerakhir = trim((string) ($validated['kelas_terakhir'] ?? ($siswa->kelas ?? $siswa->nama_kelas ?? '-')));
        $poinAkhir = (int) ($validated['poin_akhir'] ?? ($siswa->poin_saat_ini ?? $siswa->total_poin ?? 250));

        if ($namaLengkap === '') {
            return response()->json([
                'message' => 'Nama lengkap siswa tidak ditemukan.',
            ], 422);
        }

        $now = now();
        $payload = [
            'siswa_id' => $siswa->id ?? ($validated['siswa_id'] ?? null),
            'nis' => $nis !== '' ? $nis : '-',
            'nama_lengkap' => $namaLengkap,
            'kelas_terakhir' => $kelasTerakhir !== '' ? $kelasTerakhir : '-',
            'poin_akhir' => $poinAkhir,
            'jenis_arsip' => $validated['jenis_arsip'],
            'tahun_kelulusan' => $validated['jenis_arsip'] === 'lulus'
                ? (trim((string) ($validated['tahun_kelulusan'] ?? '')) ?: date('Y'))
                : (trim((string) ($validated['tahun_kelulusan'] ?? '')) ?: null),
            'nama_angkatan' => trim((string) ($validated['nama_angkatan'] ?? '')) ?: null,
            'catatan_status' => trim((string) ($validated['catatan_status'] ?? '')) ?: null,
            'diarsipkan_pada' => $now,
            'dibuat_pada' => $now,
            'diperbarui_pada' => $now,
        ];

        $insertData = [];
        foreach ($payload as $kolom => $nilai) {
            if (Schema::hasColumn($tabelArsip, $kolom)) {
                $insertData[$kolom] = $nilai;
            }
        }

        $arsipId = DB::transaction(function () use ($tabelArsip, $insertData, $siswa, $validated, $now) {
            $id = DB::table($tabelArsip)->insertGetId($insertData);

            if ($siswa && Schema::hasTable('siswa')) {
                $updateSiswa = [];
                if (Schema::hasColumn('siswa', 'status')) {
                    $updateSiswa['status'] = $validated['jenis_arsip']; // 'lulus' atau 'pindah'
                } elseif (Schema::hasColumn('siswa', 'status_aktif')) {
                    $updateSiswa['status_aktif'] = 0;
                }

                if (Schema::hasColumn('siswa', 'diperbarui_pada')) {
                    $updateSiswa['diperbarui_pada'] = $now;
                }

                if (!empty($updateSiswa)) {
                    DB::table('siswa')->where('id', $siswa->id)->update($updateSiswa);
                }
            }

            return $id;
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => "Siswa {$namaLengkap} berhasil diarsipkan.",
                'id' => $arsipId,
            ]);
        }

        return redirect()->route('admin.arsip')->with('success', "Siswa {$namaLengkap} berhasil diarsipkan.");
    }

    private function cariTabelArsip(): ?string
    {
        foreach (['arsip_alumni', 'arsip_alumnis', 'arsip_siswa', 'arsip', 'siswa_arsip'] as $tabel) {
            if (Schema::hasTable($tabel)) {
                return $tabel;
            }
        }

        return null;
    }
}