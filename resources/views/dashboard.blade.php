@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-topbar">
        <div>
            <div class="page-pretitle text-primary fw-bold">Sistem Informasi Absensi</div>
            <h1 class="page-title mb-1">Dashboard</h1>
            <div class="dashboard-subtitle">Pantau kehadiran siswa dan aktivitas fingerprint harian dari satu tampilan.</div>
        </div>
        <div class="topbar-actions">
            <button class="btn btn-icon bg-white border-0 shadow-sm rounded-circle" type="button" aria-label="Notifikasi">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-secondary" width="20" height="20" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
                    <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
                </svg>
            </button>
            <div class="topbar-chip d-flex align-items-center gap-3">
                <span class="avatar avatar-md bg-primary-lt text-primary">AS</span>
                <div>
                    <div class="fw-semibold text-dark">Admin Sekolah</div>
                    <div class="text-secondary small">Monitoring harian</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-9">
            <div class="row g-4">
                <div class="col-12">
                    <div class="card hero-banner">
                        <div class="card-body p-4 p-lg-5">
                            <div class="row align-items-center">
                                <div class="col-lg-7">
                                    <div class="badge bg-white text-primary border-0 mb-3 rounded-pill px-3 py-2">Dashboard Kehadiran Hari Ini</div>
                                    <h2 class="mb-3 text-white fs-1">Halo, Admin!</h2>
                                    <p class="mb-4 text-white text-opacity-75 fs-5">
                                        Pantau kehadiran siswa hari ini, cek keterlambatan, dan awasi log mesin fingerprint secara real-time.
                                    </p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="#" class="btn btn-light text-primary border-0 rounded-pill px-4">Lihat Laporan Harian</a>
                                        <a href="#" class="btn btn-outline-light rounded-pill px-4">Sinkronkan Mesin</a>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="hero-figure">
                                        <div class="hero-figure-main">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-school text-white" width="96" height="96" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M22 9l-10 -4l-10 4l10 4l10 -4v6" />
                                                <path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4" />
                                            </svg>
                                        </div>
                                        <div class="hero-figure-badge">
                                            <div class="fw-semibold">542 siswa hadir</div>
                                            <div class="small text-white text-opacity-75">Update terakhir 07:15 WIB</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card metric-card">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="metric-icon bg-primary-lt text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-users" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M9 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                    <path d="M17 11v.01" />
                                    <path d="M13 21v-2a4 4 0 0 0 -4 -4h-3a4 4 0 0 0 -4 4v2" />
                                    <path d="M9 11a4 4 0 0 0 -4 4v2" />
                                    <path d="M17 21v-2a4 4 0 0 0 -3 -3.87" />
                                </svg>
                            </span>
                            <div>
                                <div class="text-secondary small fw-semibold">Total Siswa</div>
                                <div class="fs-1 fw-bold lh-1">600</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card metric-card">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="metric-icon bg-success-lt text-success">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4" />
                                    <path d="M15 19l2 2l4 -4" />
                                </svg>
                            </span>
                            <div>
                                <div class="text-secondary small fw-semibold">Hadir Hari Ini</div>
                                <div class="fs-1 fw-bold lh-1">542</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card metric-card">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="metric-icon bg-warning-lt text-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clock-exclamation" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 7v5l2 2" />
                                    <path d="M13.18 20.914a9 9 0 1 1 7.339 -7.338" />
                                    <path d="M19 16v3" />
                                    <path d="M19 22v.01" />
                                </svg>
                            </span>
                            <div>
                                <div class="text-secondary small fw-semibold">Terlambat</div>
                                <div class="fs-1 fw-bold lh-1">34</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card metric-card">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="metric-icon bg-danger-lt text-danger">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-x" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4" />
                                    <path d="M17 17l4 4" />
                                    <path d="M21 17l-4 4" />
                                </svg>
                            </span>
                            <div>
                                <div class="text-secondary small fw-semibold">Alpa / Bolos</div>
                                <div class="fs-1 fw-bold lh-1">24</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                                <div>
                                    <div class="section-title">Log Absensi Terbaru</div>
                                    <div class="text-secondary">Transaksi fingerprint siswa yang baru masuk ke sistem.</div>
                                </div>
                                <a href="#" class="btn btn-primary rounded-pill px-4">Lihat Semua</a>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-borderless align-middle attendance-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Kelas</th>
                                            <th>Jam Masuk</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-semibold">Ahmad Fauzi</td>
                                            <td>7A</td>
                                            <td>06:47 WIB</td>
                                            <td><span class="badge status-pill bg-success-lt text-success">Hadir</span></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Siti Nurhaliza</td>
                                            <td>8B</td>
                                            <td>06:51 WIB</td>
                                            <td><span class="badge status-pill bg-success-lt text-success">Hadir</span></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Bima Pratama</td>
                                            <td>9C</td>
                                            <td>07:09 WIB</td>
                                            <td><span class="badge status-pill bg-warning-lt text-warning">Terlambat</span></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Nabila Putri</td>
                                            <td>7C</td>
                                            <td>06:55 WIB</td>
                                            <td><span class="badge status-pill bg-success-lt text-success">Hadir</span></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Raka Maulana</td>
                                            <td>8A</td>
                                            <td>-</td>
                                            <td><span class="badge status-pill bg-danger-lt text-danger">Alpa</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3">
            <div class="card calendar-card h-100">
                <div class="card-body p-4">
                    <div class="calendar-header">
                        <div>
                            <div class="section-title">Kalender</div>
                            <div class="text-secondary small">Jadwal monitoring minggu ini</div>
                        </div>
                        <button class="btn btn-icon bg-light border-0 rounded-circle" type="button" aria-label="Kalender">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-secondary" width="18" height="18" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                <path d="M16 3v4" />
                                <path d="M8 3v4" />
                                <path d="M4 11h16" />
                            </svg>
                        </button>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <button class="btn btn-icon bg-light border-0 rounded-circle" type="button" aria-label="Bulan sebelumnya">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-secondary" width="18" height="18" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M15 6l-6 6l6 6" />
                            </svg>
                        </button>
                        <div class="fw-semibold">Maret 2026</div>
                        <button class="btn btn-icon bg-light border-0 rounded-circle" type="button" aria-label="Bulan berikutnya">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-secondary" width="18" height="18" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M9 6l6 6l-6 6" />
                            </svg>
                        </button>
                    </div>

                    <div class="calendar-grid mb-4">
                        <div class="calendar-label">Min</div>
                        <div class="calendar-label">Sen</div>
                        <div class="calendar-label">Sel</div>
                        <div class="calendar-label">Rab</div>
                        <div class="calendar-label">Kam</div>
                        <div class="calendar-label">Jum</div>
                        <div class="calendar-label">Sab</div>

                        <div class="calendar-day muted">1</div>
                        <div class="calendar-day muted">2</div>
                        <div class="calendar-day muted">3</div>
                        <div class="calendar-day muted">4</div>
                        <div class="calendar-day muted">5</div>
                        <div class="calendar-day muted">6</div>
                        <div class="calendar-day muted">7</div>

                        <div class="calendar-day">8</div>
                        <div class="calendar-day">9</div>
                        <div class="calendar-day">10</div>
                        <div class="calendar-day">11</div>
                        <div class="calendar-day">12</div>
                        <div class="calendar-day">13</div>
                        <div class="calendar-day">14</div>

                        <div class="calendar-day">15</div>
                        <div class="calendar-day active">16</div>
                        <div class="calendar-day">17</div>
                        <div class="calendar-day">18</div>
                        <div class="calendar-day">19</div>
                        <div class="calendar-day">20</div>
                        <div class="calendar-day">21</div>

                        <div class="calendar-day">22</div>
                        <div class="calendar-day">23</div>
                        <div class="calendar-day">24</div>
                        <div class="calendar-day">25</div>
                        <div class="calendar-day">26</div>
                        <div class="calendar-day">27</div>
                        <div class="calendar-day">28</div>

                        <div class="calendar-day">29</div>
                        <div class="calendar-day">30</div>
                        <div class="calendar-day">31</div>
                        <div class="calendar-day muted">1</div>
                        <div class="calendar-day muted">2</div>
                        <div class="calendar-day muted">3</div>
                        <div class="calendar-day muted">4</div>
                    </div>

                    <div class="section-title mb-3">Log Aktivitas Terbaru</div>

                    <div class="activity-item">
                        <span class="activity-dot bg-success"></span>
                        <div>
                            <div class="fw-semibold">Sinkronisasi fingerprint berhasil</div>
                            <div class="text-secondary small">Mesin Lab Komputer memperbarui 124 log baru.</div>
                            <div class="text-secondary small mt-1">07:15 WIB</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <span class="activity-dot bg-warning"></span>
                        <div>
                            <div class="fw-semibold">34 siswa terdeteksi terlambat</div>
                            <div class="text-secondary small">Wali kelas menerima ringkasan keterlambatan pagi ini.</div>
                            <div class="text-secondary small mt-1">07:10 WIB</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <span class="activity-dot bg-primary"></span>
                        <div>
                            <div class="fw-semibold">WA Gateway mengirim notifikasi</div>
                            <div class="text-secondary small">Pesan ke orang tua siswa berhasil diproses sistem.</div>
                            <div class="text-secondary small mt-1">06:58 WIB</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <span class="activity-dot bg-danger"></span>
                        <div>
                            <div class="fw-semibold">2 mesin membutuhkan pengecekan</div>
                            <div class="text-secondary small">Perangkat di Gedung B belum sinkron sejak tadi malam.</div>
                            <div class="text-secondary small mt-1">06:40 WIB</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
