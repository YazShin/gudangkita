<x-app-layout>
    <div class="px-6 py-8">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-gray-600">Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong> 👋</p>

        {{-- Notifikasi error --}}
        @if(session('error'))
            <div class="mt-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        {{-- Statistik --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
            @if(isset($stats['total_products']))
                <div class="bg-white shadow rounded-lg p-6 flex items-center">
                    <div class="p-3 bg-indigo-100 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Total Produk</h3>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_products'] }}</p>
                    </div>
                </div>
            @endif

            @if(isset($stats['total_users']))
                <div class="bg-white shadow rounded-lg p-6 flex items-center">
                    <div class="p-3 bg-green-100 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4H2v16h5m10-4a4 4 0 01-8 0m8 0a4 4 0 01-8 0"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Total Pengguna</h3>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_users'] }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Tabel stok menipis --}}
        @if(!empty($lowStockProducts) && $lowStockProducts->count() > 0)
            <div class="mt-8 bg-white shadow rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-red-600 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5 19h14l-7-14-7 14z" />
                        </svg>
                        Peringatan: Stok Produk Menipis
                    </h3>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Kode</th>
                                    <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Nama Barang</th>
                                    <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Sisa Stok</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($lowStockProducts as $product)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $product->kode_barang }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $product->nama_barang }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap font-bold text-red-600">
                                            {{ $product->jumlah }} {{ $product->satuan }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
