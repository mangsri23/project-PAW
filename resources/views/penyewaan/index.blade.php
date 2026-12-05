<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Alat Camping - Kemah.in</title>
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
                <h1 class="text-2xl font-bold text-gray-900">Peminjaman Alat Camping</h1>
                <p class="text-sm text-gray-500 mt-1">Pilih barang yang ingin disewa dan atur durasi peminjaman</p>
            </div>

            <!-- Stepper 3 Langkah -->
            <div class="flex items-center justify-center gap-3 md:gap-6 mb-8 text-xs md:text-sm">
                <div class="flex flex-col items-center gap-1.5">
                    <span class="w-8 h-8 rounded-full bg-[#2E5A44] text-white font-bold flex items-center justify-center">1</span>
                    <span class="font-semibold text-gray-800">Pilih Barang</span>
                </div>
                <div class="h-0.5 w-16 md:w-28 bg-[#2E5A44]"></div>
                <div class="flex flex-col items-center gap-1.5">
                    <span class="w-8 h-8 rounded-full bg-gray-200 text-gray-500 font-semibold flex items-center justify-center">2</span>
                    <span class="text-gray-400">Data &amp; Keranjang</span>
                </div>
                <div class="h-0.5 w-16 md:w-28 bg-gray-200"></div>
                <div class="flex flex-col items-center gap-1.5">
                    <span class="w-8 h-8 rounded-full bg-gray-200 text-gray-500 font-semibold flex items-center justify-center">3</span>
                    <span class="text-gray-400">Konfirmasi &amp; Bayar</span>
                </div>
            </div>

            @php
                $barangAwal = $barangs->first();
            @endphp

            <!-- Grid 2 Kolom -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

                <!-- KIRI: DAFTAR BARANG -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="font-bold text-gray-800 mb-4">Daftar Barang</h2>

                    <div class="relative mb-4">
                        <input type="text" id="searchInput" onkeyup="cariBarang()" placeholder="🔍 Cari barang..."
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2E5A44]">
                    </div>

                    <div class="space-y-3" id="daftarBarang">
                        @forelse($barangs as $item)
                            <div onclick="pilihBarang({{ $item->id }}, '{{ addslashes($item->nama_barang) }}', {{ $item->harga_sewa }}, '{{ $item->gambar }}')"
                                 class="item-barang cursor-pointer flex items-center justify-between p-3 rounded-xl border border-gray-200 hover:border-[#2E5A44] hover:bg-green-50/30 transition">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item->gambar }}" alt="{{ $item->nama_barang }}" class="w-14 h-12 object-cover rounded-lg">
                                    <div>
                                        <h3 class="nama-barang font-semibold text-sm text-gray-800">{{ $item->nama_barang }}</h3>
                                        <p class="text-xs text-gray-500">Rp {{ number_format($item->harga_sewa, 0, ',', '.') }} / hari</p>
                                    </div>
                                </div>
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full whitespace-nowrap">
                                    Stok: {{ $item->stok }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 py-4 text-center">Belum ada data barang di database.</p>
                        @endforelse
                    </div>
                </div>

                <!-- KANAN: DETAIL PEMINJAMAN -->
                <form action="{{ route('penyewaan.keranjang.store') }}" method="POST"
                      class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    @csrf
                    <input type="hidden" name="barang_id" id="inputBarangId" value="{{ old('barang_id', $barangAwal?->id) }}">
                    <input type="hidden" name="jumlah" value="1">

                    <div>
                        <h2 class="font-bold text-gray-800 mb-4">Detail Peminjaman</h2>
                        <p class="text-xs text-gray-500 mb-2">Barang Dipilih:</p>

                        <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl border border-gray-200 mb-6">
                            <img id="detailGambar"
                                 src="{{ $barangAwal?->gambar ?? 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=200&q=80' }}"
                                 alt="Barang Dipilih"
                                 class="w-20 h-16 object-cover rounded-lg">
                            <div>
                                <h3 id="detailNama" class="font-bold text-gray-800">{{ $barangAwal?->nama_barang ?? 'Tenda Dome 4P' }}</h3>
                                <p id="detailHarga" class="text-sm text-gray-600">
                                    Rp {{ number_format($barangAwal?->harga_sewa ?? 50000, 0, ',', '.') }} / hari
                                </p>
                            </div>
                        </div>

                        <div class="space-y-4 text-sm">
                            <div class="flex items-center justify-between">
                                <label class="font-medium text-gray-700">Jumlah Hari</label>
                                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                                    <button type="button" onclick="ubahHari(-1)" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 font-bold">-</button>
                                    <input type="text" name="jumlah_hari" id="jumlahHari" value="{{ old('jumlah_hari', 1) }}" readonly class="w-12 text-center font-semibold focus:outline-none">
                                    <button type="button" onclick="ubahHari(1)" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 font-bold">+</button>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <label class="font-medium text-gray-700">Tanggal Pinjam</label>
                                <input type="date" name="tanggal_pinjam" id="tanggalPinjam" value="{{ old('tanggal_pinjam') }}" onchange="hitungHariDariTanggal()" required
                                       class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 focus:outline-none focus:border-[#2E5A44]">
                            </div>

                            <div class="flex items-center justify-between">
                                <label class="font-medium text-gray-700">Tanggal Kembali</label>
                                <input type="date" name="tanggal_kembali" id="tanggalKembali" value="{{ old('tanggal_kembali') }}" onchange="hitungHariDariTanggal()" required
                                       class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 focus:outline-none focus:border-[#2E5A44]">
                            </div>

                            <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                                <span class="font-medium text-gray-600">Estimasi Total:</span>
                                <span id="totalBiaya" class="text-lg font-bold text-[#1E3A2F]">
                                    Rp {{ number_format($barangAwal?->harga_sewa ?? 50000, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-5 mt-6 border-t border-gray-100">
                        <a href="{{ route('penyewaan.keranjang') }}"
                           class="px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition whitespace-nowrap">
                            ← Keranjang
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-[#1E3A2F] text-white text-sm font-medium hover:bg-[#162b23] transition whitespace-nowrap">
                            Simpan ke Keranjang →
                        </button>
                    </div>
                </form>

            </div>
        </main>
    </div>

    <script>
        let hargaPerHari = {{ $barangAwal?->harga_sewa ?? 50000 }};

        function toggleSidebar() {
            const sidebar = document.querySelector('aside');
            if (sidebar) sidebar.classList.toggle('hidden');
        }

        function pilihBarang(id, nama, harga, gambar) {
            document.getElementById('inputBarangId').value = id;
            document.getElementById('detailNama').innerText = nama;
            document.getElementById('detailHarga').innerText = 'Rp ' + harga.toLocaleString('id-ID') + ' / hari';
            document.getElementById('detailGambar').src = gambar;
            hargaPerHari = harga;
            hitungTotal();
        }

        function ubahHari(perubahan) {
            const inputHari = document.getElementById('jumlahHari');
            const hariSekarang = parseInt(inputHari.value) || 1;
            if (hariSekarang + perubahan >= 1) {
                inputHari.value = hariSekarang + perubahan;
                hitungTotal();
            }
        }

        function hitungHariDariTanggal() {
            const pinjam = document.getElementById('tanggalPinjam').value;
            const kembali = document.getElementById('tanggalKembali').value;
            if (pinjam && kembali) {
                const tgl1 = new Date(pinjam);
                const tgl2 = new Date(kembali);
                const selisih = Math.ceil((tgl2 - tgl1) / (1000 * 60 * 60 * 24));
                document.getElementById('jumlahHari').value = selisih > 0 ? selisih : 1;
                hitungTotal();
            }
        }

        function hitungTotal() {
            const hari = parseInt(document.getElementById('jumlahHari').value) || 1;
            const total = hargaPerHari * hari;
            document.getElementById('totalBiaya').innerText = 'Rp ' + total.toLocaleString('id-ID');
        }

        function cariBarang() {
            const keyword = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.item-barang').forEach(item => {
                const nama = item.querySelector('.nama-barang').innerText.toLowerCase();
                item.style.display = nama.includes(keyword) ? 'flex' : 'none';
            });
        }
    </script>
</body>
</html>
