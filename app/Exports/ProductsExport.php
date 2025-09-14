<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // Import ini
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // Import ini

class ProductsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Pilih hanya kolom yang ingin diekspor
        return Product::select('kode_barang', 'nama_barang', 'jumlah', 'satuan', 'harga')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        // Tentukan nama header untuk setiap kolom
        return [
            'Kode Barang',
            'Nama Barang',
            'Jumlah',
            'Satuan',
            'Harga',
        ];
    }
}