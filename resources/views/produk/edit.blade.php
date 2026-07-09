<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight tracking-wide">
            {{ __('Ubah Detail Koleksi Busana') }} 📝
        </h2>
    </x-slot>

    <div class="py-12 bg-[#fcf9f9]">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-8 border border-[#EFEBE9]">
                
                <div class="mb-6 pb-4 border-b border-gray-100">
                    <h3 class="text-lg font-serif font-bold text-[#4A3B32]">Perbarui Data: {{ $produk->nama_produk }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Lakukan penyesuaian jika ada perubahan harga retail atau restock jumlah pakaian.</p>
                </div>

                <form action="{{ route('produk.update', $produk->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label for="nama_produk" class="block text-xs font-semibold text-[#4A3B32] uppercase tracking-wider mb-2">Nama Koleksi Pakaian <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" 
                            class="w-full rounded-xl border-gray-200 focus:border-[#8C6D58] focus:ring focus:ring-[#8C6D58]/20 transition text-sm py-2.5">
                        @error('nama_produk')
                            <p class="text-xs text-rose-500 mt-1.5 font-medium">⚠️ {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                        <div>
                            <label for="harga" class="block text-xs font-semibold text-[#4A3B32] uppercase tracking-wider mb-2">Harga Retail (Rp) <span class="text-rose-500">*</span></label>
                            <input type="number" name="harga" id="harga" value="{{ old('harga', $produk->harga) }}" 
                                class="w-full rounded-xl border-gray-200 focus:border-[#8C6D58] focus:ring focus:ring-[#8C6D58]/20 transition text-sm py-2.5">
                            @error('harga')
                                <p class="text-xs text-rose-500 mt-1.5 font-medium">⚠️ {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="stok" class="block text-xs font-semibold text-[#4A3B32] uppercase tracking-wider mb-2">Jumlah Stok Gudang <span class="text-rose-500">*</span></label>
                            <input type="number" name="stok" id="stok" value="{{ old('stok', $produk->stok) }}" 
                                class="w-full rounded-xl border-gray-200 focus:border-[#8C6D58] focus:ring focus:ring-[#8C6D58]/20 transition text-sm py-2.5">
                            @error('stok')
                                <p class="text-xs text-rose-500 mt-1.5 font-medium">⚠️ {{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="deskripsi" class="block text-xs font-semibold text-[#4A3B32] uppercase tracking-wider mb-2">Deskripsi Detail Busana</label>
                        <textarea name="deskripsi" id="deskripsi" rows="4" 
                            class="w-full rounded-xl border-gray-200 focus:border-[#8C6D58] focus:ring focus:ring-[#8C6D58]/20 transition text-sm">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('produk.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-700 px-4 py-2 transition">
                            Batal
                        </a>
                        <button type="submit" class="bg-[#8C6D58] hover:bg-[#4A3B32] text-white font-semibold py-2.5 px-6 rounded-xl text-sm transition duration-300 shadow-sm">
                            Perbarui Data
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>