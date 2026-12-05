<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi &amp; Pembayaran - Kemah.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            aside, header, .print\:hidden { display: none !important; }
            body { background: #ffffff !important; }
        }
    </style>
</head>
<body class="bg-[#F5F7F6] text-gray-800 flex min-h-screen">

    <!-- SIDEBAR TERPUSAT -->
    @include('partials.sidebar')

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Bar -->
        <header class="bg-white h-16 px-6 border-b border-gray-100 flex items-center justify-between">
            <button type="button" onclick="toggleSidebar()" class="text-gray-600 hover:text-gray-900 p-2 rounded-lg hover:bg-gray-100 transition" aria-label="Toggle Sidebar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-[#1E3A2F] text-white text-xs font-bold flex items-center justify-center">
                    PK
                </div>
                <span class="text-sm font-medium text-gray-700">Halo, Penyewa ▾</span>
            </div>
        </header>

        <main class="flex-1 p-6 md:p-8 max-w-6xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-5 p-4 rounded-xl bg-green-100 border border-green-200 text-green-800 text-sm font-medium print:hidden">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-100 border border-red-200 text-red-700 text-sm print:hidden">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Judul Halaman -->
            <div class="mb-6 print:hidden">
                <h1 class="text-2xl font-bold text-gray-900">Konfirmasi &amp; Pembayaran</h1>
                <p class="text-sm text-gray-500 mt-1">Pilih metode pembayaran dan selesaikan konfirmasi booking Anda</p>
            </div>

            <!-- Stepper 3 Langkah -->
            <div class="flex items-center justify-center gap-3 md:gap-6 mb-8 text-xs md:text-sm print:hidden">
                <div class="flex flex-col items-center gap-1.5">
                    <span class="w-8 h-8 rounded-full bg-[#2E5A44] text-white font-bold flex items-center justify-center">✓</span>
                    <span class="text-gray-600">Pilih Barang</span>
                </div>
                <div class="h-0.5 w-16 md:w-28 bg-[#2E5A44]"></div>
                <div class="flex flex-col items-center gap-1.5">
                    <span class="w-8 h-8 rounded-full bg-[#2E5A44] text-white font-bold flex items-center justify-center">✓</span>
                    <span class="text-gray-600">Data &amp; Keranjang</span>
                </div>
                <div class="h-0.5 w-16 md:w-28 bg-[#2E5A44]"></div>
                <div class="flex flex-col items-center gap-1.5">
                    <span class="w-8 h-8 rounded-full bg-[#2E5A44] text-white font-bold flex items-center justify-center">3</span>
                    <span class="font-semibold text-gray-800">Konfirmasi &amp; Bayar</span>
                </div>
            </div>

            <!-- Grid 2 Kolom -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start print:hidden">

                <!-- KIRI: RINGKASAN BOOKING -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h2 class="font-bold text-gray-800">Detail Booking</h2>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $penyewaan->status === 'menunggu_pembayaran' ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                            {{ str_replace('_', ' ', ucfirst($penyewaan->status)) }}
                        </span>
                    </div>

                    <div class="space-y-2.5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Kode Booking</span>
                            <span class="font-bold text-[#1E3A2F]">{{ $penyewaan->kode_booking }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Nama Penyewa</span>
                            <span class="font-medium text-gray-800">{{ $penyewaan->nama_penyewa }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">No. WhatsApp</span>
                            <span class="font-medium text-gray-800">{{ $penyewaan->no_hp }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Kartu Jaminan</span>
                            <span class="font-medium text-gray-800">{{ $penyewaan->kartu_jaminan ?? $penyewaan->jaminan }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Periode Sewa</span>
                            <span class="font-medium text-gray-800">
                                {{ \Carbon\Carbon::parse($penyewaan->tanggal_pinjam)->format('d M Y') }} - {{ \Carbon\Carbon::parse($penyewaan->tanggal_kembali)->format('d M Y') }}
                                ({{ $penyewaan->jumlah_hari }} Hari)
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Metode Pembayaran</span>
                            <span class="font-semibold text-gray-800">{{ $penyewaan->metode_pembayaran }}</span>
                        </div>
                        @if($penyewaan->catatan)
                            <div class="pt-2 border-t border-gray-100">
                                <span class="text-gray-500 block text-xs mb-1">Catatan</span>
                                <p class="text-gray-700 bg-gray-50 p-3 rounded-xl text-xs">{{ $penyewaan->catatan }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <span class="font-semibold text-gray-700">Total Pembayaran</span>
                        <span class="text-xl font-bold text-[#1E3A2F]">
                            Rp {{ number_format($penyewaan->total_harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- KANAN: FORM KONFIRMASI PEMBAYARAN -->
                <form action="{{ route('penyewaan.pembayaran.konfirmasi', $penyewaan->id) }}" method="POST"
                      class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-5">
                    @csrf

                    <h2 class="font-bold text-gray-800">Pilih Metode Pembayaran</h2>

                    <div class="space-y-3 text-sm">
                        @foreach(['QRIS', 'Transfer Bank (BCA / Mandiri)', 'E-Wallet (GoPay / OVO / DANA)', 'Bayar di Tempat (Cash)'] as $metode)
                            <label class="flex items-center justify-between p-3.5 rounded-xl border border-gray-200 hover:border-[#2E5A44] cursor-pointer transition">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="metode_pembayaran" value="{{ $metode }}"
                                           {{ old('metode_pembayaran', $penyewaan->metode_pembayaran) === $metode ? 'checked' : '' }}
                                           class="text-[#1E3A2F] focus:ring-[#2E5A44]" required>
                                    <span class="font-medium text-gray-800">{{ $metode }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('penyewaan.index') }}"
                           class="px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition whitespace-nowrap">
                            ← Sewa Lagi
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-[#1E3A2F] text-white text-sm font-medium hover:bg-[#162b23] transition whitespace-nowrap">
                            Konfirmasi Pembayaran →
                        </button>
                    </div>
                </form>

            </div>

            <!-- STRUK TRANSAKSI (TAMPIL SETELAH KONFIRMASI PEMBAYARAN) -->
            @if($penyewaan->status !== 'menunggu_pembayaran')
                <div id="strukArea" class="mt-6 bg-white p-6 rounded-2xl shadow-sm border-2 border-dashed border-[#2E5A44]">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 pb-4 mb-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-[#2E5A44]">Struk Resmi Kemah.in</span>
                            <h2 class="text-xl font-bold text-gray-900 mt-0.5">Bukti Peminjaman Alat Camping</h2>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500">Kode Booking</p>
                            <p class="text-base font-bold text-[#1E3A2F]">{{ $penyewaan->kode_booking }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm mb-4">
                        <div>
                            <span class="text-gray-500 block text-xs">Nama Penyewa</span>
                            <span class="font-semibold text-gray-800">{{ $penyewaan->nama_penyewa }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block text-xs">No. WhatsApp</span>
                            <span class="font-semibold text-gray-800">{{ $penyewaan->no_hp }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block text-xs">Kartu Jaminan</span>
                            <span class="font-semibold text-gray-800">{{ $penyewaan->kartu_jaminan ?? $penyewaan->jaminan }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block text-xs">Metode Pembayaran</span>
                            <span class="font-semibold text-gray-800">{{ $penyewaan->metode_pembayaran }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block text-xs">Periode Sewa</span>
                            <span class="font-semibold text-gray-800">
                                {{ \Carbon\Carbon::parse($penyewaan->tanggal_pinjam)->format('d M Y') }} - {{ \Carbon\Carbon::parse($penyewaan->tanggal_kembali)->format('d M Y') }}
                                ({{ $penyewaan->jumlah_hari }} Hari)
                            </span>
                        </div>
                        <div>
                            <span class="text-gray-500 block text-xs">Status Transaksi</span>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                {{ str_replace('_', ' ', ucfirst($penyewaan->status)) }}
                            </span>
                        </div>
                    </div>

                    @if($penyewaan->catatan)
                        <div class="mb-4 pt-3 border-t border-gray-100 text-xs">
                            <span class="text-gray-500 block mb-1">Catatan</span>
                            <p class="text-gray-700 bg-gray-50 p-3 rounded-xl">{{ $penyewaan->catatan }}</p>
                        </div>
                    @endif

                    <div class="border-t border-gray-200 pt-4 flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-700">Total Bayar</span>
                        <span class="text-xl font-bold text-[#1E3A2F]">
                            Rp {{ number_format($penyewaan->total_harga, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-end gap-3 print:hidden">
                        <button type="button" onclick="window.print()"
                                class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                            🖨️ Cetak Struk
                        </button>
                        <a href="{{ route('penyewaan.index') }}"
                           class="px-4 py-2 rounded-xl bg-[#1E3A2F] text-white text-sm font-medium hover:bg-[#162b23] transition">
                            Selesai / Buat Pesanan Baru
                        </a>
                    </div>
                </div>
            @endif
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('aside');
            if (sidebar) sidebar.classList.toggle('hidden');
        }
    </script>
</body>
</html>
