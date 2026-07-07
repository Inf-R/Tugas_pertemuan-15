<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Exports\BukuExport;
use Maatwebsite\Excel\Facades\Excel;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data buku dari database (eager load kategori biar efisien)
        $bukus = Buku::with('kategori')->latest()->get();

        // Statistik untuk card
        $totalBuku = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();
        $bukuHabis = Buku::where('stok', 0)->count();

        $tahunList = Buku::select('tahun_terbit')->distinct()->orderByDesc('tahun_terbit')->pluck('tahun_terbit');

        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        // Return view dengan data
        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'tahunList',
            'kategoriList'
        ));
    }

    /**
     * Search and advanced filter for buku.
     */
    public function search(\Illuminate\Http\Request $request)
    {
        $query = Buku::with('kategori');

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('judul', 'like', "%{$kw}%")
                    ->orWhere('pengarang', 'like', "%{$kw}%")
                    ->orWhere('penerbit', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('kategori')) {
            // $request->kategori sekarang diasumsikan berisi ID kategori (dikirim dari dropdown)
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_terbit', $request->tahun);
        }

        if ($request->filled('ketersediaan')) {
            if ($request->ketersediaan === 'tersedia') {
                $query->where('stok', '>', 0);
            } elseif ($request->ketersediaan === 'habis') {
                $query->where('stok', 0);
            }
        }

        $bukus = $query->latest()->get();

        $totalBuku = $bukus->count();
        $bukuTersedia = $bukus->where('stok', '>', 0)->count();
        $bukuHabis = $bukus->where('stok', 0)->count();

        $tahunList = Buku::select('tahun_terbit')->distinct()->orderByDesc('tahun_terbit')->pluck('tahun_terbit');

        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        // $kategori dipakai untuk preselect dropdown (berisi ID)
        $kategori = $request->kategori ?? null;

        // $kategoriNama dipakai untuk ditampilkan di teks "Tidak ada data buku dengan kategori ..."
        $kategoriNama = $kategori ? optional(Kategori::find($kategori))->nama_kategori : null;

        $tahun = $request->tahun ?? null;
        $ketersediaan = $request->ketersediaan ?? null;
        $keyword = $request->keyword ?? null;

        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'tahunList',
            'kategoriList',
            'kategori',
            'kategoriNama',
            'tahun',
            'ketersediaan',
            'keyword'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('buku.create', compact('kategoriList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBukuRequest $request)
    {
        try {
            // Create buku baru dengan validated data
            Buku::create($request->validated());

            // Redirect dengan success message
            return redirect()->route('buku.index')
                ->with('success', 'Buku berhasil ditambahkan!');
        } catch (\Exception $e) {
            // Redirect dengan error message jika gagal
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan buku: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Find buku by ID, sekaligus load relasi kategori
        $buku = Buku::with('kategori')->findOrFail($id);

        // Return view detail buku
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('buku.edit', compact('buku', 'kategoriList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBukuRequest $request, string $id)
    {
        try {
            $buku = Buku::findOrFail($id);

            // Update buku dengan validated data
            $buku->update($request->validated());

            // Redirect dengan success message
            return redirect()->route('buku.show', $buku->id)
                ->with('success', 'Buku berhasil diupdate!');
        } catch (\Exception $e) {
            // Redirect dengan error message jika gagal
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengupdate buku: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $buku = Buku::findOrFail($id);
            $judulBuku = $buku->judul;

            // Delete buku
            $buku->delete();

            // Redirect dengan success message
            return redirect()->route('buku.index')
                ->with('success', "Buku '{$judulBuku}' berhasil dihapus!");
        } catch (\Exception $e) {
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return redirect()->route('buku.index')
                    ->with('error', 'Data buku tidak ditemukan atau sudah dihapus.');
            }

            // Redirect dengan error message jika gagal
            return redirect()->back()
                ->with('error', 'Gagal menghapus buku: ' . $e->getMessage());
        }
    }

    /**
     * Filter buku berdasarkan kategori.
     */
    public function filterKategori($kategoriId)
    {
        $bukus = Buku::with('kategori')->where('kategori_id', $kategoriId)->latest()->get();

        $totalBuku = $bukus->count();
        $bukuTersedia = $bukus->where('stok', '>', 0)->count();
        $bukuHabis = $bukus->where('stok', 0)->count();

        $kategori = Kategori::find($kategoriId);

        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'kategori'
        ));
    }

    /**
     * Delete multiple books at once.
     */
    public function bulkDelete(Request $request)
    {
        try {
            $ids = $request->input('buku_ids', []);

            // Validate that IDs array is not empty
            if (empty($ids)) {
                return redirect()->route('buku.index')
                    ->with('error', 'Pilih minimal satu buku untuk dihapus.');
            }

            // Cast IDs to integers and filter out invalid values
            $validIds = array_filter(array_map('intval', $ids), function($id) { 
                return $id > 0; 
            });
            
            if (empty($validIds)) {
                return redirect()->route('buku.index')
                    ->with('error', 'ID buku tidak valid.');
            }

            // Delete books with the specified IDs
            $deleted = Buku::whereIn('id', $validIds)->delete();

            // Redirect dengan success message
            return redirect()->route('buku.index')
                ->with('success', $deleted . ' buku berhasil dihapus!');
        } catch (\Exception $e) {
            // Redirect dengan error message jika gagal
            return redirect()->back()
                ->with('error', 'Gagal menghapus buku: ' . $e->getMessage());
        }
    }

    /**
     * Export books data to Excel (.xlsx) file.
     */
    public function exportExcel()
    {
        return Excel::download(new BukuExport, 'buku_' . date('Y-m-d_His') . '.xlsx');
    }

    /**
     * Export books data to CSV file.
     */
    public function export()
    {
        try {
            $bukus = Buku::with('kategori')->get();

            $filename = 'buku_' . date('Y-m-d_His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function () use ($bukus) {
                $file = fopen('php://output', 'w');

                // Add BOM for proper UTF-8 encoding in Excel
                fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

                // CSV Header
                fputcsv($file, [
                    'Kode Buku',
                    'Judul',
                    'Kategori',
                    'Pengarang',
                    'Penerbit',
                    'Tahun Terbit',
                    'ISBN',
                    'Harga',
                    'Stok',
                    'Bahasa',
                    'Deskripsi'
                ], ';');

                // CSV Data
                foreach ($bukus as $buku) {
                    fputcsv($file, [
                        $buku->kode_buku,
                        $buku->judul,
                        $buku->kategori->nama_kategori ?? '-',
                        $buku->pengarang,
                        $buku->penerbit,
                        $buku->tahun_terbit,
                        $buku->isbn,
                        number_format($buku->harga, 2, ',', '.'),
                        $buku->stok,
                        $buku->bahasa,
                        $buku->deskripsi,
                    ], ';');
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal export data: ' . $e->getMessage());
        }
    }
}