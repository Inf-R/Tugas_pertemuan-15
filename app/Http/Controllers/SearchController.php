<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Transaksi;

class SearchController extends Controller
{
    /**
     * Global search di 3 modul: Buku, Anggota, Transaksi.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('q');

        $results = [
            'buku' => collect(),
            'anggota' => collect(),
            'transaksi' => collect(),
        ];

        if ($keyword) {
            // Search Buku: judul, pengarang, penerbit, isbn, kode_buku
            $results['buku'] = Buku::with('kategori')
                ->where('judul', 'LIKE', "%{$keyword}%")
                ->orWhere('pengarang', 'LIKE', "%{$keyword}%")
                ->orWhere('penerbit', 'LIKE', "%{$keyword}%")
                ->orWhere('isbn', 'LIKE', "%{$keyword}%")
                ->orWhere('kode_buku', 'LIKE', "%{$keyword}%")
                ->get();

            // Search Anggota: nama, email, telepon, kode_anggota
            $results['anggota'] = Anggota::where('nama', 'LIKE', "%{$keyword}%")
                ->orWhere('email', 'LIKE', "%{$keyword}%")
                ->orWhere('telepon', 'LIKE', "%{$keyword}%")
                ->orWhere('kode_anggota', 'LIKE', "%{$keyword}%")
                ->get();

            // Search Transaksi: kode_transaksi, atau relasi anggota/buku
            $results['transaksi'] = Transaksi::with(['anggota', 'buku'])
                ->where('kode_transaksi', 'LIKE', "%{$keyword}%")
                ->orWhereHas('anggota', function ($q) use ($keyword) {
                    $q->where('nama', 'LIKE', "%{$keyword}%");
                })
                ->orWhereHas('buku', function ($q) use ($keyword) {
                    $q->where('judul', 'LIKE', "%{$keyword}%");
                })
                ->latest()
                ->get();
        }

        return view('search.index', compact('keyword', 'results'));
    }
}