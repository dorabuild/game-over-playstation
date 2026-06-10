<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Billing PS')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: #e5e7eb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #020617;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px;
            z-index: 1000;
        }

        .sidebar h3 {
            color: #22c55e;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1e293b;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 24px;
        }

        .summary-card,
        .content-card,
        .tv-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 18px;
        }

        .summary-card {
            padding: 20px;
        }

        .content-card {
            padding: 20px;
        }

        .tv-card {
            padding: 18px;
            min-height: 220px;
            transition: 0.2s;
        }

        .tv-card:hover {
            transform: translateY(-2px);
            border-color: #22c55e;
        }

        .status-badge {
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-kosong {
            background: #14532d;
            color: #bbf7d0;
        }

        .status-berjalan {
            background: #1d4ed8;
            color: #dbeafe;
        }

        .status-belum {
            background: #7f1d1d;
            color: #fecaca;
        }

        .timer {
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .btn-action {
            border-radius: 10px;
            font-size: 13px;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e5e7eb;
            --bs-table-border-color: #334155;
        }

        .modal-content {
            background: #1e293b;
            color: #e5e7eb;
            border: 1px solid #334155;
        }

        .form-control,
        .form-select {
            background: #0f172a;
            color: white;
            border: 1px solid #475569;
        }

        .form-control:focus,
        .form-select:focus {
            background: #0f172a;
            color: white;
            border-color: #22c55e;
            box-shadow: none;
        }

        .btn-close-white {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        /* Responsive HP */
        @media (max-width: 768px) {
            html,
            body {
                width: 100%;
                max-width: 100%;
                overflow-x: hidden;
            }

            .sidebar {
                position: sticky;
                top: 0;
                width: 100%;
                min-height: auto;
                padding: 12px;
                overflow-x: auto;
                white-space: nowrap;
                border-bottom: 1px solid #334155;
            }

            .sidebar h3 {
                margin-bottom: 10px;
                font-size: 22px;
                text-align: center;
            }

            .sidebar a {
                display: inline-block;
                margin: 4px;
                padding: 9px 12px;
                font-size: 13px;
                border-radius: 999px;
                background: #0f172a;
                white-space: nowrap;
            }

            .sidebar a.active {
                background: #22c55e;
                color: #020617;
                font-weight: bold;
            }

            .main-content {
                margin-left: 0;
                padding: 14px;
            }

            .summary-card,
            .content-card,
            .tv-card {
                border-radius: 14px;
                padding: 14px;
            }

            .tv-card {
                min-height: auto;
            }

            .timer {
                font-size: 24px;
            }

            .btn-action {
                font-size: 12px;
                padding: 7px 9px;
            }

            .table {
                font-size: 12px;
                min-width: 720px;
            }

            .content-card {
                overflow-x: auto;
            }

            .modal-dialog {
                margin: 10px;
            }

            .modal-content {
                border-radius: 16px;
            }

            .row {
                margin-left: -6px;
                margin-right: -6px;
            }

            .row > * {
                padding-left: 6px;
                padding-right: 6px;
            }

            h2 {
                font-size: 22px;
            }

            h3 {
                font-size: 20px;
            }

            h4 {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            .sidebar a {
                font-size: 12px;
                padding: 8px 10px;
            }

            .main-content {
                padding: 10px;
            }

            .summary-card,
            .content-card,
            .tv-card {
                padding: 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="sidebar">
    <h3>GAME OVER</h3>

    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="/billing-aktif" class="{{ request()->is('billing-aktif') ? 'active' : '' }}">Billing Aktif</a>
    <a href="/belum-bayar" class="{{ request()->is('belum-bayar') ? 'active' : '' }}">Belum Bayar</a>
    <a href="/laporan" class="{{ request()->is('laporan') ? 'active' : '' }}">Laporan</a>
    <a href="/penjualan-produk" class="{{ request()->is('penjualan-produk') ? 'active' : '' }}">Penjualan Produk</a>
    <a href="/admin/paket" class="{{ request()->is('admin/paket') ? 'active' : '' }}">Admin Paket</a>
    <a href="/admin/produk" class="{{ request()->is('admin/produk') ? 'active' : '' }}">Admin Produk</a>
    <a href="#">Logout</a>
</div>

<div class="main-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
