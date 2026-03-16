<aside class="navbar navbar-vertical navbar-expand-lg navbar-light bg-white">
    <div class="container-fluid px-3 px-lg-4 py-3 py-lg-4">
        <button class="navbar-toggler mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="brand-mark">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-fingerprint" width="22" height="22" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M8 7a4 4 0 0 1 8 0v1" />
                    <path d="M12 11a2 2 0 0 1 2 2v1" />
                    <path d="M8 14v1a4 4 0 0 0 8 0v-1" />
                    <path d="M8 19a8 8 0 0 0 8 0" />
                    <path d="M5 13v-1a7 7 0 0 1 14 0v1" />
                    <path d="M5 17a10 10 0 0 0 14 0" />
                </svg>
            </span>
            <div>
                <a href="{{ route('dashboard') }}" class="text-decoration-none">
                    <div class="navbar-brand-title">Sistem Absensi SMP</div>
                </a>
                <div class="navbar-brand-subtitle">Admin Dashboard</div>
            </div>
        </div>

        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-layout-dashboard" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 4h6v8h-6z" />
                            <path d="M4 16h6v4h-6z" />
                            <path d="M14 12h6v8h-6z" />
                            <path d="M14 4h6v4h-6z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-users" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                            <path d="M17 11v.01" />
                            <path d="M13 21v-2a4 4 0 0 0 -4 -4h-3a4 4 0 0 0 -4 4v2" />
                            <path d="M9 11a4 4 0 0 0 -4 4v2" />
                            <path d="M17 21v-2a4 4 0 0 0 -3 -3.87" />
                        </svg>
                        <span>Data Siswa</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-desktop-analytics" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M3 4m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                            <path d="M7 20h10" />
                            <path d="M9 16v4" />
                            <path d="M15 16v4" />
                            <path d="M9 12v-4" />
                            <path d="M12 12v-1" />
                            <path d="M15 12v-2" />
                        </svg>
                        <span>Data Mesin Fingerprint</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-report-analytics" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M3 3m0 2a2 2 0 0 1 2 -2h10l4 4v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                            <path d="M9 17v-5" />
                            <path d="M12 17v-1" />
                            <path d="M15 17v-3" />
                        </svg>
                        <span>Laporan Absensi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-whatsapp" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 3.4l-5.05 .4" />
                            <path d="M9 10a.5 .5 0 0 0 0 1a5 5 0 0 0 5 5a.5 .5 0 0 0 1 0v-1.153a1 1 0 0 0 -.883 -.993l-1.62 -.18a1 1 0 0 0 -.897 .35l-.434 .542a1 1 0 0 1 -1.168 .242a6 6 0 0 1 -3.59 -3.59a1 1 0 0 1 .242 -1.168l.542 -.434a1 1 0 0 0 .35 -.897l-.18 -1.62a1 1 0 0 0 -.993 -.883h-1.153" />
                        </svg>
                        <span>Pengaturan WA Gateway</span>
                    </a>
                </li>
            </ul>

            <div class="mt-auto pt-4 d-none d-lg-block">
                <div class="card bg-primary-lt border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <span class="avatar avatar-md bg-primary text-white">AS</span>
                            <div>
                                <div class="fw-semibold text-dark">Admin Sekolah</div>
                                <div class="text-secondary small">Super Administrator</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</aside>
