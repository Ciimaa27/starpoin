<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SiswaDashboardController extends Controller
{
    public function index(Request $request)
    {
        $siswa = null;
        $namaKelas = '-';

        $authUserId = $request->session()->get('auth_user_id')
            ?? data_get($request->session()->get('auth_user'), 'id');

        if ($authUserId && Schema::hasTable('pengguna') && Schema::hasTable('siswa')) {
            $akun = DB::table('pengguna')->where('id', $authUserId)->first();

            if ($akun) {
                if (!empty($akun->siswa_id)) {
                    $siswa = DB::table('siswa')->where('id', $akun->siswa_id)->first();
                }

                if (!$siswa && !empty($akun->nama)) {
                    $siswa = DB::table('siswa')
                        ->where('nama_lengkap', $akun->nama)
                        ->first();
                }
            }
        }

        if ($siswa && !empty($siswa->kelas_id) && Schema::hasTable('kelas')) {
            $kelasRow = DB::table('kelas')->where('id', $siswa->kelas_id)->first();
            if ($kelasRow) {
                $namaKelas = $kelasRow->nama_kelas
                    ?? $kelasRow->kelas
                    ?? $kelasRow->nama
                    ?? ('Kelas ' . $kelasRow->id);
            }
        }

        $totalPrestasi = 0;
        $totalPelanggaran = 0;
        $totalPoinPrestasi = 0;
        $totalPoinPelanggaran = 0;
        $riwayatTransaksi = collect();

        if ($siswa && Schema::hasTable('transaksi_poin')) {
            $riwayatTransaksi = DB::table('transaksi_poin')
                ->where('siswa_id', $siswa->id)
                ->orderByDesc('tanggal_transaksi')
                ->orderByDesc('id')
                ->get();

            foreach ($riwayatTransaksi as $trx) {
                $jenis = strtolower(trim((string) ($trx->jenis ?? '')));
                $poinAbs = abs((int) ($trx->poin ?? 0));

                if (in_array($jenis, ['apresiasi', 'prestasi'], true)) {
                    $totalPrestasi++;
                    $totalPoinPrestasi += $poinAbs;
                } elseif ($jenis === 'pelanggaran') {
                    $totalPelanggaran++;
                    $totalPoinPelanggaran += $poinAbs;
                }
            }
        }

        $sisaPoin = $siswa ? (int) ($siswa->poin_saat_ini ?? 250) : 0;

        return view('siswa.dashboard', compact(
            'siswa',
            'namaKelas',
            'sisaPoin',
            'totalPrestasi',
            'totalPelanggaran',
            'totalPoinPrestasi',
            'totalPoinPelanggaran',
            'riwayatTransaksi'
        ));
    }
}