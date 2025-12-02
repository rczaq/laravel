<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Geprek Josss Gandos - Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

    body {
      font-family: 'Roboto', sans-serif;
      color: #1A120B;
      background-color: #FFFFFF;
    }

    .text-accent {
      color: #FF7A00;
    }
    .border-accent {
      border-color: #FF7A00;
    }
    .bg-accent {
      background-color: #FF7A00;
    }
    .hover-accent:hover {
      color: #FF9F40;
    }

    header {
      background-color: #FFF7F0;
      border-bottom: 2px solid #FFDEB8;
    }

    .video-card {
      background-color: #FFFFFF;
      border: 1px solid #E0E0E0;
    }

    .btn-replay {
      background-color: #FF7A00;
      color: #fff;
      transition: background 0.3s;
    }
    .btn-replay:hover {
      background-color: #FF9F40;
    }

    .scroll-container {
      height: 400px;
      overflow: hidden;
    }
    .scroll-content {
      transition: transform 1.5s ease-in-out;
    }
  </style>
</head>
<body class="relative">

  <!-- ===== HEADER ===== -->
  <header class="text-gray-900 py-3 shadow-md sticky top-0 z-20">
    <div class="container mx-auto flex justify-between items-center px-4 max-w-7xl">
      <!-- Logo -->
      <div class="text-xl font-bold border-r border-gray-300 pr-4 mr-4">
        <span class="text-accent">GEPREK</span> JOSSS <span class="text-accent">GANDOS</span>
      </div>

      <!-- Navigation -->
      <nav class="flex space-x-6 text-sm">
        <a href="{{ route('produk.index') }}" class="text-accent border-b-2 border-accent pb-1 font-semibold">Home</a>
        <a href="{{ route('produk.all') }}" class="hover-accent transition font-semibold text-gray-700">Menu</a>
      </nav>

      <!-- 🕒 Tanggal & Waktu -->
      <div id="current-date" class="text-sm font-semibold text-gray-700 bg-[#FFF1E6] border border-[#FFE0B2] px-4 py-2 rounded-lg shadow-sm">
        Memuat waktu...
      </div>
    </div>
  </header>

  <!-- ===== MAIN CONTENT ===== -->
  <main class="container mx-auto max-w-7xl px-4 py-8 flex space-x-8">
    <section class="w-2/3 space-y-6">
      <div class="video-highlight-container bg-[#F9F9F9] rounded-lg border border-gray-200 shadow-lg overflow-hidden">
        <video 
          id="highlight-video"
          class="w-full object-cover" 
          autoplay 
          loop 
          muted 
          playsinline
          poster="{{ asset('images/video-thumbnail.jpg') }}"
          style="aspect-ratio: 16/9;"
        >
          <source src="{{ asset('videos/highlight.mp4') }}" type="video/mp4">
          Video highlight tidak dapat dimuat.
        </video>

        <div class="p-4 flex justify-between items-center bg-[#F9F9F9]">
          <p class="text-lg font-semibold text-accent">HIGHLIGHTS</p>
          
        </div>
      </div>

      <div class="bg-[#FFF7F0] p-4 rounded-lg flex items-center space-x-3 border border-accent">
        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="text-lg font-semibold text-gray-800">
          Tentang Geprek Josss Gandos <br><br>  
          Geprek Josss Gandos adalah destinasi kuliner ayam geprek terenak di Malang.<br> 
          Rasakan sensasi pedas, gurih, dan harga yang bersahabat.<br>
          Datang dan nikmati sekarang juga!
        </span>
      </div>
    </section>

<!-- Bagian kanan -->
<section class="w-1/3">
  <div class="video-card rounded-xl shadow-md overflow-hidden border border-orange-200 bg-white">
    
    <!-- 🔴 Header LIVE -->
    <div class="flex items-center p-4 border-b border-orange-200 bg-gradient-to-r from-orange-500 to-orange-600 text-white">
      <span class="bg-red-600 text-white text-xs font-bold px-2 py-1 rounded mr-2 animate-pulse">LIVE</span>
      <span class="font-semibold tracking-wide">PRODUK TERBARU</span>
      <span id="scroll-status" class="text-xs text-yellow-200 ml-auto">INTERVAL: 10S</span>
    </div>

    <!-- 📜 Daftar Produk -->
    <div id="scroll-container-menu" class="scroll-container">
      <div id="scroll-content-menu" class="scroll-content">
        @for ($i = 0; $i < 3; $i++) 
          @foreach ($informasi as $item)
          <a href="{{ route('produk.show', $item->id) }}" 
             class="block p-4 border-b border-gray-200 hover:bg-orange-50 hover:shadow-md transition duration-300">
            <div class="flex items-start space-x-3">
              <img src="{{ asset('images/' . $item->gambar) }}" 
                   alt="{{ $item->judul }}" 
                   class="w-12 h-12 object-cover rounded-md shadow-sm flex-shrink-0 hover:scale-105 transition-transform duration-300">
              <div class="flex-grow">
                <h4 class="text-base font-bold text-orange-600 hover:text-orange-700 transition-colors duration-200">
                  {{ $item->judul }}
                </h4>
                <p class="text-gray-600 text-xs mt-1 leading-snug">
                  {{ Str::limit($item->deskripsi, 80) }}
                </p>
              </div>
              <span class="text-[10px] text-orange-400 font-semibold flex-shrink-0 mt-1">NEW</span>
            </div>
          </a>
          @endforeach
        @endfor 
      </div>
    </div>

    <!-- 🧡 Footer -->
    <div class="p-4 border-t border-orange-200 bg-orange-50 text-center">
      <p class="text-xs text-gray-600">
        Menampilkan produk unggulan terkini.<br>
        <a href="{{ route('produk.all') }}" class="text-orange-600 font-semibold hover:underline">
          Lihat semua menu →
        </a>
      </p>
    </div>
  </div>
</section>

  </main>

  <!-- ===== SCRIPT ===== -->
  <script>
    function updateClock() {
      const now = new Date();
      const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
      const formattedDate = now.toLocaleDateString('id-ID', options);
      const formattedTime = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
      document.getElementById('current-date').textContent = `${formattedDate.toUpperCase()} • ${formattedTime}`;
    }

    function setupDiscreteScroll(containerId, contentId, intervalSeconds) {
      const container = document.getElementById(containerId);
      const content = document.getElementById(contentId);
      if (!container || !content) return;
      const items = Array.from(content.children);
      let currentItemIndex = 0;
      let itemHeight = items[0].offsetHeight;

      const scrollNext = () => {
        currentItemIndex++;
        if (currentItemIndex >= items.length) {
          content.style.transition = 'none';
          content.style.transform = 'translateY(0)';
          currentItemIndex = 1;
          void content.offsetHeight;
          content.style.transition = 'transform 1.5s ease-in-out';
        }
        const offset = -currentItemIndex * itemHeight;
        content.style.transform = `translateY(${offset}px)`;
      };
      setInterval(scrollNext, intervalSeconds * 1000);
    }

    document.addEventListener('DOMContentLoaded', () => {
      updateClock();
      setInterval(updateClock, 1000);
      setupDiscreteScroll('scroll-container-menu', 'scroll-content-menu', 10);
    });
  </script>
</body>
  {{-- 💬 Tombol WhatsApp Mengambang dengan Popup Modern --}}
  <div class="fixed bottom-6 right-6 flex flex-col items-end z-50">

    <!-- 🗨️ Popup Teks -->
    <div id="wa-popup" 
         class="bg-white text-gray-800 text-lg md:text-xl font-bold shadow-2xl rounded-2xl py-3 px-5 mb-3 border border-green-400 opacity-0 translate-y-4 scale-95 transition-all duration-500 ease-out flex items-center gap-2">
      💬 <span class="text-green-600 font-semibold">Kontak Kami</span>
    </div>

    <!-- 🟢 Tombol WhatsApp -->
    <a href="https://wa.me/6287771191901?text=Halo%20Geprek%20Josss%20Gandos!%20Saya%20mau%20tanya%20tentang%20ayam%20gepreknya%20dong!"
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

</html>
