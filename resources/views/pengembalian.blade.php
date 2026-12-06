
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian - Kemah.in</title>

    <link rel="stylesheet" href="{{ asset('css/pengembalian.css') }}">
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <img src="{{ asset('assets/kemah-logo.png') }}" alt="Kemah.in">
            <span>Kemah.in</span>
        </div>

        <nav class="sidebar-nav">

            <button class="nav-item" type="button">
                <img src="{{ asset('assets/58712.svg') }}" alt="">
                Dashboard
            </button>

            <button class="nav-item" type="button">
                <img src="{{ asset('assets/e42a7.svg') }}" alt="">
                Peminjaman
            </button>

            <button class="nav-item active" type="button">
                <img src="{{ asset('assets/1f8a2.svg') }}" alt="">
                Pengembalian
            </button>

            <button class="nav-item" type="button">
                <img src="{{ asset('assets/f5493.svg') }}" alt="">
                Data Barang
            </button>

            <button class="nav-item" type="button">
                <img src="{{ asset('assets/9dd6d.svg') }}" alt="">
                Pengguna
            </button>

            <button class="nav-item" type="button">
                <img src="{{ asset('assets/3d35b.svg') }}" alt="">
                Laporan
            </button>

        </nav>

        <button class="logout-button" type="button">
            <img src="{{ asset('assets/2fca3.svg') }}" alt="">
            Keluar
        </button>

    </aside>


    <!-- MAIN CONTENT -->
    <div class="main-wrapper">

        <!-- HEADER -->
        <header class="top-header">

            <div class="admin-profile">
                <img src="{{ asset('assets/admin-avatar.png') }}" alt="Foto Admin">

                <div class="profile-text">
                    <small>Selamat datang</small>
                    <strong>Halo, Admin</strong>
                </div>
            </div>

        </header>


        <!-- PAGE CONTENT -->
        <main class="page-content">

            <div class="page-heading">
                <p class="eyebrow">Manajemen Peminjaman</p>

                <h1>Pengembalian Alat Camping</h1>

                <p>Konfirmasi pengembalian barang yang telah dipinjam</p>
            </div>


            <!-- INFORMASI PEMINJAMAN -->
            <section class="transaction-info">

                <div class="transaction-icon">
                    <img src="{{ asset('assets/f8cb0.svg') }}" alt="">
                </div>

                <div>

                    <h2>Peminjaman #PJ202511001</h2>

                    <div class="transaction-details">

                        <span>
                            <strong>Peminjam:</strong> Budi Sentoso
                        </span>

                        <span>
                            <strong>Tanggal Pinjam:</strong> 10 Nov 2025
                        </span>

                        <span>
                            <strong>Tanggal Jatuh Tempo:</strong> 13 Nov 2025
                        </span>

                    </div>

                </div>

            </section>


            <!-- FORM PENGEMBALIAN -->
            <form action="#" method="POST">

                @csrf

                <section class="detail-card">

                    <div class="card-header">
                        <h2>Detail Barang</h2>
                    </div>


                    <!-- INFORMASI BARANG -->
                    <div class="item-information">

                        <div class="item-description">

                            <img
                                src="{{ asset('assets/tenda-dome-4p.png') }}"
                                alt="Tenda Dome 4P"
                            >

                            <div>
                                <h3>Tenda Dome 4P</h3>
                                <p>Rp 50.000 / hari</p>
                            </div>

                        </div>


                        <div class="item-summary">

                            <div class="summary-item">
                                <span>Jumlah Hari</span>
                                <strong>3 Hari</strong>
                            </div>

                            <div class="summary-item">
                                <span>Total Biaya</span>
                                <strong>Rp 150.000</strong>
                            </div>

                        </div>

                    </div>


                    <!-- STATUS PENGEMBALIAN -->
                    <div class="return-form">

                        <label class="form-label">
                            Status Pengembalian
                        </label>

                        <div class="condition-options">

                            <label class="condition-option selected">

                                <input
                                    type="radio"
                                    name="condition"
                                    value="baik"
                                    checked
                                >

                                <div class="condition-text">
                                    <strong>Baik (Tanpa Kerusakan)</strong>
                                    <small>Barang kembali dalam kondisi normal</small>
                                </div>

                            </label>


                            <label class="condition-option">

                                <input
                                    type="radio"
                                    name="condition"
                                    value="rusak"
                                >

                                <div class="condition-text">
                                    <strong>Rusak / Ada Kerusakan</strong>
                                    <small>Terdapat kerusakan atau kelengkapan kurang</small>
                                </div>

                            </label>

                        </div>


                        <!-- CATATAN -->
                        <label for="return-notes" class="notes-label">
                            Catatan <span>(Opsional)</span>
                        </label>

                        <textarea
                            id="return-notes"
                            name="notes"
                            class="notes-input"
                            placeholder="Tambahkan catatan jika ada..."
                        ></textarea>

                    </div>

                </section>


                <!-- TOMBOL -->
                <div class="action-buttons">

                    <button
                        type="button"
                        class="btn btn-back"
                        onclick="history.back()"
                    >
                        ← Kembali
                    </button>

                    <button type="submit" class="btn btn-submit">
                        Simpan Pengembalian ✓
                    </button>

                </div>

            </form>

        </main>

    </div>

</body>
</html>
