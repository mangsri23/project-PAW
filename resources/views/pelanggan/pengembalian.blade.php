
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian - Kemah.in</title>

    <link rel="stylesheet" href="{{ asset('css/pengembalian-pelanggan.css') }}">
</head>
<body>

@php
    $items = [
        [
            'id' => 'tent',
            'name' => 'Tenda Dome 4 Orang',
            'quantity' => 1,
            'price' => 50000,
            'image' => 'tenda-dome-4p.png',
        ],
        [
            'id' => 'carrier',
            'name' => 'Carrier 60 L',
            'quantity' => 1,
            'price' => 30000,
            'image' => 'b3f61.png',
        ],
        [
            'id' => 'sleeping-bag',
            'name' => 'Sleeping Bag',
            'quantity' => 2,
            'price' => 15000,
            'image' => 'cbd28.png',
        ],
        [
            'id' => 'stove',
            'name' => 'Kompor Camping',
            'quantity' => 1,
            'price' => 25000,
            'image' => 'b20c5.png',
        ],
    ];

    $navItems = [
        ['Dashboard', 'c458c.svg'],
        ['Katalog Barang', 'bb877.svg'],
        ['Peminjaman Saya', '7e664.svg'],
        ['Pengembalian', '65c8e.svg'],
        ['Riwayat Peminjaman', '65fab.svg'],
        ['Akun Saya', 'e506e.svg'],
    ];
@endphp

<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div>
            <div class="brand">
                <div class="brand-mark">
                    <img src="{{ asset('assets/kemah-logo.png') }}" alt="">
                </div>
                <span>Kemah.in</span>
            </div>

            <nav class="nav-list" aria-label="Navigasi utama">
                @foreach ($navItems as $nav)
                    <button
                        class="nav-item {{ $nav[0] === 'Pengembalian' ? 'active' : '' }}"
                        type="button"
                    >
                        <img src="{{ asset('assets/' . $nav[1]) }}" alt="">
                        <span>{{ $nav[0] }}</span>
                    </button>
                @endforeach
            </nav>
        </div>

        <div class="logout-wrap">
            <button class="nav-item" type="button">
                <img src="{{ asset('assets/6deb3.svg') }}" alt="">
                <span>Keluar</span>
            </button>
        </div>
    </aside>

    <button class="sidebar-backdrop" id="sidebarBackdrop" type="button"></button>

    <!-- AREA PENGGUNA -->
    <main class="customer-area">

        <!-- TOPBAR -->
        <header class="topbar">
            <button
                class="topbar-menu"
                id="menuToggle"
                type="button"
                aria-label="Buka navigasi"
                aria-expanded="false"
            >
                <img src="{{ asset('assets/a6da6.svg') }}" alt="">
            </button>

            <span class="area-label">AREA PENGGUNA</span>

            <button class="profile" type="button">
                <img
                    class="avatar"
                    src="{{ asset('assets/55bf2.png') }}"
                    alt=""
                >
                <strong>Halo, Budi</strong>
                <img
                    class="profile-chevron"
                    src="{{ asset('assets/8858f.svg') }}"
                    alt=""
                >
            </button>
        </header>

        <!-- KONTEN HALAMAN -->
        <form class="page" id="returnForm" novalidate>

            <div class="page-title">
                <h1>Pengembalian Alat Camping</h1>
                <p>Catat pengembalian barang yang telah kamu pinjam.</p>
            </div>

            <!-- INFORMASI PEMINJAMAN -->
            <section class="loan-info" aria-labelledby="loan-heading">

                <div class="loan-heading">
                    <div>
                        <img src="{{ asset('assets/5cf99.svg') }}" alt="">
                        <h2 id="loan-heading">Informasi Peminjaman</h2>
                    </div>

                    <span>Sedang Dipinjam</span>
                </div>

                <div class="loan-grid">
                    <div>
                        <small>ID Peminjaman</small>
                        <strong>#PJ202511001</strong>
                    </div>

                    <div>
                        <small>Nama Peminjam</small>
                        <strong>Budi Sentoso</strong>
                    </div>

                    <div>
                        <small>Tanggal Pinjam</small>
                        <strong>10 Nov 2025</strong>
                    </div>

                    <div>
                        <small>Jatuh Tempo</small>
                        <strong>13 Nov 2025</strong>
                    </div>
                </div>

            </section>

            <div class="return-layout">

                <div class="items-notes">

                    <!-- DETAIL BARANG -->
                    <section class="card items-card" aria-labelledby="items-heading">

                        <div class="card-heading">
                            <div>
                                <h2 id="items-heading">Detail Barang</h2>
                                <p>Pilih kondisi saat dikembalikan untuk setiap barang.</p>
                            </div>

                            <span>4 jenis barang</span>
                        </div>

                        <div class="table-heading" aria-hidden="true">
                            <span>Barang</span>
                            <span>Jumlah</span>
                            <span>Kondisi Awal</span>
                            <span>Harga / Hari</span>
                            <span>Kondisi Saat Kembali</span>
                        </div>

                        @foreach ($items as $item)
                            <div class="item-row" data-item-id="{{ $item['id'] }}">

                                <div class="item-main">
                                    <img
                                        class="item-photo"
                                        src="{{ asset('assets/' . $item['image']) }}"
                                        alt="{{ $item['name'] }}"
                                    >

                                    <strong>{{ $item['name'] }}</strong>
                                </div>

                                <span class="item-data" data-label="Jumlah">
                                    {{ $item['quantity'] }} unit
                                </span>

                                <span class="item-data green" data-label="Kondisi Awal">
                                    Baik
                                </span>

                                <span class="item-data price" data-label="Harga / Hari">
                                    Rp{{ number_format($item['price'], 0, ',', '.') }}
                                </span>

                                <div class="condition-cell">

                                    <label class="sr-only" for="condition-{{ $item['id'] }}">
                                        Kondisi {{ $item['name'] }} saat kembali
                                    </label>

                                    <select
                                        id="condition-{{ $item['id'] }}"
                                        class="condition-select"
                                        data-item-id="{{ $item['id'] }}"
                                        data-price="{{ $item['price'] }}"
                                        data-quantity="{{ $item['quantity'] }}"
                                        aria-invalid="false"
                                    >
                                        <option value="">Pilih kondisi</option>
                                        <option value="good">Baik (Tanpa Kerusakan)</option>
                                        <option value="damaged">Rusak / Ada Kerusakan</option>
                                    </select>

                                    <div class="damage-field" hidden>
                                        <label for="damage-{{ $item['id'] }}">
                                            Deskripsi kerusakan <span>Opsional</span>
                                        </label>

                                        <textarea
                                            id="damage-{{ $item['id'] }}"
                                            class="damage-description"
                                            placeholder="Jelaskan kerusakan pada barang ini."
                                            rows="2"
                                        ></textarea>
                                    </div>

                                </div>

                                <p class="row-error" hidden>
                                    Pilih kondisi barang sebelum melanjutkan.
                                </p>

                            </div>
                        @endforeach

                        <div class="condition-help">
                            <img src="{{ asset('assets/aa4c3.svg') }}" alt="">

                            <span>
                                Pilihan: Baik (Tanpa Kerusakan) atau Rusak / Ada Kerusakan.
                            </span>
                        </div>

                    </section>

                    <!-- CATATAN TAMBAHAN -->
                    <section class="card notes-card">
                        <label for="notes">
                            Catatan Tambahan <span>Opsional</span>
                        </label>

                        <textarea
                            id="notes"
                            name="notes"
                            placeholder="Jelaskan kerusakan atau hal lain yang perlu diketahui."
                            rows="3"
                        ></textarea>
                    </section>

                </div>

                <!-- SIDEBAR PENGEMBALIAN -->
                <aside class="return-sidebar">

                    <!-- TANGGAL PENGEMBALIAN -->
                    <section class="card date-card">
                        <h2>Tanggal Pengembalian</h2>

                        <p>Masukkan tanggal barang benar-benar dikembalikan.</p>

                        <label class="sr-only" for="return-date">
                            Tanggal pengembalian
                        </label>

                        <input
                            type="date"
                            id="return-date"
                            name="return_date"
                            min="2025-11-10"
                            aria-invalid="false"
                        >

                        <p class="field-message" id="dateError" hidden>
                            Tanggal pengembalian wajib dipilih.
                        </p>
                    </section>

                    <!-- ESTIMASI DENDA -->
                    <section class="card fine-card" aria-live="polite">

                        <div class="fine-title">
                            <span>
                                <img src="{{ asset('assets/02169.svg') }}" alt="">
                            </span>

                            <h2>Estimasi Denda</h2>
                        </div>

                        <div class="fine-helper" id="fineHelper">
                            <img src="{{ asset('assets/aa4c3.svg') }}" alt="">

                            <div>
                                <strong>Lengkapi data pengembalian</strong>

                                <p>
                                    Pilih tanggal dan kondisi semua barang untuk melihat
                                    estimasi denda.
                                </p>
                            </div>
                        </div>

                        <div id="fineDetails" hidden>

                            <p>
                                Denda dihitung otomatis sebagai simulasi dari tanggal dan
                                kondisi barang.
                            </p>

                            <div class="separator"></div>

                            <div class="fine-row">
                                <span>Terlambat</span>
                                <strong id="lateDays">0 hari</strong>
                            </div>

                            <div class="fine-row">
                                <span>Tarif contoh per hari</span>
                                <strong>Rp15.000</strong>
                            </div>

                            <div class="fine-row emphasized">
                                <span>Denda keterlambatan</span>
                                <strong id="lateFine">Rp0</strong>
                            </div>

                            <div class="fine-row">
                                <span>Estimasi denda kerusakan</span>
                                <strong id="damageFine">Rp0</strong>
                            </div>

                            <div class="fine-total">
                                <div>
                                    <span>Total sementara</span>
                                    <strong id="totalFine">Rp0</strong>
                                </div>
                            </div>

                        </div>

                    </section>

                </aside>

            </div>

            <!-- PESAN BERHASIL -->
            <div class="success-message" id="successMessage" role="status" hidden>
                Pengembalian berhasil disiapkan.
            </div>

            <!-- TOMBOL -->
            <div class="actions">

                <button
                    class="secondary-button"
                    id="backButton"
                    type="button"
                >
                    <img src="{{ asset('assets/5f949.svg') }}" alt="">
                    Kembali
                </button>

                <button class="primary-button" type="submit">
                    Ajukan Pengembalian
                    <img src="{{ asset('assets/f9747.svg') }}" alt="">
                </button>

            </div>

        </form>

    </main>

</div>

<script src="{{ asset('js/pengembalian-pelanggan.js') }}"></script>

</body>
</html>
