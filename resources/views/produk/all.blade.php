@extends('layouts.app')

@section('title', 'Semua Menu Geprek Josss Gandos')

@section('content')

  {{-- 🐔 Header dengan gradient lembut & glossy --}}
  <header class="bg-gradient-to-r from-orange-500 via-orange-600 to-orange-700 text-white py-10 shadow-xl text-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-20 bg-[url('/images/pattern.svg')] bg-repeat"></div>
    <div class="container mx-auto px-4 relative z-10">
<h1 class="text-4xl md:text-5xl font-extrabold tracking-wide drop-shadow-lg animate-fadeIn">
  <span class="inline-block transform -scale-x-100">🐔</span>
  MENU PILIHAN KAMI
  🐔
</h1>

      <p class="mt-2 text-orange-100 text-lg font-medium animate-fadeIn delay-200">Pilih menu favoritmu di bawah ini, dijamin Josss Gandos!</p>
    </div>
  </header>

  {{-- 🌤 Konten utama --}}
  <section class="bg-gradient-to-b from-white via-orange-50 to-white min-h-screen py-16">
    <div class="container mx-auto px-4 max-w-7xl">

      {{-- Dynamic Title --}}
      @if (request('search'))
        <h2 class="text-2xl md:text-3xl font-bold text-orange-600 mb-2 text-center animate-fadeIn">HASIL PENCARIAN</h2>
        <p class="text-center text-orange-400 mb-12 text-xl">Kata kunci: "<span class="italic font-mono">{{ request('search') }}</span>"</p>
      @endif

      {{-- 🔍 Form Pencarian --}}
      <div class="mb-12 max-w-3xl mx-auto animate-slideDown">
        <form action="{{ route('produk.all') }}" method="GET" 
              class="flex items-center bg-white border border-orange-300 rounded-2xl shadow-md hover:shadow-lg transition duration-300">
          <input 
            type="text" 
            name="search" 
            placeholder="Cari Geprek Original, Keju Lumer, dll..." 
            class="w-full bg-transparent px-5 py-3 text-gray-700 placeholder-gray-400 focus:outline-none text-lg"
            value="{{ request('search') }}">
          <button 
            type="submit" 
            class="bg-orange-500 text-white rounded-r-2xl px-8 py-3 font-semibold hover:bg-orange-600 transition duration-300 transform hover:scale-105">
            CARI
          </button>
        </form>
      </div>

      {{-- 🍗 Grid Menu Produk --}}
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 animate-fadeIn">
        @forelse ($informasi as $item)
          {{-- 🔗 Card Produk Klikable --}}
          <a href="{{ route('produk.show', $item->id) }}" 
             class="block bg-white/90 rounded-2xl shadow-lg p-5 border border-orange-100 hover:border-orange-400 transition duration-300 ease-in-out transform hover:-translate-y-2 hover:shadow-xl hover:scale-[1.02] backdrop-blur-sm">

            <div class="flex items-start gap-4 mb-4">
              <div class="w-28 h-28 flex-shrink-0 rounded-xl overflow-hidden border-2 border-orange-400/60 shadow-sm">
                <img src="{{ asset('images/' . $item['gambar']) }}" 
                     alt="{{ $item['judul'] }}" 
                     class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
              </div>

              <div class="flex-grow">
                <h3 class="text-lg font-semibold text-gray-800 mb-1 group-hover:text-orange-600 transition">
                  {{ $item['judul'] }}
                </h3>
                <p class="text-gray-600 text-sm line-clamp-3">{{ $item['deskripsi'] }}</p>
              </div>
            </div>

            {{-- Footer kecil untuk interaksi --}}
            <div class="text-right mt-2 text-orange-500 text-sm font-semibold">
              Klik untuk lihat detail →
            </div>
          </a>
        @empty
          {{-- Tidak Ada Hasil --}}
          <div class="col-span-full text-center py-20 bg-orange-100 rounded-xl border border-orange-200 animate-fadeIn">
            <h2 class="text-3xl font-bold text-orange-600 mb-3">MENU TIDAK DITEMUKAN</h2>
            <p class="text-orange-400 text-lg">Kata kunci "{{ request('search') }}" tidak ada. Coba periksa kembali atau gunakan kata lain.</p>
          </div>
        @endforelse
      </div>

      {{-- Tombol Kembali --}}
      <div class="text-center mt-16 animate-slideUp">
        <a href="{{ route('produk.index') }}" 
           class="inline-block bg-orange-500 text-white px-10 py-3 rounded-full font-semibold hover:bg-orange-600 transition duration-300 shadow-lg border-b-4 border-orange-400 hover:shadow-orange-400/40">
          @if (request('search'))
            LIHAT SEMUA MENU
          @else
            KEMBALI KE BERANDA
          @endif
        </a>
      </div>
    </div>
  </section>

  {{-- 🌟 Animasi --}}
  <style>
    @keyframes fadeIn {
      0% { opacity: 0; transform: translateY(10px); }
      100% { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideDown {
      0% { opacity: 0; transform: translateY(-20px); }
      100% { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideUp {
      0% { opacity: 0; transform: translateY(30px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .animate-fadeIn { animation: fadeIn 0.7s ease-in-out both; }
    .animate-slideDown { animation: slideDown 0.8s ease-out both; }
    .animate-slideUp { animation: slideUp 0.8s ease-out both; }
  </style>

@endsection
