<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Transaksi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        //dd("test");
        $totalBuku = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();
        $bukuHabis = Buku::where('stok', 0)->count();

        $totalAnggota = Anggota::count();
        $anggotaAktif = Anggota::where('status', 'Aktif')->count();
        $anggotaNonaktif = Anggota::where('status', 'Nonaktif')->count();

        $bukuTerbaru = Buku::latest()->take(5)->get();
        $anggotaTerbaru = Anggota::latest()->take(5)->get();

        // Transaksi terlambat (Tugas 3)
        $transaksiTerlambat = Transaksi::with(['anggota', 'buku'])
            ->where('status', 'Dipinjam')
            ->whereDate('tanggal_kembali', '<', now())
            ->latest()
            ->get();
        $jumlahTerlambat = $transaksiTerlambat->count();

        // Statistik tambahan (Praktikum 2 - Enhanced Dashboard)
        $totalTransaksi = Transaksi::count();
        $dendaBulanIni = Transaksi::whereMonth('tanggal_dikembalikan', now()->month)
            ->whereYear('tanggal_dikembalikan', now()->year)
            ->sum('denda');

        // Data chart: transaksi (pinjam vs kembali) 6 bulan terakhir
        $chartBulan = collect(range(5, 0))->map(function ($i) {
            $date = now()->subMonths($i);
            return [
                'bulan' => $date->translatedFormat('M Y'),
                'pinjam' => Transaksi::whereMonth('tanggal_pinjam', $date->month)
                    ->whereYear('tanggal_pinjam', $date->year)->count(),
                'kembali' => Transaksi::whereMonth('tanggal_dikembalikan', $date->month)
                    ->whereYear('tanggal_dikembalikan', $date->year)->count(),
            ];
        });

        // Top 5 buku terpopuler (berdasarkan jumlah transaksi)
        $bukuPopuler = Buku::withCount('transaksis')
            ->orderByDesc('transaksis_count')
            ->take(5)
            ->get();

        // Top 5 anggota teraktif (berdasarkan jumlah transaksi)
        $anggotaTeraktif = Anggota::withCount('transaksis')
            ->orderByDesc('transaksis_count')
            ->take(5)
            ->get();

        // Top 10 buku terpopuler (untuk bar chart - Dashboard Charts Advanced)
        $bukuPopulerTop10 = Buku::withCount('transaksis')
            ->orderByDesc('transaksis_count')
            ->take(10)
            ->get();

        // Status transaksi (untuk donut chart - Dashboard Charts Advanced)
        // Dipecah 3 kategori: Dikembalikan, Dipinjam (tepat waktu), Terlambat
        $statusDikembalikan = Transaksi::where('status', 'Dikembalikan')->count();
        $statusDipinjamTepatWaktu = Transaksi::where('status', 'Dipinjam')
            ->whereDate('tanggal_kembali', '>=', now())
            ->count();
        $statusTerlambat = $jumlahTerlambat; // sudah dihitung di atas (status Dipinjam + lewat tanggal_kembali)

        // Transaksi terbaru (dipindah ke controller, sebelumnya query inline di view)
        $recentTransaksi = Transaksi::with(['anggota', 'buku'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'totalAnggota',
            'anggotaAktif',
            'anggotaNonaktif',
            'bukuTerbaru',
            'anggotaTerbaru',
            'transaksiTerlambat',
            'jumlahTerlambat',
            'totalTransaksi',
            'dendaBulanIni',
            'chartBulan',
            'bukuPopuler',
            'anggotaTeraktif',
            'recentTransaksi',
            'bukuPopulerTop10',
            'statusDikembalikan',
            'statusDipinjamTepatWaktu',
            'statusTerlambat'
        ));
    }
}