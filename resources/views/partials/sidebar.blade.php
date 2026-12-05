<aside class="w-64 bg-[#1E3A2F] text-white min-h-screen flex flex-col px-4 py-6 shrink-0 select-none">
  <!-- Brand Header: Logo Gunung di Kiri + Teks Kemah.in -->
<div class="flex items-center gap-3 px-2 mb-8">
    <svg class="w-12 h-7 shrink-0" viewBox="0 0 130 60" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Gunung Kiri (landai ke kiri) -->
        <path d="M4 55 L32 23 L48 42" stroke="#94A3B8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
        <polygon points="32,23 20,38 26,35 32,42 38,35 44,38" fill="#FFFFFF" />

        <!-- Gunung Kanan (landai ke kanan) -->
        <path d="M80 42 L96 24 L126 55" stroke="#94A3B8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
        <polygon points="96,24 85,38 91,35 96,41 101,35 107,38" fill="#FFFFFF" />

        <!-- Gunung Tengah (paling tinggi) -->
        <path d="M36 55 L65 9 L94 55" stroke="#CBD5E1" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" />
        <polygon points="65,9 49,33 57,29 65,39 73,29 81,33" fill="#FFFFFF" />
    </svg>
    <span class="text-xl font-bold tracking-tight text-white">Kemah.in</span>
</div>

    <!-- Daftar Menu Navigasi -->
    <nav class="space-y-2 text-sm font-medium">
        <!-- Dashboard -->
        <a href="/dashboard"
           class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition {{ request()->is('dashboard*') ? 'bg-[#466353] text-white font-semibold' : 'text-gray-200/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- Peminjaman / Penyewaan (Aktif di /penyewaan, /penyewaan/keranjang, /penyewaan/checkout) -->
        <a href="/penyewaan"
           class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition {{ request()->is('penyewaan*') ? 'bg-[#466353] text-white font-semibold' : 'text-gray-200/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
            <span>Peminjaman</span>
        </a>

        <!-- Pengembalian -->
        <a href="/pengembalian"
           class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition {{ request()->is('pengembalian*') ? 'bg-[#466353] text-white font-semibold' : 'text-gray-200/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <span>Pengembalian</span>
        </a>

        <!-- Data Barang -->
        <a href="/data-barang"
           class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition {{ request()->is('data-barang*') ? 'bg-[#466353] text-white font-semibold' : 'text-gray-200/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2" />
            </svg>
            <span>Data Barang</span>
        </a>

        <!-- Pengguna -->
        <a href="/pengguna"
           class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition {{ request()->is('pengguna*') ? 'bg-[#466353] text-white font-semibold' : 'text-gray-200/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span>Pengguna</span>
        </a>

        <!-- Laporan -->
        <a href="/laporan"
           class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition {{ request()->is('laporan*') ? 'bg-[#466353] text-white font-semibold' : 'text-gray-200/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span>Laporan</span>
        </a>
    </nav>
</aside>
