<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class DataSiswaController extends Controller
{
    // MENAMPILKAN DATA SISWA DAN RUANGAN
    public function index()
    {
        $siswa = DB::table('siswa')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->where('siswa.status', 'aktif')
            ->select(
                'siswa.id',
                'siswa.nisn',
                'siswa.nama_lengkap',
                'siswa.kelas_id',
                'kelas.tingkat',
                'kelas.nama_kelas',
                'siswa.jenis_kelamin',
                'siswa.poin_saat_ini',
                'siswa.status'
            )
            ->orderBy('siswa.nama_lengkap')
            ->get();

        $kelas = DB::table('kelas')
            ->select('id', 'tingkat', 'nama_kelas')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $daftarSubkelas = [];

        foreach ($kelas as $item) {
            $tingkat = (string) $item->tingkat;
            $namaKelas = (string) $item->nama_kelas;

            $namaRombel = str_starts_with($namaKelas, $tingkat)
                ? $namaKelas
                : $tingkat . $namaKelas;

            $daftarSubkelas[$tingkat][] = $namaRombel;
        }

        return view('admin.data-siswa', compact(
            'siswa',
            'kelas',
            'daftarSubkelas'
        ));
    }

    // MENAMBAH SISWA
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn' => [
                'required',
                'digits:10',
                'unique:siswa,nisn',
            ],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'poin_saat_ini' => ['required', 'integer', 'min:0'],
        ]);

        $id = DB::table('siswa')->insertGetId([
            'nisn' => $validated['nisn'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'kelas_id' => $validated['kelas_id'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'poin_saat_ini' => $validated['poin_saat_ini'],
            'status' => 'aktif',
            'dibuat_pada' => now(),
            'diperbarui_pada' => now(),
        ]);

        return response()->json([
            'message' => 'Data siswa berhasil ditambahkan.',
            'siswa' => $this->ambilSiswa($id),
        ]);
    }

    // MENGUBAH DATA SISWA
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nisn' => [
                'required',
                'digits:10',
                Rule::unique('siswa', 'nisn')->ignore($id),
            ],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'poin_saat_ini' => ['required', 'integer', 'min:0'],
        ]);

        DB::table('siswa')
            ->where('id', $id)
            ->where('status', 'aktif')
            ->update([
                'nisn' => $validated['nisn'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'kelas_id' => $validated['kelas_id'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'poin_saat_ini' => $validated['poin_saat_ini'],
                'diperbarui_pada' => now(),
            ]);

        return response()->json([
            'message' => 'Data siswa berhasil diperbarui.',
            'siswa' => $this->ambilSiswa($id),
        ]);
    }

    // MENGARSIPKAN SISWA
    public function archive(Request $request, $id)
    {
        $validated = $request->validate([
            'jenis_arsip' => ['required', Rule::in(['lulus', 'pindah'])],
            'tahun_kelulusan' => ['nullable', 'string', 'max:10'],
            'nama_angkatan' => ['nullable', 'string', 'max:50'],
            'catatan_status' => ['nullable', 'string', 'max:255'],
        ], [
            'jenis_arsip.required' => 'Jenis arsip wajib dipilih.',
            'jenis_arsip.in' => 'Jenis arsip harus lulus atau pindah.',
        ]);

        $siswa = DB::table('siswa')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->where('siswa.id', $id)
            ->where('siswa.status', 'aktif')
            ->select(
                'siswa.*',
                'kelas.tingkat',
                'kelas.nama_kelas'
            )
            ->first();

        if (!$siswa) {
            return response()->json([
                'message' => 'Data siswa tidak ditemukan atau sudah diarsipkan.',
            ], 404);
        }

        $tabelArsip = $this->cariTabelArsip();
        if (!$tabelArsip) {
            return response()->json([
                'message' => 'Tabel arsip tidak ditemukan di database.',
            ], 422);
        }

        $tingkat = (string) ($siswa->tingkat ?? '');
        $namaKelas = (string) ($siswa->nama_kelas ?? '');
        $kelasRombel = $namaKelas !== ''
            ? (str_starts_with($namaKelas, $tingkat) ? $namaKelas : $tingkat . $namaKelas)
            : '-';

        $nis = trim((string) ($request->input('nis') ?: ($siswa->nisn ?? $siswa->induk ?? '-')));
        $kelasTerakhir = trim((string) ($request->input('kelas_terakhir') ?: $kelasRombel));
        $poinAkhir = (int) ($request->input('poin_akhir') ?? ($siswa->poin_saat_ini ?? 250));
        $now = now();

        $payload = [
            'siswa_id' => $siswa->id,
            'nis' => $nis !== '' ? $nis : '-',
            'nama_lengkap' => $siswa->nama_lengkap,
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

        DB::transaction(function () use ($tabelArsip, $insertData, $siswa, $validated, $now) {
            DB::table($tabelArsip)->insert($insertData);

            DB::table('siswa')
                ->where('id', $siswa->id)
                ->update([
                    'status' => $validated['jenis_arsip'],
                    'diperbarui_pada' => $now,
                ]);
        });

        return response()->json([
            'message' => 'Siswa berhasil diarsipkan.',
        ]);
    }

    // MENAMPILKAN HALAMAN KENAIKAN KELAS
    public function promotionIndex()
    {
        $siswa = DB::table('siswa')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->where('siswa.status', 'aktif')
            ->select(
                'siswa.id',
                'siswa.nisn',
                'siswa.nama_lengkap',
                'siswa.kelas_id',
                'kelas.tingkat',
                'kelas.nama_kelas',
                'siswa.jenis_kelamin',
                'siswa.poin_saat_ini'
            )
            ->orderBy('siswa.nama_lengkap')
            ->get();

        $kelas = DB::table('kelas')
            ->select('id', 'tingkat', 'nama_kelas')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.kenaikan-kelas', compact('siswa', 'kelas'));
    }

    // MEMPROSES KENAIKAN KELAS ATAU KELULUSAN
    public function processPromotion(Request $request)
    {
        $validated = $request->validate([
            'kelas_asal' => ['required', Rule::in(['7', '8', '9'])],
            'rombel_tujuan' => ['nullable', 'string', 'max:50'],
            'siswa_ids' => ['required', 'array', 'min:1'],
            'siswa_ids.*' => ['integer'],
            'tahun_kelulusan' => ['nullable', 'string', 'max:10'],
            'nama_angkatan' => ['nullable', 'string', 'max:50'],
            'catatan_status' => ['nullable', 'string', 'max:255'],
        ]);

        $kelasAsal = (string) $validated['kelas_asal'];
        $siswaIds = collect($validated['siswa_ids'])->map(fn ($id) => (int) $id)->unique()->values();

        $daftarSiswa = DB::table('siswa')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->whereIn('siswa.id', $siswaIds)
            ->where('siswa.status', 'aktif')
            ->select(
                'siswa.*',
                'kelas.tingkat',
                'kelas.nama_kelas'
            )
            ->get();

        if ($daftarSiswa->isEmpty()) {
            return response()->json([
                'message' => 'Tidak ada siswa aktif yang valid untuk diproses.',
            ], 422);
        }

        $now = now();

        if ($kelasAsal === '9') {
            $tabelArsip = $this->cariTabelArsip();
            if (!$tabelArsip) {
                return response()->json([
                    'message' => 'Tabel arsip tidak ditemukan di database.',
                ], 422);
            }

            $tahunLulus = trim((string) ($validated['tahun_kelulusan'] ?? '')) ?: date('Y');
            $namaAngkatan = trim((string) ($validated['nama_angkatan'] ?? '')) ?: ('Angkatan ' . $tahunLulus);
            $catatan = trim((string) ($validated['catatan_status'] ?? '')) ?: 'Lulus jenjang SMP melalui manajemen kenaikan kelas';

            DB::transaction(function () use ($daftarSiswa, $tabelArsip, $tahunLulus, $namaAngkatan, $catatan, $now) {
                foreach ($daftarSiswa as $item) {
                    $tingkat = (string) ($item->tingkat ?? '9');
                    $namaKelas = (string) ($item->nama_kelas ?? '');
                    $kelasTerakhir = $namaKelas !== ''
                        ? (str_starts_with($namaKelas, $tingkat) ? $namaKelas : $tingkat . $namaKelas)
                        : '9';

                    $payload = [
                        'siswa_id' => $item->id,
                        'nis' => $item->nisn ?? ($item->induk ?? '-'),
                        'nama_lengkap' => $item->nama_lengkap,
                        'kelas_terakhir' => $kelasTerakhir,
                        'poin_akhir' => (int) ($item->poin_saat_ini ?? 250),
                        'jenis_arsip' => 'lulus',
                        'tahun_kelulusan' => $tahunLulus,
                        'nama_angkatan' => $namaAngkatan,
                        'catatan_status' => $catatan,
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

                    DB::table($tabelArsip)->insert($insertData);

                    DB::table('siswa')
                        ->where('id', $item->id)
                        ->update([
                            'status' => 'lulus',
                            'diperbarui_pada' => $now,
                        ]);
                }
            });

            return response()->json([
                'message' => $daftarSiswa->count() . ' siswa kelas 9 berhasil diproses ke arsip kelulusan.',
                'jumlah' => $daftarSiswa->count(),
            ]);
        }

        $tujuanKode = strtoupper(trim((string) ($validated['rombel_tujuan'] ?? '')));
        if ($tujuanKode === '') {
            return response()->json([
                'message' => 'Rombel tujuan wajib dipilih.',
            ], 422);
        }

        $targetTingkat = $kelasAsal === '7' ? 8 : 9;
        $kelasTujuan = DB::table('kelas')
            ->where('tingkat', $targetTingkat)
            ->get()
            ->first(function ($k) use ($tujuanKode, $targetTingkat) {
                $nama = strtoupper((string) $k->nama_kelas);
                $lengkap = str_starts_with($nama, (string) $targetTingkat) ? $nama : $targetTingkat . $nama;
                return $lengkap === $tujuanKode || $nama === $tujuanKode;
            });

        if (!$kelasTujuan) {
            return response()->json([
                'message' => "Kelas tujuan {$tujuanKode} tidak ditemukan di tabel kelas.",
            ], 422);
        }

        DB::transaction(function () use ($daftarSiswa, $kelasTujuan, $now) {
            DB::table('siswa')
                ->whereIn('id', $daftarSiswa->pluck('id'))
                ->update([
                    'kelas_id' => $kelasTujuan->id,
                    'diperbarui_pada' => $now,
                ]);
        });

        return response()->json([
            'message' => $daftarSiswa->count() . ' siswa berhasil dinaikkan ke ' . $tujuanKode . '.',
            'jumlah' => $daftarSiswa->count(),
            'kelas_id' => $kelasTujuan->id,
            'nama_kelas' => $tujuanKode,
        ]);
    }

    // RESET POIN SISWA
    public function resetPoin(Request $request)
    {
        $validated = $request->validate([
            'target' => ['required', Rule::in(['semua', '7', '8', '9'])],
        ]);

        $query = DB::table('siswa')
            ->where('status', 'aktif');

        if ($validated['target'] !== 'semua') {
            $query->whereIn('kelas_id', function ($subquery) use ($validated) {
                $subquery->select('id')
                    ->from('kelas')
                    ->where('tingkat', $validated['target']);
            });
        }

        $jumlah = $query->update([
            'poin_saat_ini' => 250,
            'diperbarui_pada' => now(),
        ]);

        return response()->json([
            'message' => "Reset poin berhasil. {$jumlah} siswa dikembalikan menjadi 250 poin.",
            'jumlah' => $jumlah,
        ]);
    }

    // MENAMBAH RUANGAN
    public function storeRoom(Request $request)
    {
        $validated = $request->validate([
            'tingkat' => ['required', 'integer', Rule::in([7, 8, 9])],
            'nama_kelas' => ['required', 'string', 'max:50'],
        ]);

        $tingkat = (int) $validated['tingkat'];
        $namaKelas = strtoupper(trim($validated['nama_kelas']));

        if (!str_starts_with($namaKelas, (string) $tingkat)) {
            $namaKelas = $tingkat . $namaKelas;
        }

        $sudahAda = DB::table('kelas')
            ->where('tingkat', $tingkat)
            ->where('nama_kelas', $namaKelas)
            ->exists();

        if ($sudahAda) {
            return response()->json([
                'message' => 'Ruangan tersebut sudah tersedia.',
            ], 422);
        }

        $id = DB::table('kelas')->insertGetId([
            'tingkat' => $tingkat,
            'nama_kelas' => $namaKelas,
            'dibuat_pada' => now(),
            'diperbarui_pada' => now(),
        ]);

        return response()->json([
            'message' => "Ruangan {$namaKelas} berhasil ditambahkan.",
            'kelas' => DB::table('kelas')->where('id', $id)->first(),
        ]);
    }

    // MENGHAPUS RUANGAN
    public function destroyRoom($id)
    {
        $ruangan = DB::table('kelas')->where('id', $id)->first();

        if (!$ruangan) {
            return response()->json([
                'message' => 'Ruangan tidak ditemukan.',
            ], 404);
        }

        $jumlahSiswa = DB::table('siswa')
            ->where('kelas_id', $id)
            ->count();

        if ($jumlahSiswa > 0) {
            return response()->json([
                'message' => "Ruangan masih memiliki {$jumlahSiswa} data siswa. Pindahkan siswa ke ruangan lain terlebih dahulu.",
            ], 422);
        }

        DB::table('kelas')->where('id', $id)->delete();

        return response()->json([
            'message' => 'Ruangan berhasil dihapus.',
        ]);
    }

    // MENCARI TABEL ARSIP YANG TERSEDIA
    private function cariTabelArsip(): ?string
    {
        foreach (['arsip_alumni', 'arsip_alumnis', 'arsip_siswa', 'arsip'] as $tabel) {
            if (Schema::hasTable($tabel)) {
                return $tabel;
            }
        }

        return null;
    }

    // MENGAMBIL SATU DATA SISWA BESERTA KELASNYA
    private function ambilSiswa($id)
    {
        return DB::table('siswa')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->where('siswa.id', $id)
            ->select(
                'siswa.id',
                'siswa.nisn',
                'siswa.nama_lengkap',
                'siswa.kelas_id',
                'kelas.tingkat',
                'kelas.nama_kelas',
                'siswa.jenis_kelamin',
                'siswa.poin_saat_ini',
                'siswa.status'
            )
            ->first();
    }

    // MENAMPILKAN DATA SISWA UNTUK GURU (READ-ONLY)
    public function guruIndex()
    {
        $siswa = DB::table('siswa')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->where('siswa.status', 'aktif')
            ->select(
                'siswa.id',
                'siswa.nisn',
                'siswa.nama_lengkap',
                'siswa.kelas_id',
                'kelas.tingkat',
                'kelas.nama_kelas',
                'siswa.jenis_kelamin',
                'siswa.poin_saat_ini',
                'siswa.status'
            )
            ->orderBy('siswa.nama_lengkap')
            ->get();

        $kelas = DB::table('kelas')
            ->select('id', 'tingkat', 'nama_kelas')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $daftarSubkelas = [];

        foreach ($kelas as $item) {
            $tingkat = (string) $item->tingkat;
            $namaKelas = (string) $item->nama_kelas;

            $namaRombel = str_starts_with($namaKelas, $tingkat)
                ? $namaKelas
                : $tingkat . $namaKelas;

            $daftarSubkelas[$tingkat][] = $namaRombel;
        }

        foreach ($daftarSubkelas as $tingkat => $list) {
            $daftarSubkelas[$tingkat] = array_values(array_unique($list));
            sort($daftarSubkelas[$tingkat]);
        }

        return view('guru.data-siswa', compact(
            'siswa',
            'daftarSubkelas'
        ));
    }
}