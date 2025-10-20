@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen bg-white">

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center h-[70vh]" 
             style="background-image: url('{{ asset('images/library.jpeg') }}');">
        <div class="absolute inset-0 "></div>
        <div class="relative z-10 flex flex-col items-center justify-center text-center text-white h-full px-4">
            <h1 class="text-4xl md:text-6xl font-bold mb-4">CREATE YOUR FUTURE WITH US!</h1>
            <p class="text-lg md:text-xl max-w-2xl mb-6">
                Temukan pengetahuan baru, tingkatkan wawasan, dan capai impianmu bersama Perpustakaan Digital Kami.
            </p>
            <a href="#info" 
               class="bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded-full shadow-md transition">
               MULAI SEKARANG
            </a>
        </div>
    </section>

    {{-- Info Section --}}
    <section id="info" class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                
                {{-- Card 1 --}}
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl transition">
                    <h3 class="text-lg font-bold mb-3 text-gray-800">PRIVATE AND SECURE</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Data anggota dan riwayat bacaan Anda terjaga dengan baik menggunakan sistem keamanan terbaru.
                    </p>
                </div>

                {{-- Card 2 --}}
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl transition">
                    <h3 class="text-lg font-bold mb-3 text-gray-800">WHY DIGITAL LIBRARY?</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Akses buku kapan saja dan di mana saja tanpa batas ruang dan waktu, cukup dengan koneksi internet.
                    </p>
                </div>

                {{-- Card 3 --}}
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl transition">
                    <h3 class="text-lg font-bold mb-3 text-gray-800">FAST, EASY, AND FREE</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Temukan, pinjam, dan baca buku hanya dalam beberapa klik — cepat, mudah, dan tanpa biaya tambahan.
                    </p>
                </div>

                {{-- Card 4 --}}
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl transition">
                    <h3 class="text-lg font-bold mb-3 text-gray-800">100% SATISFACTION</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Nikmati pengalaman membaca terbaik dengan koleksi buku terlengkap dan antarmuka yang ramah pengguna.
                    </p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
