<?php

namespace App\Exports;

use App\Models\Buku;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BukuExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Buku::with('kategori')->get();
    }

    public function headings(): array
    {
        return [
            'Kode Buku', 'Judul', 'Kategori', 'Pengarang', 'Penerbit',
            'Tahun Terbit', 'ISBN', 'Harga', 'Stok', 'Bahasa', 'Deskripsi',
        ];
    }

    /**
     * Map setiap baris Buku ke array kolom, termasuk nama kategori dari relasi.
     */
    public function map($buku): array
    {
        return [
            $buku->kode_buku,
            $buku->judul,
            $buku->kategori->nama_kategori ?? '-',
            $buku->pengarang,
            $buku->penerbit,
            $buku->tahun_terbit,
            $buku->isbn,
            $buku->harga,
            $buku->stok,
            $buku->bahasa,
            $buku->deskripsi,
        ];
    }
}