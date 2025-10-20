@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<div class="flex min-h-screen bg-gray-50">

    {{-- Main Content --}}
    <main class="flex-1 p-8">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-md">
            {{-- Header Profil --}}
            <div class="flex flex-col md:flex-row items-center md:items-start gap-6 mb-8">
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 512 512"><path fill="currentColor" fill-rule="evenodd" d="M256 42.667A213.333 213.333 0 0 1 469.334 256c0 117.821-95.513 213.334-213.334 213.334c-117.82 0-213.333-95.513-213.333-213.334C42.667 138.18 138.18 42.667 256 42.667m21.334 234.667h-42.667c-52.815 0-98.158 31.987-117.715 77.648c30.944 43.391 81.692 71.685 139.048 71.685s108.104-28.294 139.049-71.688c-19.557-45.658-64.9-77.645-117.715-77.645M256 106.667c-35.346 0-64 28.654-64 64s28.654 64 64 64s64-28.654 64-64s-28.653-64-64-64"/></svg>
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">
                        {{ session('username') ?? request('username') ?? 'Pengguna' }}
                    </h2>
                    <p class="text-gray-500 text-sm">Anggota Perpustakaan Digital</p>
                    
                </div>
            </div>

            {{-- Informasi Profil --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <h3 class="text-lg font-semibold mb-4 text-gray-700">Informasi Akun</h3>
                    <div class="space-y-3 text-gray-600">
                        <p><strong>Username:</strong> {{ session('username') ?? request('username') ?? 'Pengguna' }}</p>
                        <p><strong>Email:</strong> {{ session('email') ?? 'user@library.com' }}</p>
                        <p><strong>Role:</strong> {{ session('role') ?? 'Admin' }}</p>
                        <p><strong>Bergabung Sejak:</strong> Januari 2025</p>
                    </div>
                </div>

                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <h3 class="text-lg font-semibold mb-4 text-gray-700">Tentang Saya</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Saya senang membaca dan mempelajari hal-hal baru dari berbagai buku di perpustakaan digital ini.
                        Buku favorit saya adalah novel fiksi dan buku pengembangan diri.
                    </p>
                </div>
            </div>

            {{-- Aktivitas Terbaru --}}
            <div class="mt-8">
                <h3 class="text-lg font-semibold mb-4 text-gray-700">Aktivitas Terbaru</h3>
                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200 space-y-3 text-gray-600">
                    <p>Meminjam buku <strong>"The Smartest Giant in Town"</strong> pada 14 Oktober 2025</p>
                    <p>Memberikan rating 5 untuk buku <strong>"Braid"</strong></p>
                    <p>Menulis ulasan di buku <strong>"Philosophy"</strong></p>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
