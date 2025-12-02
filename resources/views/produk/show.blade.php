@extends('layouts.app')

@section('title', $item['judul'])

@section('content')

  {{-- 🐔 Header bergaya glossy oranye --}}
  <header class="bg-gradient-to-r from-orange-500 via-orange-600 to-orange-700 text-white py-10 shadow-xl text-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-20 bg-[url('/images/pattern.svg')] bg-repeat"></div>
    <div class="container mx-auto px-4 relative z-10">
      <h1 class="text-4xl md:text-5xl font-extrabold tracking-wide drop-shadow-lg animate-fadeIn">
<span style="display: inline-block; transform: scaleX(-1);">🐔</span>
{{ strtoupper($item['judul']) }}
🐔
      </h1>
      <p class="mt-2 text-orange-100 text-lg font-medium animate-fadeIn delay-200">
        Nikmati kelezatan khas Geprek Josss Gandos!
      </p>
    </div>
  </header>

  {{-- 🌤 Konten Utama --}}
  <div class="container mx-auto py-16 max-w-6xl px-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">

      {{-- 📸 Gambar Produk --}}
      <div class="overflow-hidden rounded-3xl shadow-2xl hover:scale-[1.03] transition-transform duration-500 border border-orange-200">
        <img src="{{ asset('images/' . $item['gambar']) }}" 
             alt="{{ $item['judul'] }}" 
             class="w-full h-full object-cover">
      </div>

      {{-- 📝 Deskripsi Produk --}}
      <div class="bg-white/90 rounded-3xl shadow-xl border border-orange-100 p-10 backdrop-blur-sm">
        <h2 class="text-3xl md:text-4xl font-extrabold text-orange-600 mb-6">Deskripsi</h2>
        <p class="text-gray-700 text-lg leading-relaxed mb-8">
          {{ $item['penjelasan'] }}
        </p>

        {{-- Tombol CTA jika ada --}}
        @if(!empty($item['cta']))
          <a href="{{ $item['cta']['url'] }}" 
             class="bg-orange-600 text-white px-8 py-3 rounded-full hover:bg-orange-700 transition duration-300 shadow-md font-semibold">
            {{ $item['cta']['label'] }}
          </a>
        @endif
      </div>

    </div>

    {{-- 🔙 Tombol Navigasi --}}
    <div class="flex flex-wrap justify-center gap-6 mt-16">
      <a href="{{ route('produk.all') }}" 
         class="bg-orange-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-orange-700 transition duration-300 shadow-md">
        Kembali ke Semua Produk
      </a>
      <a href="{{ route('produk.index') }}" 
         class="bg-orange-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-orange-700 transition duration-300 shadow-md">
        Kembali ke Halaman Utama
      </a>
    </div>
  </div>

  {{-- 🌟 Section About --}}
  <section class="py-20 bg-gradient-to-br from-orange-700 to-orange-800 text-center text-white mt-20">
    <div class="container mx-auto max-w-3xl px-6">
      <h2 class="text-3xl sm:text-4xl font-bold text-orange-200 mb-6">Tentang Geprek Josss Gandos</h2>
      <p class="text-orange-100 text-lg sm:text-xl leading-relaxed">
        Geprek Josss Gandos adalah destinasi kuliner ayam geprek terenak di Malang.  
        Nikmati sensasi pedas, gurih, dan crispy yang bikin nagih — dengan harga yang bersahabat!  
        <br><br>Datang dan rasakan sendiri kelezatannya 🔥
      </p>
    </div>
  </section>

  {{-- 🧡 Footer --}}
  <footer class="bg-gradient-to-r from-orange-600 to-orange-700 text-white py-8 shadow-inner">
    <div class="container mx-auto text-center">
      <p class="mb-2 text-orange-100">🐔 Geprek Josss Gandos &copy; 2025. Semua hak cipta dilindungi.</p>
      <div class="flex justify-center space-x-6">
        <a href="#" class="hover:text-yellow-200 transition">Facebook</a>
        <a href="#" class="hover:text-yellow-200 transition">Instagram</a>
        <a href="#" class="hover:text-yellow-200 transition">Twitter</a>
      </div>
    </div>
  </footer>

  {{-- 💬 Tombol WhatsApp Mengambang dengan Popup Modern --}}
  <div class="fixed bottom-6 right-6 flex flex-col items-end z-50">

    <!-- 🗨️ Popup Teks -->
    <div id="wa-popup" 
         class="bg-white text-gray-800 text-lg md:text-xl font-bold shadow-2xl rounded-2xl py-3 px-5 mb-3 border border-green-400 opacity-0 translate-y-4 scale-95 transition-all duration-500 ease-out flex items-center gap-2">
      💬 <span class="text-green-600 font-semibold">Pesan di sini</span>
    </div>

    <!-- 🟢 Tombol WhatsApp -->
    <a href="https://wa.me/6287771191901?text=Halo%20Geprek%20Josss%20Gandos!%20Saya%20mau%20pesan%20ayam%20geprek%20{{ strtoupper($item['judul']) }}%20dong!"
       target="_blank"
       class="bg-green-500 hover:bg-green-600 text-white rounded-full shadow-2xl flex items-center justify-center w-16 h-16 md:w-20 md:h-20 transition transform hover:scale-110 relative"
       id="whatsapp-btn">
        <!-- Ikon WhatsApp -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-9 h-9 md:w-10 md:h-10">
          <path d="M20.52 3.48A11.77 11.77 0 0 0 12 0C5.37 0 .02 5.35.02 11.97a11.9 11.9 0 0 0 1.68 6.07L0 24l6.13-1.6a11.9 11.9 0 0 0 5.88 1.54h.01c6.63 0 11.98-5.35 11.98-11.97 0-3.2-1.25-6.21-3.48-8.49zM12 21.55c-1.9 0-3.75-.5-5.37-1.46l-.38-.23-3.63.95.97-3.54-.25-.37a9.52 9.52 0 0 1-1.44-5.03C1.9 6.41 6.41 1.9 12 1.9c2.55 0 4.94 1 6.74 2.8 1.8 1.8 2.8 4.19 2.8 6.73 0 5.6-4.52 10.12-10.12 10.12z"/>
          <path d="M17.47 14.19c-.29-.14-1.7-.84-1.96-.94-.26-.1-.45-.14-.64.14-.19.28-.74.94-.91 1.13-.17.19-.34.21-.63.07-.29-.14-1.23-.45-2.34-1.44-.86-.77-1.44-1.72-1.61-2-.17-.28-.02-.43.12-.57.12-.12.28-.3.43-.45.14-.15.19-.26.29-.44.1-.19.05-.35-.02-.5-.07-.14-.64-1.54-.88-2.11-.23-.56-.47-.48-.64-.49h-.55c-.19 0-.5.07-.77.35-.26.28-1.01.98-1.01 2.38 0 1.4 1.03 2.75 1.18 2.94.14.19 2.03 3.11 4.92 4.36.69.3 1.22.48 1.63.61.68.22 1.29.19 1.77.12.54-.08 1.7-.69 1.94-1.36.24-.67.24-1.24.17-1.36-.07-.12-.26-.19-.55-.33z"/>
        </svg>
    </a>
  </div>

  {{-- ✨ Animasi dan Script --}}
  <style>
    /* Tombol WhatsApp dengan efek pulse */
    #whatsapp-btn {
      animation: pulse 2.5s infinite;
    }

    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(34,197,94,0.6); }
      70% { box-shadow: 0 0 0 20px rgba(34,197,94,0); }
      100% { box-shadow: 0 0 0 0 rgba(34,197,94,0); }
    }

    /* Popup animasi muncul & hilang */
    .show-popup {
      opacity: 1 !important;
      transform: translateY(0) scale(1) !important;
    }

    .hide-popup {
      opacity: 0 !important;
      transform: translateY(8px) scale(0.95) !important;
    }
  </style>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const popup = document.getElementById('wa-popup');

      function showPopup() {
        popup.classList.add('show-popup');
        popup.classList.remove('hide-popup');

        // Hilang perlahan setelah 3 detik
        setTimeout(() => {
          popup.classList.remove('show-popup');
          popup.classList.add('hide-popup');
        }, 3000);
      }

      // Muncul pertama kali setelah 1 detik
      setTimeout(showPopup, 1000);

      // Lalu muncul lagi setiap 15 detik
      setInterval(showPopup, 15000);
    });
  </script>
@endsection



