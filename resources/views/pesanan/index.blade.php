<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif font-bold text-2xl text-[#7A1A1A] leading-tight">
            {{ __('Manajemen Pesanan Pelanggan 🛒') }}
        </h2>
    </x-slot>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-amber-100/50">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div>
                <h3 class="text-xl font-serif font-bold text-amber-950">Daftar Transaksi Masuk</h3>
                <p class="text-xs text-gray-400">Pantau status pembayaran dan pengiriman baju pelanggan</p>
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl border border-amber-100/40">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F7F4EB] text-amber-950 uppercase text-xs font-bold tracking-wider">
                        <th class="py-4 px-6 border-b border-amber-100">ID Nota</th>
                        <th class="py-4 px-6 border-b border-amber-100">Pelanggan</th>
                        <th class="py-4 px-6 border-b border-amber-100">Item Produk</th>
                        <th class="py-4 px-6 border-b border-amber-100">Total Harga</th>
                        <th class="py-4 px-6 border-b border-amber-100">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-amber-50">
                    <tr class="hover:bg-amber-50/30 transition">
                        <td class="py-4 px-6 font-mono font-bold text-gray-600">#INV-2026-001</td>
                        <td class="py-4 px-6 font-medium text-amber-950">Siti Rahma</td>
                        <td class="py-4 px-6 text-gray-600">1x Dress (Burgandy)</td>
                        <td class="py-4 px-6 font-semibold text-amber-950">Rp 100.000</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center text-xs bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full font-semibold border border-amber-200">
                                ⏳ Diproses
                            </span>
                        </td>
                    </tr>
                    <tr class="hover:bg-amber-50/30 transition">
                        <td class="py-4 px-6 font-mono font-bold text-gray-600">#INV-2026-002</td>
                        <td class="py-4 px-6 font-medium text-amber-950">Budi Santoso</td>
                        <td class="py-4 px-6 text-gray-600">2x Jeans (Black)</td>
                        <td class="py-4 px-6 font-semibold text-amber-950">Rp 170.000</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center text-xs bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full font-semibold border border-emerald-200">
                                ✓ Selesai
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>