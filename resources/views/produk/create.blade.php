<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif font-bold text-2xl text-[#7A1A1A] leading-tight">Tambah Koleksi Busana Baru 👗</h2>
    </x-slot>

    <div class="max-w-2xl bg-white rounded-2xl p-6 shadow-sm border border-amber-100">
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
                <strong>Format salah!</strong> Silakan periksa kembali inputan Anda.
            </div>
        @endif

        <form action="{{ route('produk.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Koleksi Pakaian</label>
                <input type="text" name="nama_produk" class="w-full mt-1 p-2.5 border border-gray-300 rounded-xl" required>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Harga Retail (Rp)</label>
                    <input type="number" name="harga" class="w-full mt-1 p-2.5 border border-gray-300 rounded-xl" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Jumlah Stok (Pcs)</label>
                    <input type="number" name="stok" class="w-full mt-1 p-2.5 border border-gray-300 rounded-xl" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Deskripsi Detail</label>
                <textarea name="deskripsi" rows="3" class="w-full mt-1 p-2.5 border border-gray-300 rounded-xl"></textarea>
            </div>

            <button type="submit" class="w-full bg-[#7A1A1A] text-white py-3 rounded-xl font-semibold hover:bg-[#611414] transition">
                Simpan Koleksi ke Katalog
            </button>
        </form>
    </div>
</x-app-layout>