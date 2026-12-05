<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang &amp; Data Peminjam - Kemah.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F5F7F6] text-gray-800 flex min-h-screen">

    <!-- SIDEBAR TERPUSAT -->
    @include('partials.sidebar')

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">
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
                <div class="mb-5 p-4 rounded-xl bg-green-100 border border-green-200 text-green-800 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-100 border border-red-200 text-red-700 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Judul Halaman -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Keranjang &amp; Data Peminjam</h1>
                <p class="text-sm text-gray-500 mt-1">Periksa kembali daftar alat sewaan dan lengkapi identitas peminjam</p>
            </div>

            <!-- Stepper 3 Langkah -->
            <div class="flex items-center justify-center gap-3 md:gap-6 mb-8 text-xs md:text-sm">
                <div class="flex flex-col items-center gap-1.5">
                    <span class="w-8 h-8 rounded-full bg-[#2E5A44] text-white font-bold flex items-center justify-center">✓</span>
                    <span class="text-gray-600">Pilih Barang</span>
                </div>
                <div class="h-0.5 w-16 md:w-28 bg-[#2E5A44]"></div>
                <div class="flex flex-col items-center gap-1.5">
                    <span class="w-8 h-8 rounded-full bg-[#2E5A44] text-white font-bold flex items-center justify-center">2</span>
                    <span class="font-semibold text-gray-800">Data &amp; Keranjang</span>
                </div>
                <div class="h-0.5 w-16 md:w-28 bg-gray-200"></div>
                <div class="flex flex-col items-center gap-1.5">
                    <span class="w-8 h-8 rounded-full bg-gray-200 text-gray-500 font-semibold flex items-center justify-center">3</span>
                    <span class="text-gray-400">Konfirmasi &amp; Bayar</span>
                </div>
            </div>

            <!-- Grid 2 Kolom -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

                <!-- KIRI: RINGKASAN KERANJANG SEWA (DI LUAR FORM CHECKOUT AGAR TOMBOL HAPUS AMAN) -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <h2 class="font-bold text-gray-800">Ringkasan Keranjang Sewa</h2>

                        @if($items->isNotEmpty())
                            <form action="{{ route('penyewaan.keranjang.clear') }}" method="POST"
                                  onsubmit="return confirm('Kosongkan seluruh barang dari keranjang?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-xs font-medium text-red-600 hover:text-red-800 hover:underline transition">
                                    Kosongkan Keranjang
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="space-y-3">
                        @forelse($items as $item)
                            @php
                                $gambarUrl = null;
                                if (!empty($item->barang?->gambar)) {
                                    $gambarUrl = \Illuminate\Support\Str::startsWith($item->barang->gambar, ['http://', 'https://', '/'])
                                        ? $item->barang->gambar
                                        : asset('storage/' . ltrim($item->barang->gambar, '/'));
                                }
                            @endphp

                            <div class="flex items-center justify-between gap-3 p-3 bg-gray-50 rounded-xl border border-gray-200">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if($gambarUrl)
                                        <img src="{{ $gambarUrl }}" alt="{{ $item->barang->nama_barang ?? 'Barang' }}"
                                             class="w-14 h-12 object-cover rounded-lg shrink-0">
                                    @else
                                        <div class="w-14 h-12 rounded-lg bg-[#1E3A2F]/10 text-[#1E3A2F] text-xs font-bold flex items-center justify-center shrink-0">
                                            ALAT
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <h3 class="font-semibold text-sm text-gray-800 truncate">
                                            {{ $item->barang->nama_barang ?? 'Barang' }}
                                        </h3>
                                        <p class="text-xs text-gray-500">
                                            {{ $item->jumlah ?? 1 }} unit • {{ $item->jumlah_hari }} Hari ({{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M') }} - {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }})
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 shrink-0">
                                    <span class="font-bold text-sm text-gray-800">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>

                                    <!-- Tombol Batalkan / Hapus 1 Item -->
                                    <form action="{{ route('penyewaan.keranjang.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Batalkan pilihan barang ini dari keranjang?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Batalkan barang"
                                                class="px-2.5 py-1.5 rounded-lg border border-red-200 bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100 transition">
                                            ✕ Batal
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center space-y-3">
                                <p class="text-sm text-gray-500">Keranjang masih kosong.</p>
                                <a href="{{ route('penyewaan.index') }}"
                                   class="inline-block px-4 py-2 rounded-xl bg-[#2E5A44] text-white text-xs font-semibold hover:bg-[#1E3A2F] transition">
                                    + Pilih Alat Camping
                                </a>
                            </div>
                        @endforelse
                    </div>

                    <div class="pt-4 mt-5 border-t border-gray-100 flex items-center justify-between">
                        <span class="text-sm text-gray-600">Total Sementara</span>
                        <span class="text-lg font-bold text-[#1E3A2F]">
                            Rp {{ number_format($totalBiaya ?? 0, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- KANAN: FORM DATA IDENTITAS PENYEWA & SUBMIT CHECKOUT -->
                <form action="{{ route('penyewaan.checkout.process') }}" method="POST"
                      class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                    @csrf

                    <h2 class="font-bold text-gray-800 mb-2">Data Identitas Penyewa</h2>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nama Lengkap (Sesuai KTP/KTM)</label>
                        <input type="text" name="nama_penyewa" value="{{ old('nama_penyewa') }}" placeholder="Masukkan nama lengkap..." required
                               class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2E5A44]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nomor Whatsapp Aktif</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" required
                               class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2E5A44]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Kartu Jaminan</label>
                        <select name="kartu_jaminan" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:outline-none focus:border-[#2E5A44]">
                            <option value="KTP" {{ old('kartu_jaminan') === 'KTP' ? 'selected' : '' }}>KTP (Kartu Tanda Penduduk)</option>
                            <option value="KTM" {{ old('kartu_jaminan') === 'KTM' ? 'selected' : '' }}>KTM (Kartu Tanda Mahasiswa)</option>
                            <option value="SIM" {{ old('kartu_jaminan') === 'SIM' ? 'selected' : '' }}>SIM (Surat Izin Mengemudi)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Catatan Tambahan (Opsional)</label>
                        <textarea name="catatan" rows="3" placeholder="Misal: Diambil jam 4 sore..."
                                  class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2E5A44]">{{ old('catatan') }}</textarea>
                    </div>

                    <!-- Tombol Navigasi Bawah -->
                    <div class="flex items-center justify-between gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('penyewaan.index') }}"
                           class="px-4 py-2.5 rounded-xl bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition whitespace-nowrap">
                            ← Tambah / Ubah Barang
                        </a>

                        <button type="submit" {{ $items->isEmpty() ? 'disabled' : '' }}
                                class="px-5 py-2.5 rounded-xl bg-[#1E3A2F] text-white text-sm font-medium hover:bg-[#162b23] transition disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap">
                            Lanjut ke Pembayaran →
                        </button>
                    </div>
                </form>

            </div>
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
