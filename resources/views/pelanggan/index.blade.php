<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif font-bold text-2xl text-[#7A1A1A] leading-tight">
            {{ __('Data Pelanggan Eksklusif 👥') }}
        </h2>
    </x-slot>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-amber-100/50">
        <div class="mb-6">
            <h3 class="text-xl font-serif font-bold text-amber-950">Daftar Member Butik</h3>
            <p class="text-xs text-gray-400">Daftar pelanggan tetap yang terdaftar dalam sistem loyalitas toko</p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-amber-100/40">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F7F4EB] text-amber-950 uppercase text-xs font-bold tracking-wider">
                        <th class="py-4 px-6 border-b border-amber-100">Nama Lengkap</th>
                        <th class="py-4 px-6 border-b border-amber-100">Kontak WhatsApp</th>
                        <th class="py-4 px-6 border-b border-amber-100">Alamat Rumah</th>
                        <th class="py-4 px-6 border-b border-amber-100">Kategori Member</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-amber-50">
                    <tr class="hover:bg-amber-50/30 transition">
                        <td class="py-4 px-6 font-medium text-amber-950">Siti Rahma</td>
                        <td class="py-4 px-6 text-gray-600">0812-3456-7890</td>
                        <td class="py-4 px-6 text-gray-500">Jl. Anggrek No. 12, Jakarta</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center text-xs bg-purple-50 text-purple-700 px-2.5 py-1 rounded-full font-semibold border border-purple-200">
                                💎 VIP Member
                            </span>
                        </td>
                    </tr>
                    <tr class="hover:bg-amber-50/30 transition">
                        <td class="py-4 px-6 font-medium text-amber-950">Budi Santoso</td>
                        <td class="py-4 px-6 text-gray-600">0857-9876-5432</td>
                        <td class="py-4 px-6 text-gray-500">Jl. Mangga Dua Gg. 5, Surabaya</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full font-semibold border border-blue-200">
                                🌟 Reguler
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>