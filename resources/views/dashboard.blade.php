@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row row-deck row-cards mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Total Siswa</div>
                    </div>
                    <div class="h1 mb-3">600</div>
                    <div class="d-flex mb-2">
                        <div>Data siswa aktif tahun ajaran ini</div>
                    </div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-primary" style="width: 75%" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-success">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader text-success">Hadir Hari Ini</div>
                    </div>
                    <div class="h1 mb-3 text-success">542</div>
                    <div class="text-secondary">Siswa masuk tepat waktu</div>
                    <div class="mt-3 d-flex align-items-center gap-2">
                        <span class="status-dot bg-success"></span>
                        <span class="small">90.3% dari total siswa</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader text-warning">Terlambat Hari Ini</div>
                    </div>
                    <div class="h1 mb-3 text-warning">34</div>
                    <div class="text-secondary">Perlu tindak lanjut wali kelas</div>
                    <div class="mt-3 d-flex align-items-center gap-2">
                        <span class="status-dot bg-warning"></span>
                        <span class="small">5.7% terdeteksi terlambat</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-danger">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader text-danger">Alpa / Bolos</div>
                    </div>
                    <div class="h1 mb-3 text-danger">24</div>
                    <div class="text-secondary">Belum ada rekaman masuk hari ini</div>
                    <div class="mt-3 d-flex align-items-center gap-2">
                        <span class="status-dot bg-danger"></span>
                        <span class="small">4.0% memerlukan konfirmasi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cards">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Log Absensi Terbaru</h3>
                        <div class="card-subtitle text-secondary">Data dummy 5 transaksi fingerprint terbaru</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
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
                                <td>Ahmad Fauzi</td>
                                <td>7A</td>
                                <td>06:47 WIB</td>
                                <td><span class="badge bg-success-lt">Hadir</span></td>
                            </tr>
                            <tr>
                                <td>Siti Nurhaliza</td>
                                <td>8B</td>
                                <td>06:51 WIB</td>
                                <td><span class="badge bg-success-lt">Hadir</span></td>
                            </tr>
                            <tr>
                                <td>Bima Pratama</td>
                                <td>9C</td>
                                <td>07:09 WIB</td>
                                <td><span class="badge bg-warning-lt text-warning">Terlambat</span></td>
                            </tr>
                            <tr>
                                <td>Nabila Putri</td>
                                <td>7C</td>
                                <td>06:55 WIB</td>
                                <td><span class="badge bg-success-lt">Hadir</span></td>
                            </tr>
                            <tr>
                                <td>Raka Maulana</td>
                                <td>8A</td>
                                <td>-</td>
                                <td><span class="badge bg-danger-lt text-danger">Alpa</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
