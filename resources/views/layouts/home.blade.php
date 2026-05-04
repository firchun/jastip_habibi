<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    
<head>
  <title>Jastip Habibi - Pengiriman Termurah se-Papua</title>
   <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="assets/img/logo-utama.png" type="image/png" />
  <!-- SEO Meta Tags -->
  <meta name="description" content="Jastip Habibi menawarkan layanan Jastip dan pengiriman barang termurah, tercepat, dan terpercaya se-Papua. Pengiriman via udara dan laut dengan harga transparan.">
  <meta name="keywords" content="jastip Papua, pengiriman murah Papua, ekspedisi Papua, jasa titip Papua, pengiriman barang Papua, jastip termurah, pengiriman express Papua, Jastip Habibi">
  <meta name="author" content="Jastip Habibi">
  <meta name="robots" content="index, follow" />

  <!-- Open Graph untuk Sosial Media -->
  <meta property="og:title" content="Jastip Habibi - Jastip & Pengiriman Termurah se-Papua" />
  <meta property="og:description" content="Nikmati layanan Jastip dan pengiriman murah dengan jalur udara atau laut dari Jastip Habibi. Harga mulai dari Rp 100/gram!" />
  <meta property="og:image" content="assets/img/logo-jastip.png" />
  <meta property="og:url" content="https://jastiphabibi.id" />
  <meta property="og:type" content="website" />

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Jastip Habibi - Pengiriman Termurah se-Papua" />
  <meta name="twitter:description" content="Layanan Jastip murah dan cepat dari dan ke Papua. Express, reguler, dan laut." />
  <meta name="twitter:image" content="assets/img/logo-jastip.png" />

  <!-- Tailwind & Fonts -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="min-h-screen bg-[url('{{ asset('img/background.svg') }}')] bg-cover bg-center scroll-smooth"
  style="font-family: 'Lexend', sans-serif; cursor: url('assets/img/logo-jastip.png') 16 16, auto;">
    <!-- WhatsApp Floating Button -->
<a href="https://wa.me/6282238679940" target="_blank"
   class="fixed bottom-7 right-7 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-lg z-50 transition-all duration-300">
   <i class="fab fa-whatsapp fa-lg"></i>
</a>

  <div class="container mx-auto px-4">
    <header class="fixed top-0 left-0 w-full z-50 bg-white/2 backdrop-blur-lg p-6">
      <div class="container mx-auto flex justify-between items-center px-4">
        <a href="{{url('/')}}"><img src="{{ asset('img/logo-jastip.png') }}" alt="logo" class="h-10"></a>

        <!-- Navigation (Hidden on small screens) -->
        <nav class="space-x-10 hidden md:flex bg-white/70 px-10 py-2 rounded-full">
          <a href="{{url('/')}}" class="text-sm font-semibold text-orange-500">Beranda</a>
          @if( request()->is('/'))
              <a href="{{ request()->is('/') ? '#about' : url('/') }}" class="text-sm font-semibold text-orange-500">Tentang Kami</a>
              <a href="{{ request()->is('/') ? '#pricing' : url('/') }}" class="text-sm font-semibold text-orange-500">Harga</a>
              <a href="{{ request()->is('/') ? '#resi' : url('/') }}" class="text-sm font-semibold text-orange-500">Resi</a>
          @endif
        </nav>

        <!-- Login Button -->
        @guest
        <a href="{{ route('login') }}"
          class="px-4 py-2 bg-white text-orange-600 rounded-full border border-orange-600 hover:bg-orange-600 hover:text-white hidden md:block">
          Login ➜
        </a>
        @endguest
        
        <!-- Jika sudah login -->
        @auth
        <a href="{{ url('/home') }}"
          class="px-4 py-2 bg-white text-orange-600 rounded-full border border-orange-600 hover:bg-orange-600 hover:text-white hidden md:block">
          Dashboard ➜
        </a>
        @endauth

        <!-- Hamburger Menu for small screens -->
        <button class="md:hidden text-orange-500 bg-white/40 rounded-md p-2" id="hamburgerBtn">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
      </div>

      <!-- Mobile Menu (Hidden by default) -->
      <div class="md:hidden hidden bg-white/70 px-10 py-4 rounded-md mt-4" id="mobileMenu">
        <a href="{{url('/')}}" class="block text-sm font-semibold text-orange-500 py-2">Beranda</a>
          @if( request()->is('/'))
            <a href="#about" class="block text-sm font-semibold text-orange-500 py-2">Tentang Kami</a>
            <a href="#pricing" class="block text-sm font-semibold text-orange-500 py-2">Harga</a>
            <a href="#resi" class="block text-sm font-semibold text-orange-500 py-2">Resi</a>
           @endif
       <!-- Jika belum login -->
        @guest
        <a href="{{ route('login') }}" class="block text-sm font-semibold text-orange-500 py-2">Login ➜</a>
        @endguest
        
        <!-- Jika sudah login -->
        @auth
        <a href="{{ url('/home') }}" class="block text-sm font-semibold text-orange-500 py-2">Dashboard ➜</a>
        @endauth
      </div>
    </header>

    <main class="pt-24">
        
        @yield('main')
        
         </main>
    <div class="w-full h-px bg-sky-900"></div>
  </div>
  <footer class="px-4 py-8  text-sky-900">

    <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
      <div>
        <h3 class="font-semibold mb-2">Layanan</h3>
        <ul class="font-light">
          <li>Pengiriman Paket Jakarta - Merauke</li>
          <li>Pengiriman tanpa pembulatan</li>
          <li>Packing Paket</li>
          <li>Tracking Resi</li>
        </ul>
      </div>
      <div>
        <h3 class="font-semibold mb-2">Alamat</h3>
        <p>Jakarta : <br><small></small>Warna Ungu, Ruko Puri Beta 2, Jl. Puri Beta Sel. Raya Jl. Taman Buah Raya No.65, RT.003/RW.013, North Larangan, Larangan, Tangerang City, Banten 15154</small>
</p><br>
        <p>Merauke : <br>Jl Gak, Kel. Bambu Pemali, 99616</p>
      </div>
      <div>
        <img src="{{ asset('img/logo-jastip.png') }}" alt="logo">
        <h3 class="font-semibold mx-3">Kontak</h3>
        <p>Telepon: +62 822-3867-9940</p>
      </div>
    </div>
    <p class="text-center mt-6 text-sm">&copy; 2020-{{date('Y')}} Jastip Habibi. All Rights Reserved.
     Dikembangkan oleh : 
      <a href="https://www.instagram.com/bomidev_/" target="_blank" class="text-purple-700 hover:underline">
        BomiDev
      </a>
    </p>
  </footer>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   @stack('scripts')
  <script>
    // Toggle mobile menu visibility
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    hamburgerBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
    
      function cekResi() {
          const resi = document.getElementById('resiInput').value.trim();
          if (resi) {
            const baseUrl = "{{ url('/paket') }}"; // Akan dirender jadi domain kamu
            const url = `${baseUrl}/${encodeURIComponent(resi)}`;
            window.open(url, '_blank');
          } else {
            alert('Mohon masukkan nomor resi terlebih dahulu.');
          }
        }
         
  </script>

</body>

</html>
