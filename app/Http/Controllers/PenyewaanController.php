<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Keranjang;
use App\Models\Penyewaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PenyewaanController extends Controller
{
    /**
     * Langkah 1: Halaman Pilih Barang
     */
    public function index()
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('penyewaan.index', compact('barangs'));
    }

    /**
     * Simpan barang terpilih ke tabel keranjangs
     */
    public function storeKeranjang(Request $request)
    {
        $validated =$request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'nullable|integer|min:1',
            'jumlah_hari' => 'nullable|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $barang = Barang::findOrFail($validated['barang_id']);
        $jumlah = max(1, (int) ($validated['jumlah'] ?? 1));

        if ($barang->stok <$jumlah) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah' => "Stok {$barang->nama_barang} tidak mencukupi (tersisa {$barang->stok}).",
                ]);
        }

        $tglPinjam = Carbon::parse($validated['tanggal_pinjam'])->startOfDay();$tglKembali = Carbon::parse($validated['tanggal_kembali'])->startOfDay();$hariDariTanggal = max(1, $tglPinjam->diffInDays($tglKembali));
        $jumlahHari = !empty($validated['jumlah_hari'])
            ? max(1, (int) $validated['jumlah_hari'])
            : $hariDariTanggal;

        $subtotal =$barang->harga_sewa * $jumlah * $jumlahHari;

        Keranjang::create([
            'barang_id' => $barang->id,
            'jumlah' => $jumlah,
            'jumlah_hari' => $jumlahHari,
            'tanggal_pinjam' => $tglPinjam->toDateString(),
            'tanggal_kembali' => $tglKembali->toDateString(),
            'subtotal' => $subtotal,
        ]);

        return redirect()
            ->route('penyewaan.keranjang')
            ->with('success', 'Barang berhasil ditambahkan ke keranjang.');
    }

    /**
     * Langkah 2: Halaman Keranjang & Data Peminjam
     */
    public function keranjang()
    {
        $items = Keranjang::with('barang')->latest()->get();
        $totalBiaya =$items->sum('subtotal');

        return view('penyewaan.keranjang', compact('items', 'totalBiaya'));
    }

    /**
     * Hapus satu item dari keranjang
     */
    public function destroyKeranjang($id)
    {
        $item = Keranjang::findOrFail($id);$item->delete();

        return redirect()
            ->route('penyewaan.keranjang')
            ->with('success', 'Item dihapus dari keranjang.');
    }

    /**
     * Kosongkan seluruh isi keranjang
     */
    public function clearKeranjang()
    {
        Keranjang::query()->delete();

        return redirect()
            ->route('penyewaan.keranjang')
            ->with('success', 'Keranjang berhasil dikosongkan.');
    }

    /**
     * Proses data identitas & simpan transaksi ke tabel penyewaans
     */
    public function processCheckout(Request $request)
    {
        $validated =$request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'no_hp' => 'required|string|max:30',
            'kartu_jaminan' => 'nullable|string|max:50',
            'catatan' => 'nullable|string',
            'metode_pembayaran' => 'nullable|string|max:50',
        ]);

        $items = Keranjang::with('barang')->get();

        if ($items->isEmpty()) {
            return redirect()
                ->route('penyewaan.index')
                ->withErrors([
                    'keranjang' => 'Keranjang masih kosong, pilih barang terlebih dahulu.',
                ]);
        }

        try {
            $penyewaan = DB::transaction(function () use ($validated,$items) {
                foreach ($items as$item) {
                    $barang = Barang::lockForUpdate()->find($item->barang_id);

                    if (!$barang || $barang->stok <$item->jumlah) {
                        throw new \RuntimeException(
                            'Stok ' . ($barang->nama_barang ?? 'barang') . ' tidak cukup untuk diproses.'
                        );
                    }

                    $barang->decrement('stok',$item->jumlah);
                }

                $totalHarga = $items->sum('subtotal');$tanggalPinjam = $items->min('tanggal_pinjam');$tanggalKembali = $items->max('tanggal_kembali');$jumlahHari = (int) ($items->max('jumlah_hari') ?: 1);$kodeBooking = 'KMH-' . strtoupper(Str::random(6));
                $jaminan = !empty($validated['kartu_jaminan']) ?$validated['kartu_jaminan'] : 'KTP';
                $metodePembayaran = !empty($validated['metode_pembayaran'])
                    ? $validated['metode_pembayaran']
                    : 'Belum Dipilih';

                $record = Penyewaan::create([
                    'barang_id' => $items->first()->barang_id,
                    'kode_booking' => $kodeBooking,
                    'nama_penyewa' => $validated['nama_penyewa'],
                    'no_hp' => $validated['no_hp'],
                    'jaminan' => $jaminan,
                    'kartu_jaminan' => $jaminan,
                    'catatan' => $validated['catatan'] ?? null,
                    'tanggal_pinjam' => $tanggalPinjam,
                    'tanggal_kembali' => $tanggalKembali,
                    'jumlah_hari' => $jumlahHari,
                    'metode_pembayaran' => $metodePembayaran,
                    'total_harga' => $totalHarga,
                    'status' => 'menunggu_pembayaran',
                ]);

                Keranjang::query()->delete();

                return $record;
            });
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('penyewaan.keranjang')
                ->withErrors(['stok' => $e->getMessage()]);
        }

        return redirect()
            ->route('penyewaan.pembayaran', $penyewaan->id)
            ->with(
                'success',
                "Transaksi penyewaan berhasil dibuat dengan kode {$penyewaan->kode_booking}."
            );
    }

    /**
     * Langkah 3: Halaman Konfirmasi & Pembayaran
     */
    public function pembayaran(Penyewaan $penyewaan)
    {
        return view('penyewaan.pembayaran', compact('penyewaan'));
    }

    /**
     * Konfirmasi metode pembayaran & tampilkan struk transaksi
     */
    public function konfirmasiPembayaran(Request $request, Penyewaan$penyewaan)
    {
        $validated =$request->validate([
            'metode_pembayaran' => 'required|string|max:50',
        ]);

        $penyewaan->update([
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status' => 'menunggu_verifikasi',
        ]);

        return redirect()
            ->route('penyewaan.pembayaran', $penyewaan->id)
            ->with(
                'success',
                "Pembayaran dikonfirmasi dengan metode {$validated['metode_pembayaran']}. Struk transaksi siap ditampilkan."
            );
    }
}
