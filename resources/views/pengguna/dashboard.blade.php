<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Pengguna | Kemah.in</title>
    <link rel="stylesheet" href="{{ asset('css/pengguna-dashboard.css') }}">
</head>
<body>
    <div class="user-dashboard">
        <aside class="sidebar" id="userSidebar">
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
                    <button class="menu-button" type="button"
                        data-sidebar-toggle
                        aria-controls="userSidebar"
                        aria-expanded="false">

                    <img src="{{ asset('assets/admin-dashboard/logo-strip.svg') }}" alt="">
                    <span class="sr-only">Buka navigasi</span>
                    </button>
                    <span class="panel-label">AREA PENGGUNA</span>

                    <button class="user-profile" type="button" data-profile-toggle>
                    <span class="user-avatar" aria-hidden="true">
                        <img src="{{ asset('assets/admin-dashboard/avatar-admin.jpg') }}" alt="">
                    </span>
                    <span>Halo, {{ auth()->user()->name ?? 'Budi' }}</span>
        </button>
</header>

            <section class="hero">
                <div class="hero-copy">
                    <h1>Halo, {{ auth()->user()->name ?? 'Budi' }}!</h1>
                    <p>Siap berpetualang lagi?</p>
                </div>
                <div class="hero-image" aria-hidden="true">
                    <img src="{{ asset('assets/admin-dashboard/hero-camping.png') }}" alt="">
                </div>
            </section>

            <main class="dashboard-content">
                <section class="statistics-grid" aria-label="Ringkasan peminjaman">
                    <article class="stat-card">
                        <span class="stat-icon stat-icon--green">
                            <img src="{{ asset('assets/admin-dashboard/logo-total-barang.svg') }}" alt="">
                        </span>
                        <p>Sedang Dipinjam</p>
                        <strong>2</strong>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon--teal">
                            <img src="{{ asset('assets/admin-dashboard/logo-total-peminjaman.svg') }}" alt="">
                        </span>
                        <p>Menunggu Persetujuan</p>
                        <strong>1</strong>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon--red">
                            <img src="{{ asset('assets/admin-dashboard/logo-total-pengembalian.svg') }}" alt="">
                        </span>
                        <p>Selesai Dikembalikan</p>
                        <strong>8</strong>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon--orange" aria-hidden="true">Rp</span>
                        <p>Denda</p>
                        <strong>Rp0</strong>
                    </article>
                </section>

                <section class="dashboard-panels">
                    <article class="panel rentals-panel">
                        <header class="panel-header">
                            <h2>Peminjaman Saya</h2>
                            <a href="{{ url('/pengguna/peminjaman') }}">Lihat semua <span aria-hidden="true">→</span></a>
                        </header>

                        <div class="rental-list">
                            <article class="rental-item">
                                <div class="rental-heading">
                                    <h3>Tenda Dome 4 Orang</h3>
                                    <span class="status-pill">Dipinjam</span>
                                </div>
                                <p class="rental-meta">KMH-024 <span>·</span> 1 unit <span>·</span> 12–15 Nov 2026</p>
                                <p class="return-date">Kembalikan 15 Nov 2026</p>
                            </article>

                            <article class="rental-item">
                                <div class="rental-heading">
                                    <h3>Sleeping Bag</h3>
                                    <span class="status-pill">Dipinjam</span>
                                </div>
                                <p class="rental-meta">KMH-025 <span>·</span> 1 unit <span>·</span> 12–15 Nov 2026</p>
                                <p class="return-date">Kembalikan 15 Nov 2026</p>
                            </article>
                        </div>
                    </article>

                    <article class="panel reminders-panel">
                        <header class="panel-header">
                            <h2>Status &amp; Pengingat</h2>
                        </header>
                        <div class="reminder-list">
                            <div class="reminder">
                                <span class="activity-icon activity-icon--orange">
                                    <img src="{{ asset('assets/admin-dashboard/logo-aktpinjam.svg') }}" alt="">
                                </span>
                                <div><p>Kompor Portable menunggu persetujuan</p><time>Diajukkan 13 Nov 2026</time></div>
                            </div>
                            <div class="reminder">
                                <span class="activity-icon activity-icon--yellow">
                                    <img src="{{ asset('assets/admin-dashboard/logo-aktkembali.svg') }}" alt="">
                                </span>
                                <div><p>Pengembalian dalam 2 hari</p><time>2 barang · 15 Nov 2026</time></div>
                            </div>
                            <div class="reminder">
                                <span class="activity-icon activity-icon--blue">
                                    <img src="{{ asset('assets/admin-dashboard/logo-pengguna3.svg') }}" alt="">
                                </span>
                                <div><p>Matras Camping telah dikembalikan</p><time>Selesai · 10 Nov 2026</time></div>
                            </div>
                        </div>
                        <a class="view-history" href="{{ url('/pengguna/riwayat') }}">Lihat riwayat <span aria-hidden="true">→</span></a>
                    </article>
                </section>

                <section class="follow-up-panel">
                    <div>
                        <h2>Rencanakan petualangan berikutnya</h2>
                        <p>Temukan perlengkapan camping yang kamu butuhkan.</p>
                    </div>
                    <a class="explore-button" href="{{ url('/katalog') }}">Jelajahi katalog <span aria-hidden="true">→</span></a>
                </section>
            </main>
        </div>
    </div>

    <script src="{{ asset('js/pengguna-dashboard.js') }}" defer></script>
</body>
</html>
