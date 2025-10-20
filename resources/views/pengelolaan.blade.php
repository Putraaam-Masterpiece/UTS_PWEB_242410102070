@extends('layouts.app')

@section('title', 'Koleksi Buku')

@section('content')
<div class="flex min-h-screen bg-gray-50">
    

    {{-- Main Content --}}
    <main class="flex-1 p-8 overflow-y-auto">
        {{-- Search Bar --}}
        <div class="flex justify-between items-center mb-6">
            <input type="text" placeholder="Cari buku..." 
                   class="w-1/2 p-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <div class="flex items-center space-x-4">
                <button class="text-gray-600 hover:text-blue-700">
                    <i class="fa-solid fa-bell text-xl"></i>
                </button>
                
            </div>
        </div>

        {{-- Welcome Text --}}
        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Halo {{ request('username') ?? 'Pengguna' }}, selamat membaca hari ini 📚
        </h1>

        {{-- Statistik Card --}}
        <div class="grid grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-5 rounded-lg shadow text-center">
                <div class="text-3xl font-bold text-blue-700">100</div>
                <div class="text-gray-500">Buku Terbaru</div>
            </div>
            <div class="bg-white p-5 rounded-lg shadow text-center">
                <div class="text-3xl font-bold text-green-700">300M</div>
                <div class="text-gray-500">Total Buku</div>
            </div>
            <div class="bg-white p-5 rounded-lg shadow text-center">
                <div class="text-3xl font-bold text-purple-700">5</div>
                <div class="text-gray-500">Sedang Dipinjam</div>
            </div>
        </div>

        {{-- Koleksi Buku --}}
        <h2 class="text-xl font-semibold mb-4">Koleksi Buku</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($books as $book)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition relative">
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="rounded-t-lg w-full h-56 object-cover">

                    {{-- Favorite Icon --}}
                    <button class="absolute top-3 right-3 text-gray-400 hover:text-red-500">
                        <i class="fa-solid fa-heart"></i>
                    </button>

                    <div class="p-4">
                        <h3 class="font-semibold text-lg text-gray-800">{{ $book->title }}</h3>
                        <p class="text-gray-500 text-sm mb-2">{{ $book->author }}</p>

                        {{-- Rating --}}
                        <div class="flex items-center mb-2">
                            @for($i = 0; $i < 5; $i++)
                                <i class="fa-solid fa-star {{ $i < $book->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                            @endfor
                        </div>

                        <a href="/books/{{ $book->id }}" class="text-blue-600 text-sm font-semibold hover:underline">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </main>
</div>
@endsection
