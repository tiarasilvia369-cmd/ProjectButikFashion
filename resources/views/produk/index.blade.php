<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight tracking-wide">
            {{ __('Katalog & Manajemen Produk Butik') }} ✨
        </h2>
    </x-slot>

    <div class="py-12 bg-[#fcf9f9]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6 border border-[#EFEBE9] text-gray-900">
                
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 pb-4 border-b border-gray-100">
                    <div>
                        <h3 class="text-xl font-serif font-bold text-[#4A3B32]">Daftar Koleksi Busana</h3>
                        <p class="text-xs text-gray-400 mt-1 tracking-wide">Total produk pakaian yang saat ini aktif dipajang di katalog toko</p>
                    </div>
                    <a href="{{ route('produk.create') }}" class="bg-[#8C6D58] hover:bg-[#4A3B32] text-white font-semibold py-2.5 px-5 rounded-xl text-sm transition duration-300 shadow-sm flex items-center gap-1.5">
                        <span>+</span> Tambah Koleksi Baru
                    </a>
                </div>

                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 shadow-sm animate-fade-in">
                        <span>✨</span> {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto rounded-xl border border-gray-100 shadow-sm">
                    <table class="min-w-full divide-y divide-gray-100 bg-white">
                        <thead class="bg-[#FDF6F0]">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-[#4A3B32] uppercase tracking-widest">No</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-[#4A3B32] uppercase tracking-widest">Koleksi Pakaian</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-[#4A3B32] uppercase tracking-widest">Harga Retail</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-[#4A3B32] uppercase tracking-widest">Ketersediaan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-[#4A3B32] uppercase tracking-widest">Deskripsi Detail</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-[#4A3B32] uppercase tracking-widest">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse($produks as $index => $item)
                                <tr class="hover:bg-[#fcf9f9]/50 transition duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-400 font-medium">{{ $index + 1 }}</td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-serif font-bold text-[#4A3B32] text-base">{{ $item->nama_produk }}</div>
                                        <span class="text-[10px] text-gray-400 bg-gray-100 px-2 py-0.5 rounded uppercase tracking-wider">Clothing Item</span>
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-semibold text-gray-800">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($item->stok > 10)
                                            <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full text-xs font-medium">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Ready ({{ $item->stok }} pcs)
                                            </span>
                                        @elseif($item->stok > 0)
                                            <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full text-xs font-medium">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Menipis ({{ $item->stok }} pcs)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 bg-rose-50 text-rose-700 px-2.5 py-1 rounded-full text-xs font-medium">
                                                <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Habis
                                            </span>
                                        @endif
                                    </td>
                                    
                                    <td class="px-6 py-4 text-gray-500 max-w-xs truncate font-light">
                                        {{ $item->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center items-center space-x-3">
                                            <a href="{{ route('produk.edit', $item->id) }}" class="text-amber-600 hover:text-amber-800 bg-amber-50 hover:bg-amber-100 py-1.5 px-3.5 rounded-xl transition duration-200">
                                                Ubah
                                            </a>
                                            
                                            <form action="{{ route('produk.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus koleksi busana ini dari katalog?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 py-1.5 px-3.5 rounded-xl transition duration-200">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-400 font-light">
                                        <div class="text-3xl mb-2">🧥</div>
                                        Belum ada koleksi pakaian terpajang. Silakan tambahkan produk baru!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>