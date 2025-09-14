<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Bagian Aksi (Tombol) dan Pencarian --}}
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-4">
                        <div class="flex items-center space-x-2 mb-4 sm:mb-0">
                            @if(in_array(auth()->user()->role, ['admin', 'staf_gudang']))
                                <a href="{{ route('products.create') }}"
                                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                    Tambah Produk
                                </a>
                            @endif

                            <a href="{{ route('products.export') }}"
                               class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Ekspor
                            </a>

                            @if(auth()->user()->role == 'admin')
                                <a href="{{ route('products.trash') }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-400">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    Tong Sampah
                                </a>
                            @endif
                        </div>

                        <form action="{{ route('products.index') }}" method="GET" class="w-full sm:w-auto">
                            <div class="flex">
                                <input type="text" name="search" placeholder="Cari kode atau nama..."
                                       class="form-input rounded-l-md w-full sm:w-64 border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                       value="{{ request('search') }}">
                                <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-r-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                                    Cari
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Tabel Produk --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                @php
                                    // Logika untuk membalik arah sort
                                    $nextSortDirection = $sortDirection == 'asc' ? 'desc' : 'asc';
                                @endphp
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        <a href="{{ route('products.index', ['search' => request('search'), 'sort_by' => 'nama_barang', 'sort_direction' => $sortBy == 'nama_barang' ? $nextSortDirection : 'asc']) }}">
                                            Nama Barang
                                            @if($sortBy == 'nama_barang')<span>{{ $sortDirection == 'asc' ? '▲' : '▼' }}</span>@endif
                                        </a>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        <a href="{{ route('products.index', ['search' => request('search'), 'sort_by' => 'jumlah', 'sort_direction' => $sortBy == 'jumlah' ? $nextSortDirection : 'asc']) }}">
                                            Jumlah
                                            @if($sortBy == 'jumlah')<span>{{ $sortDirection == 'asc' ? '▲' : '▼' }}</span>@endif
                                        </a>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        <a href="{{ route('products.index', ['search' => request('search'), 'sort_by' => 'harga', 'sort_direction' => $sortBy == 'harga' ? $nextSortDirection : 'asc']) }}">
                                            Harga
                                            @if($sortBy == 'harga')<span>{{ $sortDirection == 'asc' ? '▲' : '▼' }}</span>@endif
                                        </a>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($products as $key => $product)
                                    <tr>
                                        {{-- Menggunakan pagination key untuk nomor urut --}}
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $products->firstItem() + $key }}</td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $product->kode_barang }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $product->nama_barang }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $product->jumlah }} {{ $product->satuan }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 text-sm font-medium">
                                            @if(in_array(auth()->user()->role, ['admin', 'staf_gudang']))
                                                <a href="{{ route('products.edit', $product->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                            @endif
                                            @if(auth()->user()->role == 'admin')
                                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 ml-4">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-sm text-gray-500 text-center">
                                            Tidak ada data produk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>