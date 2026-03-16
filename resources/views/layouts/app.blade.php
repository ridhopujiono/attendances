<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin') - Sistem Absensi SMP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    <style>
        :root {
            --tblr-font-sans-serif: "Plus Jakarta Sans", sans-serif;
        }

        body {
            background: #f6f8fb;
        }

        .navbar-brand-text {
            font-weight: 700;
            letter-spacing: .02em;
        }

        .status-dot {
            width: .75rem;
            height: .75rem;
            border-radius: 999px;
            display: inline-block;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="page">
        @include('layouts.partials.sidebar')

        <div class="page-wrapper">
            @include('layouts.partials.navbar')

            <div class="page-body">
                <div class="container-xl">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
    @stack('scripts')
</body>
</html>
