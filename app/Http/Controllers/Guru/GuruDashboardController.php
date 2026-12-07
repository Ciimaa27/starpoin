<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GuruDashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Schema::hasTable('siswa') ? DB::table('siswa')->count() : 0;
        $totalKelas = Schema::hasTable('kelas') ? DB::table('kelas')->count() : 0;
        $totalPengguna = Schema::hasTable('pengguna') ? DB::table('pengguna')->count() : 0;

        $totalTransaksi = 0;
        $pencatatanHariIni = 0;
        $totalPoinPrestasi = 0;
        $totalPelanggaran = 0;

        if (Schema::hasTable('transaksi_poin')) {
            $totalTransaksi = DB::table('transaksi_poin')->count();

            if (Schema::hasColumn('transaksi_poin', 'tanggal_transaksi')) {
                $pencatatanHariIni = DB::table('transaksi_poin')
                    ->whereDate('tanggal_transaksi', Carbon::today()->toDateString())
                    ->count();
            }

            if (Schema::hasColumn('transaksi_poin', 'jenis')) {
                $rekap = DB::table('transaksi_poin')
                    ->select('jenis', DB::raw('COUNT(*) as jumlah'))
                    ->groupBy('jenis')
                    ->get();

                foreach ($rekap as $row) {
                    $jenis = strtolower(trim((string) $row->jenis));
                    if (in_array($jenis, ['apresiasi', 'prestasi'], true)) {
                        $totalPoinPrestasi += (int) $row->jumlah;
                    } elseif ($jenis === 'pelanggaran') {
                        $totalPelanggaran += (int) $row->jumlah;
                    }
                }
            }
        }

        return view('guru.dashboard', compact(
            'totalSiswa',
            'totalKelas',
            'totalTransaksi',
            'totalPengguna',
            'pencatatanHariIni',
            'totalPoinPrestasi',
            'totalPelanggaran'
        ));
    }
}