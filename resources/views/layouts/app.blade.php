<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-[#FDFBF7] flex">
        
        <aside class="w-64 bg-[#7A1A1A] text-white flex flex-col justify-between hidden md:flex min-h-screen sticky top-0 shadow-xl">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-8 pb-4 border-b border-red-900">
                    <x-application-logo class="block h-9 w-auto fill-current text-amber-200" />
                    <span class="text-xl font-serif font-bold tracking-wide text-[#FDFBF7]">Butik Fashion</span>
                </div>

                <nav class="space-y-2">
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('dashboard') ? 'bg-[#912323] text-white font-semibold shadow-md' : 'text-red-200 hover:bg-[#8C2020] hover:text-white' }}">
                        <span class="text-lg">📊</span>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="{{ route('produk.index') }}" 
                       class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('produk.index') ? 'bg-[#912323] text-white font-semibold shadow-md' : 'text-red-200 hover:bg-[#8C2020] hover:text-white' }}">
                        <span class="text-lg">👗</span>
                        <span>Produk / Katalog</span>
                    </a>
                    
                    <a href="{{ route('pesanan.index') }}" 
   class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('pesanan.index') ? 'bg-[#912323] text-white font-semibold shadow-md' : 'text-red-200 hover:bg-[#8C2020] hover:text-white' }}">
    <span class="text-lg">🛒</span>
    <span>Pesanan</span>
</a>

<a href="{{ route('pelanggan.index') }}" 
   class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('pelanggan.index') ? 'bg-[#912323] text-white font-semibold shadow-md' : 'text-red-200 hover:bg-[#8C2020] hover:text-white' }}">
    <span class="text-lg">👥</span>
    <span>Pelanggan</span>
</a>
                </nav>
            </div>

            <div class="p-4 border-t border-red-900 bg-[#691414]">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-amber-100">👤 {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs bg-red-900 text-red-200 px-3 py-1.5 rounded-lg hover:bg-red-950 hover:text-white transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            @if (isset($header))
                <header class="bg-[#F7F4EB] shadow-sm border-b border-amber-100">
                    <div class="max-w-7xl mx-auto py-5 px-6 sm:px-6 lg:px-8 flex justify-between items-center">
                        <div class="text-[#7A1A1A]">
                            {{ $header }}
                        </div>
                        <div class="text-sm text-amber-900 font-medium md:block hidden bg-amber-100/60 px-3 py-1 rounded-full">
                            Selamat Datang, <span class="font-bold text-[#7A1A1A]">{{ Auth::user()->name }}</span>!
                        </div>
                    </div>
                </header>
            @endif

            <main class="flex-1 overflow-x-hidden overflow-y-auto">
                <div class="py-8 px-6">
                    <div class="max-w-7xl mx-auto">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>