<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Kemah.in</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>
    <div class="admin-dashboard">
        <aside class="sidebar" id="adminSidebar">
            <div class="brand">
                <div class="brand-mark" aria-hidden="true">
                    <img src="{{ asset('assets/admin-dashboard/logo-kemahin.png') }}" alt="">
                </div>
                <span>Kemah.in</span>
            </div>

            <nav class="sidebar-nav" aria-label="Navigasi admin">
                <a class="nav-item active" href="{{ route('admin.dashboard') }}" aria-current="page">
                    <img src="{{ asset('assets/admin-dashboard/logo-dashboard.svg') }}" alt="">
                    <span>Dashboard</span>
                </a>
                <a class="nav-item" href="{{ url('/admin/peminjaman') }}">
                    <img src="{{ asset('assets/admin-dashboard/logo-peminjaman.svg') }}" alt="">
                    <span>Peminjaman</span>
                </a>
                <a class="nav-item" href="{{ url('/admin/pengembalian') }}">
                    <img src="{{ asset('assets/admin-dashboard/logo-pengembalian.svg') }}" alt="">
                    <span>Pengembalian</span>
                </a>
                <a class="nav-item" href="{{ url('/admin/barang') }}">
                    <img src="{{ asset('assets/admin-dashboard/logo-barang.svg') }}" alt="">
                    <span>Data Barang</span>
                </a>
                <a class="nav-item" href="{{ url('/admin/pengguna') }}">
                    <img src="{{ asset('assets/admin-dashboard/logo-pengguna.svg') }}" alt="">
                    <span>Pengguna</span>
                </a>
                <a class="nav-item" href="{{ url('/admin/laporan') }}">
                    <img src="{{ asset('assets/admin-dashboard/logo-laporan.svg') }}" alt="">
                    <span>Laporan</span>
                </a>
            </nav>

            <a class="nav-item sign-out" href="{{ url('/logout') }}">
                <img src="{{ asset('assets/admin-dashboard/logo-logout.svg') }}" alt="">
                <span>Keluar</span>
            </a>
        </aside>

        <button class="sidebar-backdrop" type="button" data-sidebar-close aria-label="Tutup navigasi"></button>

        <div class="dashboard-main">
            <header class="topbar">
                <button class="menu-button" type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="false">
                    <img src="{{ asset('assets/admin-dashboard/logo-strip.svg') }}" alt="">
                    <span class="sr-only">Buka navigasi</span>
                </button>
                <span class="panel-label">PANEL ADMIN</span>

                <button class="admin-profile" type="button">
                    <span class="admin-avatar" aria-hidden="true">
                        <img src="{{ asset('assets/admin-dashboard/avatar-admin.jpg') }}" alt="">
                    </span>
                    <span>Halo, Admin</span>
                </button>
            </header>

            <section class="hero">
                <div class="hero-copy">
                    <h1>Dashboard Admin</h1>
                    <p>Ringkasan operasional Kemah.in</p>
                </div>
                <div class="hero-image" aria-hidden="true">
                    <img src="{{ asset('assets/admin-dashboard/hero-camping.png') }}" alt="">
                </div>
            </section>

            <main class="dashboard-content">
                <section class="statistics-grid" aria-label="Ringkasan statistik">
                    <article class="stat-card">
                        <span class="stat-icon stat-icon--green">
                            <img src="{{ asset('assets/admin-dashboard/logo-total-barang.svg') }}" alt="">
                        </span>
                        <p>Total Barang</p>
                        <strong>120</strong>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon--teal">
                            <img src="{{ asset('assets/admin-dashboard/logo-total-peminjaman.svg') }}" alt="">
                        </span>
                        <p>Total Peminjaman</p>
                        <strong>85</strong>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon--red">
                            <img src="{{ asset('assets/admin-dashboard/logo-total-pengembalian.svg') }}" alt="">
                        </span>
                        <p>Total Pengembalian</p>
                        <strong>78</strong>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon--orange">
                            <img src="{{ asset('assets/admin-dashboard/logo-pengguna2.svg') }}" alt="">
                        </span>
                        <p>Pengguna</p>
                        <strong>245</strong>
                    </article>
                </section>

                <section class="dashboard-panels">
                    <article class="panel chart-panel">
                        <header class="panel-header">
                            <h2>Statistik Peminjaman</h2>
                            <span>Jan – Jun</span>
                        </header>
                        <div class="chart-scroll">
                            <div class="chart-stage" role="img" aria-label="Grafik peminjaman Januari sampai Juni">
                                <span class="axis-value axis-100">100</span>
                                <span class="axis-value axis-75">75</span>
                                <span class="axis-value axis-50">50</span>
                                <span class="axis-value axis-25">25</span>
                                <span class="axis-value axis-0">0</span>
                                <span class="grid-line grid-100"></span>
                                <span class="grid-line grid-75"></span>
                                <span class="grid-line grid-50"></span>
                                <span class="grid-line grid-25"></span>
                                <span class="grid-line grid-0"></span>
                                <img class="trend-image" src="{{ asset('assets/admin-dashboard/stat.svg') }}" alt="">
                                <span class="month month-jan">Jan</span>
                                <span class="month month-feb">Feb</span>
                                <span class="month month-mar">Mar</span>
                                <span class="month month-apr">Apr</span>
                                <span class="month month-may">Mei</span>
                                <span class="month month-jun">Jun</span>
                            </div>
                        </div>
                    </article>

                    <article class="panel activity-panel">
                        <header class="panel-header">
                            <h2>Aktivitas Terbaru</h2>
                        </header>
                        <div class="activity-list">
                            <div class="activity">
                                <span class="activity-icon activity-icon--orange">
                                    <img src="{{ asset('assets/admin-dashboard/logo-aktpinjam.svg') }}" alt="">
                                </span>
                                <div>
                                    <p>Peminjaman baru oleh Budi Santoso</p>
                                    <time>2 jam lalu</time>
                                </div>
                            </div>
                            <div class="activity">
                                <span class="activity-icon activity-icon--yellow">
                                    <img src="{{ asset('assets/admin-dashboard/logo-aktkembali.svg') }}" alt="">
                                </span>
                                <div>
                                    <p>Pengembalian dari Siti Rahayu</p>
                                    <time>3 jam lalu</time>
                                </div>
                            </div>
                            <div class="activity">
                                <span class="activity-icon activity-icon--blue">
                                    <img src="{{ asset('assets/admin-dashboard/logo-pengguna3.svg') }}" alt="">
                                </span>
                                <div>
                                    <p>Peminjaman baru oleh Andi Pratama</p>
                                    <time>5 jam lalu</time>
                                </div>
                            </div>
                        </div>
                        <a class="view-all" href="{{ url('/admin/peminjaman') }}">Lihat Semua →</a>
                    </article>
                </section>

                <section class="follow-up-panel">
                    <div>
                        <h2>Perlu ditindaklanjuti</h2>
                        <p>7 peminjaman belum dikembalikan</p>
                    </div>
                    <a class="manage-button" href="{{ url('/admin/peminjaman') }}">Kelola peminjaman →</a>
                </section>
            </main>
        </div>
    </div>

    <script src="{{ asset('js/admin-dashboard.js') }}"></script>
</body>
</html>
