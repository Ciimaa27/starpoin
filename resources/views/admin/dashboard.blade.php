
@extends('layouts.app')

@section('title', 'Dashboard Admin | StarPoin')
@section('page-title', 'Dashboard')

@section('content')

<div class="dashboard-wrapper">

    <!-- SAPAAN DASHBOARD -->
    <div class="dashboard-welcome">
        <div class="welcome-text">
            <span class="welcome-label">HALO, ADMIN!</span>
            <h2>Selamat Datang di StarPoin 👋</h2>
            <p>Pantau perkembangan poin dan aktivitas siswa melalui halaman dashboard ini.</p>
        </div>

        <div class="welcome-icon">
            <i class="fa-solid fa-chart-line"></i>
        </div>
    </div>

    <!-- RINGKASAN DATA -->
    <div class="dashboard-section-heading">
        <div>
            <h3>Ringkasan Data</h3>
            <p>Gambaran umum sistem StarPoin</p>
        </div>
    </div>

    <div class="stats-grid">

        <!-- TOTAL SISWA -->
        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon student">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <span class="stat-tag">Siswa</span>
            </div>
            <div class="stat-info">
                <h3>{{ number_format($totalSiswa, 0, ',', '.') }}</h3>
                <p>Total Siswa</p>
            </div>
        </div>

        <!-- PENCATATAN HARI INI -->
        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon teacher">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
                <span class="stat-tag">Hari Ini</span>
            </div>
            <div class="stat-info">
                <h3>{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
                <p>Total Transaksi Poin</p>
            </div>
        </div>

        <!-- POIN PRESTASI -->
        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon achievement">
                    <i class="fa-solid fa-trophy"></i>
                </div>
                <span class="stat-tag">Prestasi</span>
            </div>
            <div class="stat-info">
                <h3>{{ number_format($totalKelas, 0, ',', '.') }}</h3>
                <p>Total Kelas</p>
            </div>
        </div>

        <!-- PELANGGARAN -->
        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon violation">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <span class="stat-tag">Pelanggaran</span>
            </div>
            <div class="stat-info">
                <h3>{{ number_format($totalPengguna, 0, ',', '.') }}</h3>
                <p>Total Pengguna</p>
            </div>
        </div>

    </div>

    <!-- BAGIAN BAWAH DASHBOARD -->
    <div class="dashboard-bottom">

        <!-- GRAFIK AKTIVITAS CATATAN -->
        <div class="dashboard-card chart-card">

            <div class="dashboard-card-heading">
                <div>
                    <h3>Aktivitas Catatan</h3>
                    <p>Perkembangan catatan siswa minggu ini</p>
                </div>
                <span class="card-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </span>
            </div>

            <!-- KETERANGAN GRAFIK -->
            <div class="chart-legend">
                <span>
                    <i class="legend-dot achievement-dot"></i>
                    Prestasi
                </span>
                <span>
                    <i class="legend-dot violation-dot"></i>
                    Pelanggaran
                </span>
            </div>

            <!-- GRAFIK GARIS -->
            <div class="line-chart">

                <div class="line-chart-y-labels">
                    <span>100</span>
                    <span>75</span>
                    <span>50</span>
                    <span>25</span>
                    <span>0</span>
                </div>

                <div class="line-chart-content">

                    <div class="line-chart-grid">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <svg
                        class="line-chart-svg"
                        viewBox="0 0 500 200"
                        preserveAspectRatio="none"
                        role="img"
                        aria-label="Grafik aktivitas prestasi dan pelanggaran">

                        <!-- GARIS PRESTASI -->
                        <polyline
                            points="0,80 100,45 200,65 300,25 400,50 500,20"
                            class="line-prestasi"
                        />

                        <!-- GARIS PELANGGARAN -->
                        <polyline
                            points="0,150 100,130 200,145 300,115 400,135 500,120"
                            class="line-pelanggaran"
                        />

                        <!-- TITIK PRESTASI -->
                        <g class="prestasi-points">
                            <circle cx="0" cy="80" r="4"/>
                            <circle cx="100" cy="45" r="4"/>
                            <circle cx="200" cy="65" r="4"/>
                            <circle cx="300" cy="25" r="4"/>
                            <circle cx="400" cy="50" r="4"/>
                            <circle cx="500" cy="20" r="4"/>
                        </g>

                        <!-- TITIK PELANGGARAN -->
                        <g class="pelanggaran-points">
                            <circle cx="0" cy="150" r="4"/>
                            <circle cx="100" cy="130" r="4"/>
                            <circle cx="200" cy="145" r="4"/>
                            <circle cx="300" cy="115" r="4"/>
                            <circle cx="400" cy="135" r="4"/>
                            <circle cx="500" cy="120" r="4"/>
                        </g>

                    </svg>

                    <!-- HARI -->
                    <div class="line-chart-days">
                        <span>Senin</span>
                        <span>Selasa</span>
                        <span>Rabu</span>
                        <span>Kamis</span>
                        <span>Jumat</span>
                        <span>Sabtu</span>
                    </div>

                </div>
            </div>
        </div>

        <!-- DISTRIBUSI KATEGORI -->
        <div class="dashboard-card distribution-card">

            <div class="dashboard-card-heading">
                <div>
                    <h3>Distribusi Kategori</h3>
                    <p>Persentase jenis catatan bulan ini</p>
                </div>
                <span class="card-icon">
                    <i class="fa-solid fa-chart-pie"></i>
                </span>
            </div>

            <!-- GRAFIK DONAT -->
            <div class="donut-wrapper">
                <div class="donut-chart">
                    <div class="donut-center">
                        <strong>100%</strong>
                        <span>Total Catatan</span>
                    </div>
                </div>
            </div>

            <!-- KETERANGAN GRAFIK DONAT -->
            <div class="donut-legend">

                <div class="donut-legend-item">
                    <span class="donut-color prestasi-color"></span>
                    <span>Prestasi</span>
                    <strong>55%</strong>
                </div>

                <div class="donut-legend-item">
                    <span class="donut-color pelanggaran-color"></span>
                    <span>Pelanggaran</span>
                    <strong>30%</strong>
                </div>

                <div class="donut-legend-item">
                    <span class="donut-color lainnya-color"></span>
                    <span>Lainnya</span>
                    <strong>15%</strong>
                </div>

            </div>

        </div>

    </div>

    <!-- CATATAN -->
    <p class="dashboard-note">
        <i class="fa-solid fa-circle-info"></i>
        Data pada dashboard ini masih berupa contoh dan belum terhubung dengan basis data.
    </p>

</div>

@endsection
