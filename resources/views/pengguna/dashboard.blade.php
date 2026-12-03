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

    <nav class="sidebar-nav" aria-label="Navigasi pengguna">
        <a class="nav-item active" href="{{ route('pengguna.dashboard') }}">
            <img src="{{ asset('assets/admin-dashboard/logo-dashboard.svg') }}" alt="">
            <span>Beranda</span>
        </a>

        <a class="nav-item" href="{{ url('/katalog') }}">
            <img src="{{ asset('assets/admin-dashboard/logo-barang.svg') }}" alt="">
            <span>Katalog Barang</span>
        </a>

        <a class="nav-item" href="{{ url('/pengguna/peminjaman') }}">
            <img src="{{ asset('assets/admin-dashboard/logo-peminjaman.svg') }}" alt="">
            <span>Peminjaman Saya</span>
        </a>

        <a class="nav-item" href="{{ url('/pengguna/riwayat') }}">
            <img src="{{ asset('assets/admin-dashboard/logo-pengembalian.svg') }}" alt="">
            <span>Riwayat</span>
        </a>

        <a class="nav-item" href="{{ url('/pengguna/akun') }}">
            <img src="{{ asset('assets/admin-dashboard/logo-pengguna.svg') }}" alt="">
            <span>Akun Saya</span>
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
                        <span class="stat-icon stat-icon--green" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="m12 4 8 15H4zM12 10v4M12 17h.01"/></svg>
                        </span>
                        <p>Sedang Dipinjam</p>
                        <strong>2</strong>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon--teal" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M5 5h14v15H5zM8 3v4M16 3v4M8 10h3M14 10h2M8 14h3M14 14h2"/></svg>
                        </span>
                        <p>Menunggu Persetujuan</p>
                        <strong>1</strong>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon--red" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M9 7 4 12l5 5M4 12h11a5 5 0 0 1 0 10"/></svg>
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
                                <span class="reminder-icon reminder-icon--orange" aria-hidden="true">
                                    <svg viewBox="0 0 24 24"><path d="M7 4h10v16H7zM9 2v4M15 2v4M9 12l2 2 4-4"/></svg>
                                </span>
                                <div><p>Kompor Portable menunggu persetujuan</p><time>Diajukkan 13 Nov 2026</time></div>
                            </div>
                            <div class="reminder">
                                <span class="reminder-icon reminder-icon--yellow" aria-hidden="true">
                                    <svg viewBox="0 0 24 24"><path d="M9 7 4 12l5 5M4 12h11a5 5 0 0 1 0 10"/></svg>
                                </span>
                                <div><p>Pengembalian dalam 2 hari</p><time>2 barang · 15 Nov 2026</time></div>
                            </div>
                            <div class="reminder">
                                <span class="reminder-icon reminder-icon--blue" aria-hidden="true">
                                    <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20a6 6 0 0 1 12 0M14 15a5 5 0 0 1 7 5"/></svg>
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
