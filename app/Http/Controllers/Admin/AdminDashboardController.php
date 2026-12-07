<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Mengambil jumlah data dari database StarPoin
        $totalSiswa = DB::table('siswa')->count();

        $totalKelas = DB::table('kelas')->count();

        $totalTransaksi = DB::table('transaksi_poin')->count();

        $totalPengguna = DB::table('pengguna')->count();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalKelas',
            'totalTransaksi',
            'totalPengguna'
        ));
    }
}