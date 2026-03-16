<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin') - Sistem Absensi SMP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.4.0/dist/css/tabler.min.css" />
    <style>
        :root {
            --tblr-font-sans-serif: "Plus Jakarta Sans", sans-serif;
            --app-bg: #f3f6fc;
            --app-border: rgba(15, 23, 42, .06);
            --app-shadow: 0 12px 35px rgba(15, 23, 42, .05);
            --app-shadow-soft: 0 6px 18px rgba(15, 23, 42, .04);
            --app-primary-soft: rgba(32, 107, 196, .11);
        }

        body {
            background: var(--app-bg);
            color: #182433;
        }

        .page {
            min-height: 100vh;
        }

        .page-wrapper {
            background: transparent;
        }

        .page-body {
            padding: 1.25rem 0 2rem;
        }

        .card {
            background: #fff;
            border: 0;
            border-radius: 1.5rem;
            box-shadow: var(--app-shadow-soft);
        }

        .navbar-vertical {
            background: #fff;
            border-right: 1px solid var(--app-border);
            box-shadow: 18px 0 40px rgba(15, 23, 42, .03);
        }

        .brand-mark {
            width: 2.75rem;
            height: 2.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            background: linear-gradient(135deg, #206bc4, #5b9df7);
            color: #fff;
            box-shadow: 0 10px 24px rgba(32, 107, 196, .25);
        }

        .navbar-brand-title {
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: -.02em;
            color: #182433;
        }

        .navbar-brand-subtitle {
            font-size: .75rem;
            color: #667085;
        }

        .navbar-vertical .nav-link {
            display: flex;
            align-items: center;
            gap: .85rem;
            margin-bottom: .35rem;
            padding: .9rem 1rem;
            border-radius: 999px;
            color: #667085;
            font-weight: 600;
            transition: .2s ease;
        }

        .navbar-vertical .nav-link:hover {
            background: rgba(32, 107, 196, .06);
            color: #206bc4;
        }

        .navbar-vertical .nav-link.active {
            background: var(--app-primary-soft);
            color: #206bc4;
            box-shadow: 0 8px 18px rgba(32, 107, 196, .08);
        }

        .navbar-vertical .nav-link.active .icon,
        .navbar-vertical .nav-link:hover .icon {
            color: #206bc4;
        }

        .navbar-vertical .nav-link .icon {
            width: 1.15rem;
            height: 1.15rem;
            color: #98a2b3;
        }

        .dashboard-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .dashboard-topbar .page-title {
            font-size: 1.875rem;
            font-weight: 800;
            letter-spacing: -.03em;
        }

        .dashboard-subtitle {
            color: #667085;
            font-size: .95rem;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .topbar-chip {
            background: #fff;
            border-radius: 999px;
            padding: .5rem .75rem;
            box-shadow: var(--app-shadow-soft);
        }

        .hero-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #206bc4 0%, #3b82f6 100%);
            color: #fff;
            box-shadow: var(--app-shadow);
        }

        .hero-banner::before,
        .hero-banner::after {
            content: "";
            position: absolute;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
        }

        .hero-banner::before {
            width: 14rem;
            height: 14rem;
            right: -4rem;
            top: -4rem;
        }

        .hero-banner::after {
            width: 11rem;
            height: 11rem;
            right: 7rem;
            bottom: -5rem;
        }

        .hero-figure {
            position: relative;
            min-height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-figure-main {
            width: 12rem;
            height: 12rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 2.25rem;
            background: rgba(255, 255, 255, .18);
            backdrop-filter: blur(6px);
        }

        .hero-figure-badge {
            position: absolute;
            left: .5rem;
            bottom: 1rem;
            padding: .7rem .9rem;
            border-radius: 1rem;
            background: rgba(255, 255, 255, .16);
            color: #fff;
            backdrop-filter: blur(6px);
        }

        .metric-card {
            height: 100%;
        }

        .metric-icon {
            width: 3.2rem;
            height: 3.2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .attendance-table thead th {
            padding-top: 0;
            padding-bottom: .9rem;
            border-bottom: 1px solid rgba(15, 23, 42, .06);
            color: #98a2b3;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .attendance-table tbody td {
            padding-top: 1rem;
            padding-bottom: 1rem;
            border: 0;
            border-bottom: 1px solid rgba(15, 23, 42, .06);
            vertical-align: middle;
        }

        .attendance-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .status-pill {
            padding: .45rem .8rem;
            border-radius: 999px;
            font-weight: 700;
            font-size: .75rem;
        }

        .calendar-card {
            position: sticky;
            top: 1.25rem;
        }

        .calendar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: .45rem;
        }

        .calendar-label,
        .calendar-day {
            text-align: center;
            font-size: .8rem;
        }

        .calendar-label {
            color: #98a2b3;
            font-weight: 700;
            padding-bottom: .35rem;
        }

        .calendar-day {
            padding: .65rem 0;
            border-radius: .85rem;
            color: #475467;
            background: transparent;
            font-weight: 600;
        }

        .calendar-day.muted {
            color: #c0c7d4;
        }

        .calendar-day.active {
            background: #206bc4;
            color: #fff;
            box-shadow: 0 10px 18px rgba(32, 107, 196, .22);
        }

        .activity-item {
            display: flex;
            gap: .9rem;
            padding: .95rem 0;
        }

        .activity-item + .activity-item {
            border-top: 1px solid rgba(15, 23, 42, .06);
        }

        .activity-dot {
            width: .75rem;
            height: .75rem;
            border-radius: 999px;
            margin-top: .35rem;
            flex-shrink: 0;
        }

        .section-title {
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        @media (max-width: 991.98px) {
            .page-body {
                padding-top: 1rem;
            }

            .dashboard-topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .topbar-actions {
                width: 100%;
                justify-content: space-between;
            }

            .calendar-card {
                position: static;
            }

            .hero-figure {
                margin-top: 1.5rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-light">
    <div class="page">
        @include('layouts.partials.sidebar')

        <div class="page-wrapper">
            <div class="page-body">
                <div class="container-xl">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.4.0/dist/js/tabler.min.js"></script>
    @stack('scripts')
</body>
</html>
