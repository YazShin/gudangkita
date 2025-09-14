<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil input dari request
        $search = $request->input('search');
        $sortBy = $request->input('sort_by', 'created_at'); // Default sort by tanggal dibuat
        $sortDirection = $request->input('sort_direction', 'desc'); // Default sort descending

        // 2. Validasi kolom yang boleh di-sort untuk keamanan
        $allowedSortBy = ['nama_barang', 'jumlah', 'harga', 'created_at'];
        if (!in_array($sortBy, $allowedSortBy)) {
            $sortBy = 'created_at';
        }

        // 3. Buat query
        $products = Product::when($search, function ($query, $search) {
                                return $query->where('nama_barang', 'like', "%{$search}%")
                                             ->orWhere('kode_barang', 'like', "%{$search}%");
                            })
                            ->orderBy($sortBy, $sortDirection) // Gunakan orderBy dinamis
                            ->paginate(10);
        
        // 4. Kirim semua parameter ke pagination links
        $products->appends([
            'search' => $search,
            'sort_by' => $sortBy,
            'sort_direction' => $sortDirection
        ]);

        // 5. Kirim data ke view
        return view('products.index', compact('products', 'sortBy', 'sortDirection'));
    }

    public function export()
    {
        return Excel::download(new ProductsExport, 'daftar-produk.xlsx');
    }
    public function create()
    {
        return view('products.create');
    }

    public function trash()
{
    // Hanya ambil produk yang sudah di-soft delete
    $products = Product::onlyTrashed()->latest()->paginate(10);
    return view('products.trash', compact('products'));
}

public function restore($id)
{
    // Cari produk di tong sampah, lalu pulihkan
    $product = Product::onlyTrashed()->findOrFail($id);
    $product->restore();

    return redirect()->route('products.trash')->with('success', 'Produk berhasil dipulihkan.');
}

public function forceDelete($id)
{
    // Cari produk di tong sampah, lalu hapus permanen
    $product = Product::onlyTrashed()->findOrFail($id);
    $product->forceDelete();

    return redirect()->route('products.trash')->with('success', 'Produk berhasil dihapus permanen.');
}

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:products|string|max:50',
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|integer|min:0',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
                        ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|integer|min:0',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
                        ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                        ->with('success', 'Produk berhasil dihapus.');
    }
}