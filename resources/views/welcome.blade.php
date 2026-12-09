<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
  <title>Jastip Habibi - Pengiriman Termurah se-Papua</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="{{ asset('img/crop-logo.png') }}" type="image/png" />

  <!-- SEO Meta Tags -->
  <meta name="description" content="Jastip Habibi menawarkan layanan Jastip dan pengiriman barang termurah, tercepat, dan terpercaya se-Papua. Pengiriman via udara dan laut dengan harga transparan.">
  <meta name="keywords" content="jastip Papua, pengiriman murah Papua, ekspedisi Papua, jasa titip Papua, pengiriman barang Papua, jastip termurah, pengiriman express Papua, Jastip Habibi">
  <meta name="author" content="Jastip Habibi">
  <meta name="robots" content="index, follow" />

  <!-- Open Graph untuk Sosial Media -->
  <meta property="og:title" content="Jastip Habibi - Jastip & Pengiriman Termurah se-Papua" />
  <meta property="og:description" content="Nikmati layanan Jastip dan pengiriman murah dengan jalur udara atau laut dari Jastip Habibi. Harga mulai dari Rp 14/gram!" />
  <meta property="og:image" content="{{ asset('img/logo-jastip.png') }}" />
  <meta property="og:url" content="https://jastiphabibi.id" />
  <meta property="og:type" content="website" />

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Jastip Habibi - Pengiriman Termurah se-Papua" />
  <meta name="twitter:description" content="Layanan Jastip murah dan cepat dari dan ke Papua. Express, reguler, dan laut." />
  <meta name="twitter:image" content="{{ asset('img/logo-jastip.png') }}" />

  <!-- Tailwind CSS v4, Fonts, AlpineJS, FontAwesome -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #FDF9F4;
      color: #1A1A1A;
    }

    .font-handwriting {
      font-family: 'Caveat', cursive;
    }

    .hero-surface {
      background: radial-gradient(circle at 78% 45%, rgba(251, 189, 128, 0.42) 0%, rgba(253, 232, 206, 0.25) 36%, rgba(253, 249, 244, 0) 68%),
        linear-gradient(180deg, #FDF8F2 0%, #FAF3EA 100%);
    }

    .offer-banner {
      background: linear-gradient(125deg, #FDEBD6 0%, #FCD7B0 55%, #F7C28D 100%);
    }

    .soft-card {
      background-color: #FAF5EE;
      border: 1px solid rgba(235, 116, 36, 0.10);
      transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }

    .soft-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 18px 36px -16px rgba(154, 72, 16, 0.16);
      border-color: rgba(235, 116, 36, 0.28);
    }

    [x-cloak] {
      display: none !important;
    }
  </style>
</head>

<body class="min-h-screen antialiased selection:bg-[#EB7424] selection:text-white">

  <!-- WhatsApp Floating Button -->
  <a href="https://wa.me/6282238679940" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp Jastip Habibi"
    class="fixed bottom-6 right-6 bg-[#25D366] hover:bg-[#1FB858] text-white w-14 h-14 rounded-full shadow-lg shadow-green-600/25 flex items-center justify-center z-50 transition-all duration-300 hover:scale-105">
    <i class="fab fa-whatsapp text-2xl"></i>
  </a>

  <!-- Navbar -->
  <header x-data="{ open: false }" class="sticky top-0 z-40 bg-[#FDF9F4]/90 backdrop-blur-md border-b border-[#EFE5D8]">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 h-20 flex items-center justify-between gap-4">
      <!-- Brand Logo -->
      <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
        <img src="{{ asset('img/logo-jastip.png') }}" alt="Jastip Habibi" class="h-10 w-auto object-contain">
      </a>

      <!-- Desktop Navigation -->
      <nav class="hidden lg:flex items-center gap-8 text-sm font-medium text-[#57524D]">
        <a href="#home" class="relative text-[#1A1A1A] font-semibold after:content-[''] after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-[2px] after:bg-[#EB7424] after:rounded-full">Beranda</a>
        <a href="#services" class="hover:text-[#EB7424] transition-colors">Layanan</a>
        @if(isset($promos) && $promos->count() > 0)
          <a href="#promo" class="hover:text-[#EB7424] transition-colors inline-flex items-center gap-1.5">
            Promo <span class="px-1.5 py-0.5 rounded-full bg-[#FDEBD6] text-[#EB7424] text-[10px] font-extrabold">{{ $promos->count() }}</span>
          </a>
        @endif
        <a href="#pricing" class="hover:text-[#EB7424] transition-colors">Harga</a>
        <a href="#panduan" class="hover:text-[#EB7424] transition-colors">Cara Kirim</a>
        <a href="#resi" class="hover:text-[#EB7424] transition-colors">Cek Resi</a>
        <a href="#about" class="hover:text-[#EB7424] transition-colors">Tentang Kami</a>
        <a href="#ulasan" class="hover:text-[#EB7424] transition-colors">Ulasan</a>
      </nav>

      <!-- Desktop Actions -->
      <div class="hidden lg:flex items-center gap-3">
        <a href="#resi" title="Cek Resi"
          class="w-10 h-10 rounded-full bg-white border border-[#EDE2D4] text-[#44403C] hover:text-[#EB7424] hover:border-[#EB7424] flex items-center justify-center transition-colors">
          <i class="fas fa-search text-sm"></i>
        </a>
        <a href="https://wa.me/6282238679940" target="_blank" rel="noopener noreferrer" title="Hubungi WhatsApp"
          class="w-10 h-10 rounded-full bg-white border border-[#EDE2D4] text-[#44403C] hover:text-[#EB7424] hover:border-[#EB7424] flex items-center justify-center transition-colors">
          <i class="fab fa-whatsapp text-base"></i>
        </a>
        @guest
          <a href="{{ route('login') }}"
            class="px-6 py-2.5 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white text-sm font-semibold shadow-sm shadow-orange-500/25 transition-all">
            Login
          </a>
        @endguest
        @auth
          <a href="{{ url('/home') }}"
            class="px-6 py-2.5 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white text-sm font-semibold shadow-sm shadow-orange-500/25 transition-all">
            Dashboard
          </a>
        @endauth
      </div>

      <!-- Mobile Hamburger -->
      <button @click="open = !open" type="button" aria-label="Toggle Menu"
        class="lg:hidden w-10 h-10 rounded-xl bg-white border border-[#EDE2D4] text-[#1A1A1A] flex items-center justify-center">
        <i class="fas" :class="open ? 'fa-times' : 'fa-bars'"></i>
      </button>
    </div>

    <!-- Mobile Drawer -->
    <div x-show="open" x-cloak x-transition class="lg:hidden bg-[#FDF9F4] border-t border-[#EFE5D8] px-5 py-4 space-y-2 shadow-lg">
      <a @click="open = false" href="#home" class="block py-2 text-sm font-semibold text-[#EB7424]">Beranda</a>
      <a @click="open = false" href="#services" class="block py-2 text-sm font-medium text-[#44403C] hover:text-[#EB7424]">Layanan</a>
      @if(isset($promos) && $promos->count() > 0)
        <a @click="open = false" href="#promo" class="block py-2 text-sm font-bold text-[#EB7424]">Promo ({{ $promos->count() }})</a>
      @endif
      <a @click="open = false" href="#pricing" class="block py-2 text-sm font-medium text-[#44403C] hover:text-[#EB7424]">Harga & Simulasi</a>
      <a @click="open = false" href="#panduan" class="block py-2 text-sm font-medium text-[#44403C] hover:text-[#EB7424]">Cara Kirim</a>
      <a @click="open = false" href="#resi" class="block py-2 text-sm font-medium text-[#44403C] hover:text-[#EB7424]">Cek Resi</a>
      <a @click="open = false" href="#about" class="block py-2 text-sm font-medium text-[#44403C] hover:text-[#EB7424]">Tentang Kami</a>
      <a @click="open = false" href="#ulasan" class="block py-2 text-sm font-medium text-[#44403C] hover:text-[#EB7424]">Ulasan</a>
      <div class="pt-3 border-t border-[#EFE5D8]">
        @guest
          <a href="{{ route('login') }}"
            class="block w-full text-center py-2.5 rounded-full bg-[#EB7424] text-white text-sm font-semibold">
            Login
          </a>
        @endguest
        @auth
          <a href="{{ url('/home') }}"
            class="block w-full text-center py-2.5 rounded-full bg-[#EB7424] text-white text-sm font-semibold">
            Dashboard
          </a>
        @endauth
      </div>
    </div>
  </header>

  <main>
    <!-- HERO SECTION -->
    <section id="home" class="hero-surface relative overflow-hidden pt-10 pb-12 lg:pt-14 lg:pb-16">
      <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
          <!-- Hero Left Copy -->
          <div class="lg:col-span-6 space-y-6 text-center lg:text-left">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FDEBD6] text-[#B8500E] text-xs font-bold tracking-wider uppercase">
              <span class="w-1.5 h-1.5 rounded-full bg-[#EB7424]"></span>
              Pengiriman Cepat &amp; Terpercaya se-Papua
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-[3.35rem] font-extrabold text-[#1A1A1A] leading-[1.12] tracking-tight">
              Bayar Sesuai Berat!<br>
              <span class="text-[#EB7424]">Tanpa Pembulatan.</span><br>
              Tanpa Drama.
            </h1>

            <p class="text-[#6B6661] text-base sm:text-lg leading-relaxed max-w-xl mx-auto lg:mx-0">
              Nikmati layanan pengiriman dengan perhitungan berat aktual tanpa pembulatan ke atas. Cocok untuk pengiriman barang kecil hingga besar, bayar sesuai apa yang kamu kirim.
            </p>

            <!-- Hero Inline Resi Tracking Pill (mirrors reference "Track your package...") -->
            <form onsubmit="event.preventDefault(); cekResi('heroResiInput');"
              class="max-w-lg mx-auto lg:mx-0 bg-white p-2 pl-5 rounded-full shadow-[0_14px_34px_-12px_rgba(24,24,27,0.12)] border border-[#F0E6D8] flex items-center gap-3">
              <i class="fas fa-location-dot text-[#EB7424] text-base shrink-0"></i>
              <input id="heroResiInput" type="text"
                class="w-full bg-transparent text-sm sm:text-base text-[#1A1A1A] placeholder-[#9C948C] focus:outline-none"
                placeholder="Lacak nomor resi paket Anda...">
              <button type="submit" aria-label="Cek Resi"
                class="w-11 h-11 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white flex items-center justify-center shrink-0 transition-all shadow-md shadow-orange-500/25 cursor-pointer">
                <i class="fas fa-arrow-right text-sm"></i>
              </button>
            </form>

            <div class="flex flex-wrap items-center justify-center lg:justify-start gap-x-6 gap-y-2 text-xs sm:text-sm text-[#6B6661] pt-1">
              <span class="inline-flex items-center gap-1.5"><i class="fas fa-check-circle text-[#EB7424]"></i> Jakarta – Merauke &amp; Sebaliknya</span>
              <span class="inline-flex items-center gap-1.5"><i class="fas fa-check-circle text-[#EB7424]"></i> Mulai Rp 14 / Gram</span>
            </div>
          </div>

          <!-- Hero Right Illustration -->
          <div class="lg:col-span-6 relative flex items-center justify-center">
            <!-- Warm Apricot Circle Backdrop -->
            <div class="relative w-full max-w-lg flex items-center justify-center py-6">
              <div class="absolute w-72 h-72 sm:w-96 sm:h-96 rounded-full bg-gradient-to-br from-[#FCDAB4]/85 via-[#FDE9D2]/70 to-[#FAF3EA] -z-0"></div>

              <!-- Handwritten annotation like reference "From our hands to your door" -->
              <div class="hidden sm:flex flex-col items-end absolute top-2 right-2 lg:right-0 z-20 select-none">
                <span class="font-handwriting text-2xl text-[#3F3A35] leading-tight -rotate-6 text-center">
                  Dari Jakarta ke Merauke<br>hingga pintu Anda
                </span>
                <svg class="w-10 h-10 text-[#3F3A35] -mt-1 mr-4" viewBox="0 0 48 48" fill="none">
                  <path d="M12 6 C26 10, 32 22, 26 36" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                  <path d="M20 31 L26 37 L33 31" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </div>

              <!-- Main Existing Illustration -->
              <img src="{{ asset('img/pengiriman.png') }}" alt="Pengiriman Jastip Habibi"
                class="relative z-10 w-72 sm:w-[25rem] max-w-full drop-shadow-[0_22px_28px_rgba(120,65,20,0.16)]">

              <!-- Floating Trust Chip -->
              <div class="absolute bottom-3 left-2 sm:left-4 z-20 bg-white/95 backdrop-blur px-4 py-2.5 rounded-2xl shadow-lg border border-[#F2E7D8] flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center">
                  <i class="fas fa-box-open text-sm"></i>
                </div>
                <div>
                  <p class="text-xs font-bold text-[#1A1A1A] leading-tight">6.000+ Pelanggan</p>
                  <p class="text-[11px] text-[#78716C]">5+ Tahun Pengalaman</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- 4-Column Feature Highlights Strip (matches reference below hero) -->
        <div class="mt-10 pt-8 border-t border-[#EFE4D6] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center shrink-0">
              <i class="fas fa-scale-balanced"></i>
            </div>
            <div>
              <h3 class="text-sm font-bold text-[#1A1A1A]">Tanpa Pembulatan</h3>
              <p class="text-xs text-[#6B6661] mt-0.5 leading-relaxed">Hitung berat aktual per gram, lebih hemat untuk paket kecil.</p>
            </div>
          </div>

          <div class="flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center shrink-0">
              <i class="fas fa-shield-halved"></i>
            </div>
            <div>
              <h3 class="text-sm font-bold text-[#1A1A1A]">Aman &amp; Terpercaya</h3>
              <p class="text-xs text-[#6B6661] mt-0.5 leading-relaxed">Jutaan paket diproses aman oleh tim berpengalaman 5+ tahun.</p>
            </div>
          </div>

          <div class="flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center shrink-0">
              <i class="fas fa-route"></i>
            </div>
            <div>
              <h3 class="text-sm font-bold text-[#1A1A1A]">Tracking Resi Mudah</h3>
              <p class="text-xs text-[#6B6661] mt-0.5 leading-relaxed">Pantau status perjalanan paket Anda secara langsung.</p>
            </div>
          </div>

          <div class="flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center shrink-0">
              <i class="fas fa-headset"></i>
            </div>
            <div>
              <h3 class="text-sm font-bold text-[#1A1A1A]">Konfirmasi WhatsApp</h3>
              <p class="text-xs text-[#6B6661] mt-0.5 leading-relaxed">Layanan CS cepat dan responsif di +62 822-3867-9940.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- OUR SERVICES SECTION (mirrors reference "Our Services" 4-card grid) -->
    <section id="services" class="bg-white py-16 lg:py-20">
      <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
          <div>
            <div class="w-8 h-[3px] bg-[#EB7424] rounded-full mb-3"></div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1A1A1A] tracking-tight">Layanan Kami</h2>
            <p class="text-sm sm:text-base text-[#6B6661] mt-1.5">Pilihan pengiriman udara, laut, dan kendaraan sesuai kebutuhan &amp; anggaran Anda.</p>
          </div>
          <a href="#pricing" class="inline-flex items-center gap-2 text-sm font-semibold text-[#1A1A1A] hover:text-[#EB7424] transition-colors shrink-0">
            Simulasikan Harga <i class="fas fa-arrow-right text-[#EB7424] text-xs"></i>
          </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <!-- Service 1: Udara Express -->
          <div class="soft-card rounded-2xl p-6 flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center text-lg mb-5">
                <i class="fas fa-plane-departure"></i>
              </div>
              <h3 class="text-base font-bold text-[#1A1A1A]">Udara Express</h3>
              <p class="text-xs font-semibold text-[#EB7424] mt-1">Rp 110.000 / kg • Rp 110 / gram</p>
              <p class="text-sm text-[#6B6661] mt-2.5 leading-relaxed">
                Pengiriman tercepat via udara untuk paket mendesak dengan perhitungan berat aktual.
              </p>
            </div>
            <button type="button" onclick="chooseService('express')"
              class="mt-6 inline-flex items-center gap-2 text-xs font-bold text-[#1A1A1A] hover:text-[#EB7424] transition-colors cursor-pointer">
              Hitung Tarif <i class="fas fa-arrow-right text-[#EB7424]"></i>
            </button>
          </div>

          <!-- Service 2: Udara Reguler -->
          <div class="soft-card rounded-2xl p-6 flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center text-lg mb-5">
                <i class="fas fa-plane"></i>
              </div>
              <h3 class="text-base font-bold text-[#1A1A1A]">Udara Reguler</h3>
              <p class="text-xs font-semibold text-[#EB7424] mt-1">Rp 85.000 / kg • Rp 85 / gram</p>
              <p class="text-sm text-[#6B6661] mt-2.5 leading-relaxed">
                Solusi pengiriman udara yang seimbang antara kecepatan dan harga terjangkau.
              </p>
            </div>
            <button type="button" onclick="chooseService('reguler')"
              class="mt-6 inline-flex items-center gap-2 text-xs font-bold text-[#1A1A1A] hover:text-[#EB7424] transition-colors cursor-pointer">
              Hitung Tarif <i class="fas fa-arrow-right text-[#EB7424]"></i>
            </button>
          </div>

          <!-- Service 3: Kapal / Laut -->
          <div class="soft-card rounded-2xl p-6 flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center text-lg mb-5">
                <i class="fas fa-ship"></i>
              </div>
              <h3 class="text-base font-bold text-[#1A1A1A]">Kapal / Laut</h3>
              <p class="text-xs font-semibold text-[#EB7424] mt-1">Rp 14.000 / kg • Rp 14 / gram</p>
              <p class="text-sm text-[#6B6661] mt-2.5 leading-relaxed">
                Pilihan paling ekonomis untuk pengiriman barang berukuran besar maupun belanjaan grosir.
              </p>
            </div>
            <button type="button" onclick="chooseService('laut')"
              class="mt-6 inline-flex items-center gap-2 text-xs font-bold text-[#1A1A1A] hover:text-[#EB7424] transition-colors cursor-pointer">
              Hitung Tarif <i class="fas fa-arrow-right text-[#EB7424]"></i>
            </button>
          </div>

          <!-- Service 4: Pengiriman Kendaraan -->
          <div class="soft-card rounded-2xl p-6 flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center text-lg mb-5">
                <i class="fas fa-motorcycle"></i>
              </div>
              <h3 class="text-base font-bold text-[#1A1A1A]">Kirim Kendaraan</h3>
              <p class="text-xs font-semibold text-[#EB7424] mt-1">Merauke – Jakarta • Sesuai Tipe &amp; CC</p>
              <p class="text-sm text-[#6B6661] mt-2.5 leading-relaxed">
                Pengiriman kendaraan menuju Pulau Jawa dengan prosedur jelas dan aman.
              </p>
            </div>
            <a href="#panduan" onclick="window.dispatchEvent(new CustomEvent('switch-route-tab', { detail: 'merauke' }))"
              class="mt-6 inline-flex items-center gap-2 text-xs font-bold text-[#1A1A1A] hover:text-[#EB7424] transition-colors">
              Lihat Prosedur <i class="fas fa-arrow-right text-[#EB7424]"></i>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ABOUT / SPECIAL HIGHLIGHT BANNER (mirrors reference "Up to 30% Off" warm peach banner) -->
    <section id="about" class="bg-white pb-16 lg:pb-20">
      <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <div class="offer-banner rounded-3xl p-7 sm:p-10 lg:p-12 relative overflow-hidden">
          <!-- Subtle decorative circles -->
          <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-white/25 pointer-events-none"></div>
          <div class="absolute -bottom-20 left-1/3 w-52 h-52 rounded-full bg-[#EB7424]/10 pointer-events-none"></div>

          <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-7 space-y-4">
              <span class="inline-block text-xs font-bold tracking-widest uppercase text-[#9A4810]">
                Tentang Kami • 5+ Tahun Pengalaman
              </span>
              <h2 class="text-2xl sm:text-4xl font-extrabold text-[#1A1A1A] leading-tight">
                Ekspedisi Terpercaya<br>Jakarta – Merauke &amp; Sebaliknya
              </h2>
              <p class="text-sm sm:text-base text-[#4B443E] leading-relaxed text-justify">
                Jastip Habibi telah berpengalaman lebih dari 5 tahun dalam bidang ekspedisi dan pengiriman paket di Merauke – Papua. Kami dikenal sebagai layanan pengiriman dengan harga paling terjangkau, cepat, dan aman. Dengan kepercayaan dari lebih dari 6.000+ pelanggan aktif dan jutaan paket yang kami proses setiap bulan, Jastip Habibi menjadi pilihan utama untuk pengiriman dari Jakarta ke Merauke, maupun sebaliknya. Layanan kami mencakup pengiriman via udara express, reguler, serta laut, menyesuaikan kebutuhan dan anggaran pelanggan. Komitmen kami adalah memberikan layanan terbaik dan memuaskan bagi semua pelanggan kami.
              </p>
              <div class="pt-2 flex flex-wrap items-center gap-3">
                <a href="https://wa.me/6282238679940" target="_blank" rel="noopener noreferrer"
                  class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white text-sm font-semibold shadow-md shadow-orange-600/20 transition-all">
                  Hubungi via WhatsApp <i class="fas fa-arrow-right text-xs"></i>
                </a>
                <a href="#panduan"
                  class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white/85 hover:bg-white text-[#1A1A1A] text-sm font-semibold transition-all">
                  Lihat Alamat Gudang
                </a>
              </div>
            </div>

            <div class="lg:col-span-5 flex flex-col items-center justify-center gap-5">
              <div class="bg-white/90 backdrop-blur rounded-3xl p-8 shadow-xl shadow-orange-900/10 border border-white flex flex-col items-center w-full max-w-sm">
                <img src="{{ asset('img/crop-logo.png') }}" alt="Logo Jastip Habibi" class="w-40 sm:w-44 h-auto object-contain mb-5">
                <div class="w-full grid grid-cols-3 gap-2 pt-4 border-t border-[#F0E4D4] text-center">
                  <div>
                    <p class="text-lg font-extrabold text-[#EB7424]">5+</p>
                    <p class="text-[11px] font-medium text-[#6B6661]">Tahun</p>
                  </div>
                  <div>
                    <p class="text-lg font-extrabold text-[#1A1A1A]">6.000+</p>
                    <p class="text-[11px] font-medium text-[#6B6661]">Pelanggan</p>
                  </div>
                  <div>
                    <p class="text-lg font-extrabold text-[#EB7424]">3 Jalur</p>
                    <p class="text-[11px] font-medium text-[#6B6661]">Udara &amp; Laut</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ACTIVE PROMOS SECTION (Tampil untuk customer tanpa login) -->
    @if(isset($promos) && $promos->count() > 0)
      <section id="promo" class="bg-white pb-16 lg:pb-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
              <div class="w-8 h-[3px] bg-[#EB7424] rounded-full mb-3"></div>
              <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1A1A1A] tracking-tight">Promo Spesial Pengiriman</h2>
              <p class="text-sm sm:text-base text-[#6B6661] mt-1.5">
                Kirim paket sesuai syarat berat dan nikmati potongan otomatis yang diterapkan admin saat penimbangan.
              </p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#FDEBD6] text-[#B8500E] text-xs font-bold shrink-0">
              <i class="fas fa-tag text-[#EB7424]"></i> Otomatis saat barang memenuhi syarat
            </span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($promos as $promo)
              @php
                $simType = ((int) $promo->transportation_type === 2) ? 'laut' : 'express';
                $simGrams = max(1000, (int) round(((float) $promo->min_weight) * 1000));
              @endphp
              <div class="relative rounded-3xl p-6 bg-gradient-to-br from-[#FFF9F2] via-[#FFF3E4] to-[#FDE6CC] border border-[#F5CBA3] shadow-[0_14px_34px_-18px_rgba(235,116,36,0.28)] flex flex-col justify-between overflow-hidden">
                <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-[#EB7424]/10 pointer-events-none"></div>

                <div class="relative z-10 space-y-3.5">
                  <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EB7424] text-white text-xs font-extrabold tracking-wide shadow-sm">
                      <i class="fas fa-percent text-[10px]"></i>
                      @if($promo->discount_type === 'percent')
                        HEMAT {{ $promo->discount_value }}%
                      @else
                        HEMAT Rp {{ number_format($promo->discount_value, 0, ',', '.') }}
                      @endif
                    </span>
                    <span class="px-2.5 py-1 rounded-full bg-white/90 text-[#57524D] border border-[#EFE2D2] text-[11px] font-bold">
                      {{ $promo->transport_label }}
                    </span>
                  </div>

                  <div>
                    <h3 class="text-lg font-extrabold text-[#1A1A1A] leading-snug">{{ $promo->name }}</h3>
                    @if($promo->description)
                      <p class="text-xs sm:text-sm text-[#57524D] mt-1 leading-relaxed">{{ $promo->description }}</p>
                    @endif
                  </div>

                  <div class="flex flex-wrap gap-2 pt-1">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/85 text-xs font-bold text-[#1A1A1A] border border-[#EFE2D2]">
                      <i class="fas fa-weight-hanging text-[#EB7424] text-[11px]"></i> {{ $promo->weight_label }}
                    </span>
                    @if($promo->discount_type === 'percent' && $promo->max_discount)
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl bg-white/85 text-xs font-semibold text-[#57524D] border border-[#EFE2D2]">
                        Maks. Rp {{ number_format($promo->max_discount, 0, ',', '.') }}
                      </span>
                    @endif
                  </div>

                  @if($promo->end_date)
                    <p class="text-[11px] font-semibold text-[#9A4810]">
                      <i class="far fa-calendar-alt mr-1"></i> Berlaku hingga {{ \Carbon\Carbon::parse($promo->end_date)->translatedFormat('d F Y') }}
                    </p>
                  @endif
                </div>

                <div class="relative z-10 mt-5 pt-4 border-t border-[#F2D5B7] flex items-center justify-between gap-3">
                  <span class="text-[11px] font-medium text-[#6B6661]">Otomatis saat pengiriman</span>
                  <button type="button" onclick="simulatePromo('{{ $simType }}', {{ $simGrams }})"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#1A1A1A] hover:bg-[#EB7424] text-white text-xs font-bold transition-colors cursor-pointer shrink-0">
                    Simulasikan <i class="fas fa-arrow-right text-[10px]"></i>
                  </button>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    <!-- PRICING & SIMULATOR SECTION (styled with clean reference "Book a Delivery" aesthetic) -->
    <section id="pricing" class="bg-[#FDF9F4] py-16 lg:py-20 border-y border-[#F1E7DA]">
      <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
          <div class="w-8 h-[3px] bg-[#EB7424] rounded-full mx-auto mb-3"></div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1A1A1A] tracking-tight">Harga &amp; Simulasi Ongkir</h2>
          <p class="text-sm sm:text-base text-[#6B6661] mt-2">
            Pilih jalur pengiriman dan masukkan berat paket dalam satuan gram untuk melihat estimasi biaya tanpa pembulatan.
          </p>
        </div>

        <div class="bg-white rounded-3xl shadow-[0_18px_45px_-20px_rgba(24,24,27,0.10)] border border-[#EFE5D8] p-6 sm:p-8 lg:p-10">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Delivery Type Selector -->
            <div class="lg:col-span-5 space-y-3">
              <p class="text-xs font-bold uppercase tracking-wider text-[#8C837A] mb-2">Pilih Jenis Pengiriman</p>

              <button id="tab-express" type="button" onclick="selectType('express')"
                class="tab-btn w-full text-left p-4 rounded-2xl border-2 border-[#EB7424] bg-[#FFF7EF] flex items-center justify-between gap-3 transition-all cursor-pointer">
                <div class="flex items-center gap-3.5">
                  <span class="tab-dot w-5 h-5 rounded-full border-2 border-[#EB7424] bg-[#EB7424] flex items-center justify-center text-white text-[10px] shrink-0">
                    <i class="fas fa-check"></i>
                  </span>
                  <div>
                    <p class="font-bold text-[#1A1A1A] text-base">Udara Express</p>
                    <p class="text-xs text-[#6B6661]">Pengiriman tercepat via udara</p>
                  </div>
                </div>
                <span class="text-sm font-extrabold text-[#EB7424] shrink-0">Rp 110/gr</span>
              </button>

              <button id="tab-reguler" type="button" onclick="selectType('reguler')"
                class="tab-btn w-full text-left p-4 rounded-2xl border border-[#EAE0D2] bg-white hover:border-[#EB7424]/50 flex items-center justify-between gap-3 transition-all cursor-pointer">
                <div class="flex items-center gap-3.5">
                  <span class="tab-dot w-5 h-5 rounded-full border-2 border-[#D6CBC0] bg-white flex items-center justify-center text-transparent text-[10px] shrink-0">
                    <i class="fas fa-check"></i>
                  </span>
                  <div>
                    <p class="font-bold text-[#1A1A1A] text-base">Udara Reguler</p>
                    <p class="text-xs text-[#6B6661]">Pengiriman udara lebih hemat</p>
                  </div>
                </div>
                <span class="text-sm font-extrabold text-[#1A1A1A] shrink-0">Rp 85/gr</span>
              </button>

              <button id="tab-laut" type="button" onclick="selectType('laut')"
                class="tab-btn w-full text-left p-4 rounded-2xl border border-[#EAE0D2] bg-white hover:border-[#EB7424]/50 flex items-center justify-between gap-3 transition-all cursor-pointer">
                <div class="flex items-center gap-3.5">
                  <span class="tab-dot w-5 h-5 rounded-full border-2 border-[#D6CBC0] bg-white flex items-center justify-center text-transparent text-[10px] shrink-0">
                    <i class="fas fa-check"></i>
                  </span>
                  <div>
                    <p class="font-bold text-[#1A1A1A] text-base">Kapal / Laut</p>
                    <p class="text-xs text-[#6B6661]">Ekonomis untuk paket besar</p>
                  </div>
                </div>
                <span class="text-sm font-extrabold text-[#1A1A1A] shrink-0">Rp 14/gr</span>
              </button>
            </div>

            <!-- Right: Calculator Panel -->
            <div class="lg:col-span-7 bg-[#FAF5EE] rounded-2xl p-6 sm:p-7 border border-[#F0E6D8] space-y-6">
              <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-[#EAE0D2]">
                <span class="text-xs font-bold uppercase tracking-wider text-[#8C837A]">Tarif Aktif</span>
                <span id="pricingText" class="text-sm sm:text-base font-extrabold text-[#1A1A1A] bg-white px-4 py-1.5 rounded-full border border-[#EFE5D8]">
                  Rp 110.000 /Kilogram | Rp 110 /Gram
                </span>
              </div>

              <div>
                <label for="weightInput" class="block text-sm font-bold text-[#1A1A1A] mb-2">
                  Simulasikan Berat Paket (Gram)
                </label>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                  <div class="relative flex-1">
                    <input type="number" id="weightInput" min="0" placeholder="Masukkan berat (gram)" value="0"
                      oninput="calculateTotal()"
                      class="w-full h-13 rounded-xl bg-white border border-[#E5D9C8] px-4 pr-16 text-base font-semibold text-[#1A1A1A] focus:outline-none focus:border-[#EB7424] focus:ring-2 focus:ring-[#EB7424]/15">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-[#8C837A]">gram</span>
                  </div>
                  <span id="pricingCalculate" class="text-sm font-bold text-[#6B6661] bg-white px-4 py-3.5 rounded-xl border border-[#EFE5D8] text-center shrink-0">
                    gram x Rp 110
                  </span>
                </div>
                <!-- Quick weight presets -->
                <div class="flex flex-wrap gap-2 mt-3">
                  <button type="button" onclick="setWeight(250)" class="px-3 py-1 rounded-full bg-white hover:bg-[#FDEBD6] text-xs font-semibold text-[#57524D] border border-[#EAE0D2] transition-colors cursor-pointer">250 gr</button>
                  <button type="button" onclick="setWeight(500)" class="px-3 py-1 rounded-full bg-white hover:bg-[#FDEBD6] text-xs font-semibold text-[#57524D] border border-[#EAE0D2] transition-colors cursor-pointer">500 gr</button>
                  <button type="button" onclick="setWeight(1000)" class="px-3 py-1 rounded-full bg-white hover:bg-[#FDEBD6] text-xs font-semibold text-[#57524D] border border-[#EAE0D2] transition-colors cursor-pointer">1.000 gr (1 kg)</button>
                  <button type="button" onclick="setWeight(5000)" class="px-3 py-1 rounded-full bg-white hover:bg-[#FDEBD6] text-xs font-semibold text-[#57524D] border border-[#EAE0D2] transition-colors cursor-pointer">5.000 gr (5 kg)</button>
                </div>
              </div>

              <!-- Info Promo Hemat di Simulasi (muncul otomatis saat berat memenuhi syarat promo) -->
              <div id="promoSavingsBanner" class="hidden rounded-2xl bg-[#ECFDF5] border border-[#A7F3D0] px-4 py-3 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 text-xs sm:text-sm font-bold text-[#065F46]">
                  <span class="w-7 h-7 rounded-full bg-[#10B981] text-white flex items-center justify-center shrink-0">
                    <i class="fas fa-tag text-[11px]"></i>
                  </span>
                  <span id="promoSavingsLabel">Promo aktif diterapkan!</span>
                </div>
                <span id="promoSavingsBadge" class="px-3 py-1 rounded-full bg-[#10B981] text-white text-xs font-extrabold">
                  Hemat 0%
                </span>
              </div>

              <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-2">
                <div class="flex-1 bg-[#1A1A1A] rounded-2xl px-6 py-4 flex items-center justify-between gap-3">
                  <div>
                    <span class="text-xs font-medium text-[#A8A29E] uppercase tracking-wider block">Estimasi Total</span>
                    <span id="originalPriceStrike" class="hidden text-xs text-[#A8A29E] line-through">Rp 0</span>
                  </div>
                  <span id="totalPrice" class="text-2xl sm:text-3xl font-extrabold text-white">Rp 0</span>
                </div>
                <button type="button" onclick="calculateTotal()"
                  class="px-8 py-4 rounded-2xl bg-[#EB7424] hover:bg-[#D46216] text-white font-bold text-base shadow-md shadow-orange-500/25 transition-all cursor-pointer shrink-0">
                  Hitung <i class="fas fa-arrow-right ml-1.5 text-sm"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- PANDUAN PENGIRIMAN & ALAMAT GUDANG (Tabs Jakarta-Merauke & Merauke-Jakarta) -->
    <section id="panduan" class="bg-white py-16 lg:py-20"
      x-data="{ tab: 'jakarta', copied: '' }"
      x-on:switch-route-tab.window="tab = $event.detail">
      <div class="max-w-5xl mx-auto px-5 sm:px-8">
        <div class="text-center max-w-2xl mx-auto mb-8">
          <div class="w-8 h-[3px] bg-[#EB7424] rounded-full mx-auto mb-3"></div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1A1A1A] tracking-tight">Panduan &amp; Alamat Pengiriman</h2>
          <p class="text-sm sm:text-base text-[#6B6661] mt-2">
            Ikuti langkah pengiriman sesuai rute tujuan Anda di bawah ini.
          </p>
        </div>

        <!-- Route Pill Tabs -->
        <div class="flex justify-center mb-8">
          <div class="inline-flex bg-[#FAF5EE] p-1.5 rounded-full border border-[#EFE5D8]">
            <button type="button" @click="tab = 'jakarta'"
              :class="tab === 'jakarta' ? 'bg-[#EB7424] text-white shadow-sm' : 'text-[#57524D] hover:text-[#1A1A1A]'"
              class="px-6 py-2.5 rounded-full text-sm font-bold transition-all cursor-pointer">
              Jakarta – Merauke
            </button>
            <button type="button" @click="tab = 'merauke'"
              :class="tab === 'merauke' ? 'bg-[#EB7424] text-white shadow-sm' : 'text-[#57524D] hover:text-[#1A1A1A]'"
              class="px-6 py-2.5 rounded-full text-sm font-bold transition-all cursor-pointer">
              Merauke – Jakarta
            </button>
          </div>
        </div>

        <!-- Tab: Jakarta - Merauke -->
        <div x-show="tab === 'jakarta'" x-transition class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Card 1: Menggunakan E-commerce -->
          <div class="bg-[#FAF5EE] rounded-3xl p-6 sm:p-7 border border-[#EFE5D8] flex flex-col justify-between space-y-5">
            <div class="space-y-4">
              <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center shrink-0">
                    <i class="fas fa-shopping-bag"></i>
                  </div>
                  <h3 class="text-lg font-extrabold text-[#1A1A1A]">Menggunakan E-commerce</h3>
                </div>
              </div>

              <div class="flex flex-wrap gap-2">
                <span class="text-xs font-semibold text-white px-3 py-1 bg-[#EE4D2D] rounded-full">Shopee</span>
                <span class="text-xs font-semibold text-white px-3 py-1 bg-[#03AC0E] rounded-full">Tokopedia</span>
                <span class="text-xs font-semibold text-white px-3 py-1 bg-[#6C2BD9] rounded-full">Lazada</span>
                <span class="text-xs font-semibold text-white px-3 py-1 bg-[#27272A] rounded-full">Lainnya..</span>
              </div>

              <div class="text-sm text-[#4B443E] space-y-2.5 leading-relaxed">
                <p>
                  Gunakan nama pengirim:
                  <span class="inline-block mt-1 font-bold text-[#B8500E] bg-[#FDEBD6] px-3 py-1 rounded-lg">
                    Namamu express/reguler/laut
                  </span>
                </p>
                <p>Rubah lokasi pengiriman pada alamat berikut:</p>
              </div>

              <div class="bg-white rounded-2xl p-4 border border-[#EB7424]/25 space-y-2">
                <div class="flex items-start justify-between gap-2">
                  <p class="font-bold text-sm text-[#EB7424]">Ruko Warna Ungu, Ruko Puri Beta 2</p>
                  <button type="button"
                    @click="navigator.clipboard.writeText('Ruko Warna Ungu, Ruko Puri Beta 2, Jl. Puri Beta Sel. Raya, Jl. Taman Buah Raya No.65, RT.003/RW.013, Larangan Utara, Larangan, Kota Tangerang, Banten 15154'); copied = 'ecom'; setTimeout(() => copied = '', 2000)"
                    class="text-xs font-semibold text-[#6B6661] hover:text-[#EB7424] inline-flex items-center gap-1 shrink-0 cursor-pointer">
                    <i class="far fa-copy"></i>
                    <span x-text="copied === 'ecom' ? 'Disalin!' : 'Salin'"></span>
                  </button>
                </div>
                <p class="text-xs sm:text-sm text-[#4B443E] leading-relaxed">
                  Jl. Puri Beta Sel. Raya, Jl. Taman Buah Raya No.65, RT.003/RW.013, Larangan Utara, Larangan, Kota Tangerang, Banten 15154
                </p>
              </div>
            </div>

            <div class="pt-3 border-t border-[#EAE0D2] text-sm text-[#4B443E]">
              Silakan lakukan konfirmasi pengiriman melalui WhatsApp ke nomor:
              <a href="https://wa.me/6282238679940" target="_blank" rel="noopener noreferrer"
                class="font-bold text-[#EB7424] hover:underline whitespace-nowrap">
                +62 822-3867-9940
              </a>
            </div>
          </div>

          <!-- Card 2: Tanpa E-commerce -->
          <div class="bg-[#FAF5EE] rounded-3xl p-6 sm:p-7 border border-[#EFE5D8] flex flex-col justify-between space-y-5">
            <div class="space-y-4">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center shrink-0">
                  <i class="fas fa-box"></i>
                </div>
                <h3 class="text-lg font-extrabold text-[#1A1A1A]">Tanpa E-commerce</h3>
              </div>

              <p class="text-sm text-[#4B443E] leading-relaxed">
                Ingin kirim paket pribadi, oleh-oleh, atau barang langsung tanpa marketplace? Kirim barangmu ke lokasi gudang berikut:
              </p>

              <div class="bg-white rounded-2xl p-4 border border-[#EB7424]/25 space-y-2">
                <div class="flex items-start justify-between gap-2">
                  <p class="font-bold text-sm text-[#EB7424]">Ruko Warna Ungu, Ruko Puri Beta 2</p>
                  <button type="button"
                    @click="navigator.clipboard.writeText('Ruko Warna Ungu, Ruko Puri Beta 2, Jl. Puri Beta Sel. Raya, Jl. Taman Buah Raya No.65, RT.003/RW.013, Larangan Utara, Larangan, Kota Tangerang, Banten 15154'); copied = 'direct'; setTimeout(() => copied = '', 2000)"
                    class="text-xs font-semibold text-[#6B6661] hover:text-[#EB7424] inline-flex items-center gap-1 shrink-0 cursor-pointer">
                    <i class="far fa-copy"></i>
                    <span x-text="copied === 'direct' ? 'Disalin!' : 'Salin'"></span>
                  </button>
                </div>
                <p class="text-xs sm:text-sm text-[#4B443E] leading-relaxed">
                  Jl. Puri Beta Sel. Raya, Jl. Taman Buah Raya No.65, RT.003/RW.013, Larangan Utara, Larangan, Kota Tangerang, Banten 15154
                </p>
              </div>
            </div>

            <div class="pt-3 border-t border-[#EAE0D2] text-sm text-[#4B443E]">
              Silakan lakukan konfirmasi pengiriman melalui WhatsApp ke nomor:
              <a href="https://wa.me/6282238679940" target="_blank" rel="noopener noreferrer"
                class="font-bold text-[#EB7424] hover:underline whitespace-nowrap">
                +62 822-3867-9940
              </a>
            </div>
          </div>
        </div>

        <!-- Tab: Merauke - Jakarta -->
        <div x-show="tab === 'merauke'" x-cloak x-transition>
          <div class="bg-[#FAF5EE] rounded-3xl p-6 sm:p-8 border border-[#EFE5D8] space-y-5">
            <div class="flex items-center gap-3.5">
              <div class="w-12 h-12 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center text-lg shrink-0">
                <i class="fas fa-truck-fast"></i>
              </div>
              <div>
                <h3 class="text-xl font-extrabold text-[#1A1A1A]">Pengiriman Kendaraan (Merauke – Jakarta)</h3>
                <p class="text-xs text-[#6B6661]">Layanan ekspedisi kendaraan menuju Pulau Jawa</p>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-[#EFE5D8] text-sm sm:text-base text-[#4B443E] space-y-4 leading-relaxed">
              <p>
                Barang akan dikirim menuju pulau Jawa setelah konfirmasi diterima. Mohon pastikan alamat penerima dan kontak tersedia dengan jelas.
              </p>
              <p>
                Untuk pengiriman kendaraan, biaya dan prosedur pengiriman akan disesuaikan berdasarkan
                <strong class="text-[#1A1A1A]">tipe kendaraan</strong> dan <strong class="text-[#1A1A1A]">kapasitas mesin (CC)</strong>.
              </p>
              <p>
                Pengiriman akan diproses dalam waktu yang ditentukan oleh jasa ekspedisi setelah proses validasi dan konfirmasi selesai.
              </p>
            </div>

            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-2">
              <p class="text-sm text-[#4B443E]">
                Hubungi customer service untuk rincian biaya dan estimasi waktu pengiriman kendaraan:
              </p>
              <a href="https://wa.me/6282238679940" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white text-sm font-semibold shadow-sm shrink-0 transition-all">
                <i class="fab fa-whatsapp text-base"></i> +62 822-3867-9940
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CEK RESI SECTION (mirrors reference "Track Your Package" card) -->
    <section id="resi" class="bg-[#FDF9F4] py-16 lg:py-20 border-t border-[#F1E7DA]">
      <div class="max-w-4xl mx-auto px-5 sm:px-8">
        <div class="bg-white rounded-3xl p-7 sm:p-10 shadow-[0_18px_45px_-20px_rgba(24,24,27,0.10)] border border-[#EFE5D8]">
          <div class="text-center max-w-xl mx-auto mb-7">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FDEBD6] text-[#B8500E] text-xs font-bold uppercase tracking-wider mb-3">
              <i class="fas fa-radar text-[11px]"></i> Lacak Paket
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1A1A1A] tracking-tight">Cek Resi Paket Anda</h2>
            <p class="text-sm sm:text-base text-[#6B6661] mt-2">
              Terima kasih telah mempercayakan paket Anda pada pengiriman kami. Silakan masukkan nomor resi paket Anda pada form di bawah.
            </p>
          </div>

          <form onsubmit="event.preventDefault(); cekResi('resiInput');"
            class="bg-[#FAF5EE] p-2 rounded-full border border-[#EAE0D2] flex items-center gap-2 max-w-2xl mx-auto">
            <div class="pl-4 text-[#EB7424]"><i class="fas fa-search"></i></div>
            <input id="resiInput" type="text"
              class="w-full bg-transparent py-2.5 px-2 text-sm sm:text-base text-[#1A1A1A] placeholder-[#9C948C] focus:outline-none"
              placeholder="Masukkan Nomor Resi">
            <button type="submit"
              class="px-7 sm:px-9 py-3 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white text-sm font-bold shadow-sm transition-all cursor-pointer shrink-0">
              Cek Resi
            </button>
          </form>

          <!-- Visual Tracking Steps (mirrors reference timeline) -->
          <div class="mt-9 pt-7 border-t border-[#F2E9DD] grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
            <div class="flex flex-col items-center">
              <div class="w-10 h-10 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center mb-2">
                <i class="fas fa-box-archive text-sm"></i>
              </div>
              <p class="text-xs font-bold text-[#1A1A1A]">Barang Diterima</p>
              <p class="text-[11px] text-[#78716C] mt-0.5">Gudang asal</p>
            </div>
            <div class="flex flex-col items-center">
              <div class="w-10 h-10 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center mb-2">
                <i class="fas fa-boxes-packing text-sm"></i>
              </div>
              <p class="text-xs font-bold text-[#1A1A1A]">Packing Paket</p>
              <p class="text-[11px] text-[#78716C] mt-0.5">Timbang berat aktual</p>
            </div>
            <div class="flex flex-col items-center">
              <div class="w-10 h-10 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center mb-2">
                <i class="fas fa-plane-up text-sm"></i>
              </div>
              <p class="text-xs font-bold text-[#1A1A1A]">Dalam Pengiriman</p>
              <p class="text-[11px] text-[#78716C] mt-0.5">Udara / Kapal Laut</p>
            </div>
            <div class="flex flex-col items-center">
              <div class="w-10 h-10 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center mb-2">
                <i class="fas fa-circle-check text-sm"></i>
              </div>
              <p class="text-xs font-bold text-[#1A1A1A]">Paket Sampai</p>
              <p class="text-[11px] text-[#78716C] mt-0.5">Siap diterima</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ULASAN / TESTIMONIALS SECTION -->
    <section id="ulasan" class="bg-white py-16 lg:py-20">
      <div class="max-w-7xl mx-auto px-5 sm:px-8">
        @php
          $blockedWords = [
              // Keterlambatan
              'telat',
              'terlambat',
              'keterlambatan',
              'lambat',
              'lama',
              'sangat lama',
              'lama sekali',
              'lama banget',
              'belum sampai',
              'belum tiba',
              'belum diterima',
              'belum datang',

              // Pertanyaan pengiriman
              'kapan sampai',
              'kapan tiba',
              'kapan datang',
              'kapan dikirim',
              'kapan diantar',
              'kapan nyampe',
              'kapan sampai ya',
              'kok belum sampai',
              'kok belum datang',
              'kok belum diterima',

              // Estimasi
              'estimasi',
              'estimasi sampai',
              'estimasi tiba',
              'estimasi pengiriman',
              'estimasi kedatangan',
              'perkiraan sampai',
              'perkiraan tiba',

              // Kendala
              'kendala',
              'kendalanya',
              'masalah',
              'hambatan',
              'terkendala',

              // Pengiriman
              'pengiriman lama',
              'pengiriman lambat',
              'pengiriman telat',
              'pengiriman terlambat',
              'paket lama',
              'paket telat',
              'paket terlambat',
              'barang lama',
              'barang telat',
              'barang terlambat',

              // Kurir
              'kurir lama',
              'kurir telat',
              'kurir terlambat',
              'kurir lambat',
              'ekspedisi lama',
              'ekspedisi telat',
              'ekspedisi terlambat',

              // Variasi bahasa sehari-hari
              'nyampe',
              'ga nyampe',
              'gak nyampe',
              'nggak nyampe',
              'belum nyampe',
              'belom nyampe',
              'belom sampai',
              'ga sampai',
              'gak sampai',
              'nggak sampai',
              'kok lama',
              'nunggu lama',
              'nunggu',
              'menunggu',
              'waiting',
          ];

          $filteredRatings = $ratings->filter(function ($r) use ($blockedWords) {
              return $r->rating > 3 &&
                  !\Illuminate\Support\Str::contains(
                      \Illuminate\Support\Str::lower($r->ulasan ?? ''),
                      $blockedWords
                  );
          });
          $avg = $ratings->filter(fn($r) => $r->rating > 3)->avg('rating') ?? 0;
        @endphp

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
          <div>
            <div class="w-8 h-[3px] bg-[#EB7424] rounded-full mb-3"></div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1A1A1A] tracking-tight">Ulasan Pelanggan Kami</h2>
            <div class="flex flex-wrap items-center gap-3 mt-2.5">
              <div class="flex items-center gap-1 text-lg">
                @for ($i = 1; $i <= 5; $i++)
                  @if ($i <= floor($avg))
                    <i class="text-[#F59E0B] fas fa-star"></i>
                  @elseif ($avg > 0 && $i - $avg < 1)
                    <i class="text-[#F59E0B] fas fa-star-half-alt"></i>
                  @else
                    <i class="text-[#E5DDD3] fas fa-star"></i>
                  @endif
                @endfor
              </div>
              <span class="text-sm font-semibold text-[#57524D]">
                {{ number_format($avg, 1) }} dari {{ $ratings->count() }} Ulasan
              </span>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <button type="button" onclick="semuaulasan()"
              class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#1A1A1A] hover:bg-[#EB7424] text-white text-sm font-semibold transition-colors cursor-pointer">
              <i class="fas fa-star text-xs text-[#F59E0B]"></i> Semua Ulasan
            </button>
          </div>
        </div>

        <!-- Testimonials Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
          @if($filteredRatings->count() > 0)
            @foreach ($filteredRatings->take(10) as $rating)
              <div class="soft-card rounded-2xl p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                  <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 rounded-full bg-[#FDEBD6] text-[#EB7424] font-bold text-sm flex items-center justify-center uppercase shrink-0">
                        {{ mb_substr($rating->nama ?? 'C', 0, 1) }}
                      </div>
                      <div>
                        <p class="text-sm font-bold text-[#1A1A1A]">{{ $rating->nama ?? 'Customer' }}</p>
                        <p class="text-xs text-[#78716C]">{{ $rating->pekerjaan ?? '-' }}</p>
                      </div>
                    </div>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white text-xs font-bold text-[#1A1A1A] border border-[#EFE5D8]">
                      <i class="fas fa-star text-[#F59E0B] text-[11px]"></i> {{ $rating->rating }}
                    </span>
                  </div>
                  <p class="text-sm text-[#4B443E] leading-relaxed">
                    "{{ $rating->ulasan }}"
                  </p>
                </div>
              </div>
            @endforeach
          @else
            <!-- Fallback Testimonials (preserved from existing content) -->
            <div class="soft-card rounded-2xl p-6 flex flex-col justify-between space-y-4">
              <div class="space-y-3">
                <div class="flex items-center justify-between gap-2">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#FDEBD6] text-[#EB7424] font-bold text-sm flex items-center justify-center">C</div>
                    <div>
                      <p class="text-sm font-bold text-[#1A1A1A]">Customers</p>
                      <p class="text-xs text-[#78716C]">Ibu Rumah Tangga</p>
                    </div>
                  </div>
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white text-xs font-bold text-[#1A1A1A] border border-[#EFE5D8]">
                    <i class="fas fa-star text-[#F59E0B] text-[11px]"></i> 5.0
                  </span>
                </div>
                <p class="text-sm text-[#4B443E] leading-relaxed">
                  "Sekarang saya bisa menghemat pengeluaran saya kalau kirim barang kecil."
                </p>
              </div>
            </div>

            <div class="soft-card rounded-2xl p-6 flex flex-col justify-between space-y-4">
              <div class="space-y-3">
                <div class="flex items-center justify-between gap-2">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#FDEBD6] text-[#EB7424] font-bold text-sm flex items-center justify-center">C</div>
                    <div>
                      <p class="text-sm font-bold text-[#1A1A1A]">Customers</p>
                      <p class="text-xs text-[#78716C]">Olshop</p>
                    </div>
                  </div>
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white text-xs font-bold text-[#1A1A1A] border border-[#EFE5D8]">
                    <i class="fas fa-star text-[#F59E0B] text-[11px]"></i> 5.0
                  </span>
                </div>
                <p class="text-sm text-[#4B443E] leading-relaxed">
                  "Sebelum ada Jastip Habibi, saya selalu rugi kalau kirim barang kecil. Sekarang bisa hemat!"
                </p>
              </div>
            </div>

            <div class="soft-card rounded-2xl p-6 flex flex-col justify-between space-y-4">
              <div class="space-y-3">
                <div class="flex items-center justify-between gap-2">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#FDEBD6] text-[#EB7424] font-bold text-sm flex items-center justify-center">C</div>
                    <div>
                      <p class="text-sm font-bold text-[#1A1A1A]">Customer</p>
                      <p class="text-xs text-[#78716C]">Mahasiswa</p>
                    </div>
                  </div>
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white text-xs font-bold text-[#1A1A1A] border border-[#EFE5D8]">
                    <i class="fas fa-star text-[#F59E0B] text-[11px]"></i> 5.0
                  </span>
                </div>
                <p class="text-sm text-[#4B443E] leading-relaxed">
                  "Saya sering kirim barang dari Jawa, Jastip Habibi bikin saya bisa kirim barang kecil tanpa rugi."
                </p>
              </div>
            </div>
          @endif
        </div>
      </div>
    </section>

    <!-- Popup Modal Semua Ulasan -->
    <div id="popupModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
      <div class="bg-[#FDF9F4] rounded-3xl max-w-xl w-full p-6 shadow-2xl border border-[#EFE5D8] relative">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-[#EAE0D2]">
          <h3 class="text-lg font-extrabold text-[#1A1A1A]">Semua Ulasan Pelanggan</h3>
          <button type="button" onclick="closePopup()"
            class="w-9 h-9 rounded-full bg-white hover:bg-[#EB7424] text-[#44403C] hover:text-white border border-[#EAE0D2] flex items-center justify-center transition-colors cursor-pointer">
            <i class="fas fa-times"></i>
          </button>
        </div>

        <div class="space-y-3 max-h-[70vh] overflow-y-auto pr-1">
          @forelse ($filteredRatings->take(10) as $rating)
            <div class="bg-white rounded-2xl p-4 border border-[#EFE5D8] space-y-2">
              <div class="flex items-center justify-between">
                <div>
                  <span class="font-bold text-sm text-[#1A1A1A]">{{ $rating->nama ?? 'Customer' }}</span>
                  <span class="text-xs text-[#78716C] block">{{ $rating->pekerjaan ?? '-' }}</span>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#FFF7EF] text-xs font-bold text-[#EB7424]">
                  <i class="fas fa-star text-[#F59E0B]"></i> {{ $rating->rating }}
                </span>
              </div>
              <p class="text-sm text-[#4B443E] leading-relaxed">{{ $rating->ulasan }}</p>
            </div>
          @empty
            <p class="text-center text-sm text-[#78716C] py-8">Belum ada ulasan tambahan.</p>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Popup Form Tulis Ulasan (kept compatible with route('rating.store')) -->
    <div id="popup-ulasan" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
      <div class="bg-white rounded-3xl shadow-2xl p-6 sm:p-7 w-full max-w-lg relative border border-[#EFE5D8]">
        <button type="button" onclick="togglePopup()"
          class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#FAF5EE] hover:bg-[#EB7424] text-[#44403C] hover:text-white flex items-center justify-center transition-colors cursor-pointer">
          <i class="fas fa-times"></i>
        </button>

        <h2 class="text-xl font-extrabold text-[#1A1A1A] mb-5 text-center">Tulis Ulasan Anda</h2>

        <form action="{{ route('rating.store') }}" method="POST" class="space-y-4">
          @csrf
          <div>
            <div id="rating-stars" class="star-rating text-[#F59E0B] text-3xl space-x-1.5 text-center cursor-pointer">
              <i class="fas fa-star" data-value="1"></i>
              <i class="fas fa-star" data-value="2"></i>
              <i class="fas fa-star" data-value="3"></i>
              <i class="fas fa-star" data-value="4"></i>
              <i class="fas fa-star" data-value="5"></i>
            </div>
            <input type="hidden" name="rating" id="rating-value" value="5">
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#6B6661] mb-1.5">Nama (opsional)</label>
            <input type="text" name="nama" class="w-full border border-[#E5D9C8] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#EB7424]" required>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#6B6661] mb-1.5">Pekerjaan (opsional)</label>
            <input type="text" name="pekerjaan" class="w-full border border-[#E5D9C8] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#EB7424]" required>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#6B6661] mb-1.5">Ulasan</label>
            <textarea name="ulasan" rows="4" class="w-full border border-[#E5D9C8] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#EB7424]" required></textarea>
          </div>

          <button type="submit"
            class="w-full bg-[#EB7424] hover:bg-[#D46216] text-white font-bold py-3 rounded-full shadow-md shadow-orange-500/20 transition-all cursor-pointer">
            Kirim Ulasan
          </button>
        </form>
      </div>
    </div>
  </main>

  <!-- DARK CHARCOAL FOOTER (exact visual style from reference image) -->
  <footer class="bg-[#161616] text-[#D6D3D1] relative overflow-hidden">
    <!-- Subtle decorative orange curves bottom-right like reference -->
    <svg class="absolute bottom-0 right-0 w-72 h-40 opacity-40 pointer-events-none" viewBox="0 0 320 180" fill="none">
      <path d="M20 180 C90 110, 190 140, 320 40" stroke="#EB7424" stroke-width="1.5" />
      <path d="M70 180 C140 125, 220 145, 320 75" stroke="#EB7424" stroke-width="1" stroke-opacity="0.6" />
    </svg>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 pt-14 pb-10 relative z-10">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-10 border-b border-white/10">
        <!-- Brand Column -->
        <div class="lg:col-span-3 space-y-4">
          <div class="inline-block bg-white/95 px-3.5 py-2 rounded-xl">
            <img src="{{ asset('img/logo-jastip.png') }}" alt="Jastip Habibi" class="h-8 w-auto object-contain">
          </div>
          <p class="text-xs text-[#A8A29E] leading-relaxed">
            Pengiriman Termurah se-Papua. Bayar sesuai berat aktual, tanpa pembulatan dan tanpa drama.
          </p>
          <div class="flex items-center gap-3 pt-1">
            <a href="https://wa.me/6282238679940" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"
              class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#EB7424] text-white flex items-center justify-center text-sm transition-colors">
              <i class="fab fa-whatsapp"></i>
            </a>
            <a href="https://www.instagram.com/bomidev_/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
              class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#EB7424] text-white flex items-center justify-center text-sm transition-colors">
              <i class="fab fa-instagram"></i>
            </a>
          </div>
        </div>

        <!-- Layanan Column -->
        <div class="lg:col-span-3 space-y-3">
          <h3 class="text-sm font-bold text-white">Layanan</h3>
          <ul class="space-y-2 text-xs text-[#A8A29E]">
            <li><a href="#panduan" class="hover:text-[#EB7424] transition-colors">Pengiriman Paket Jakarta – Merauke</a></li>
            <li><a href="#pricing" class="hover:text-[#EB7424] transition-colors">Pengiriman tanpa pembulatan</a></li>
            <li><a href="#services" class="hover:text-[#EB7424] transition-colors">Packing Paket</a></li>
            <li><a href="#resi" class="hover:text-[#EB7424] transition-colors">Tracking Resi</a></li>
          </ul>
        </div>

        <!-- Alamat Column -->
        <div class="lg:col-span-3 space-y-3">
          <h3 class="text-sm font-bold text-white">Alamat Gudang</h3>
          <div class="space-y-3 text-xs text-[#A8A29E] leading-relaxed">
            <div>
              <p class="font-semibold text-white/90 mb-0.5">Jakarta:</p>
              <p>Ruko Warna Ungu, Ruko Puri Beta 2, Jl. Puri Beta Sel. Raya, Jl. Taman Buah Raya No.65, RT.003/RW.013, North Larangan, Larangan, Tangerang City, Banten 15154</p>
            </div>
            <div>
              <p class="font-semibold text-white/90 mb-0.5">Merauke:</p>
              <p>Jl Gak, Kel. Bambu Pemali, 99616</p>
            </div>
          </div>
        </div>

        <!-- Kontak & Quick Track Column (mirrors reference newsletter pill) -->
        <div class="lg:col-span-3 space-y-3">
          <h3 class="text-sm font-bold text-white">Kontak &amp; Lacak Cepat</h3>
          <p class="text-xs text-[#A8A29E]">
            Telepon / WhatsApp:
            <a href="https://wa.me/6282238679940" target="_blank" rel="noopener noreferrer" class="text-white font-semibold hover:text-[#EB7424] transition-colors">
              +62 822-3867-9940
            </a>
          </p>
          <form onsubmit="event.preventDefault(); cekResi('footerResiInput');"
            class="mt-3 flex items-center bg-white/5 border border-white/15 rounded-full p-1 pl-4">
            <input id="footerResiInput" type="text" placeholder="Masukkan no. resi..."
              class="w-full bg-transparent text-xs text-white placeholder-[#78716C] focus:outline-none">
            <button type="submit" aria-label="Cek Resi"
              class="w-8 h-8 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white flex items-center justify-center shrink-0 transition-colors cursor-pointer">
              <i class="fas fa-arrow-right text-xs"></i>
            </button>
          </form>
        </div>
      </div>

      <!-- Bottom Copyright Bar -->
      <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#8C857F]">
        <p>&copy; 2020-{{ date('Y') }} Jastip Habibi. All Rights Reserved.</p>
        <p>
          Dikembangkan oleh:
          <a href="https://www.instagram.com/bomidev_/" target="_blank" rel="noopener noreferrer" class="text-[#EB7424] hover:underline font-medium">
            BomiDev
          </a>
        </p>
      </div>
    </div>
  </footer>

  <script>
    function cekResi(inputId = 'resiInput') {
      const inputEl = document.getElementById(inputId);
      const resi = inputEl ? inputEl.value.trim() : '';
      if (resi) {
        const baseUrl = "{{ url('/paket-new') }}";
        const url = `${baseUrl}/${encodeURIComponent(resi)}`;
        window.open(url, '_blank');
      } else {
        alert('Mohon masukkan nomor resi terlebih dahulu.');
        if (inputEl) inputEl.focus();
      }
    }

    function semuaulasan() {
      document.getElementById('popupModal').classList.remove('hidden');
    }

    function closePopup() {
      document.getElementById('popupModal').classList.add('hidden');
    }

    function togglePopup() {
      document.getElementById('popup-ulasan').classList.toggle('hidden');
    }

    // Close modals when clicking backdrop
    ['popupModal', 'popup-ulasan'].forEach(id => {
      const modal = document.getElementById(id);
      if (modal) {
        modal.addEventListener('click', (e) => {
          if (e.target === modal) modal.classList.add('hidden');
        });
      }
    });

    // Interactive Rating Stars
    const stars = document.querySelectorAll('#rating-stars i');
    const ratingValue = document.getElementById('rating-value');
    stars.forEach(star => {
      star.addEventListener('click', () => {
        const rating = Number(star.getAttribute('data-value'));
        ratingValue.value = rating;
        stars.forEach(s => {
          const val = Number(s.getAttribute('data-value'));
          s.classList.toggle('text-[#F59E0B]', val <= rating);
          s.classList.toggle('text-gray-300', val > rating);
        });
      });
    });

    // Pricing Calculator (exact rates preserved + live public promo savings)
    const publicPromos = @json($promos ?? []);
    let currentServiceType = 'express';
    let pricePerGram = 110;
    let pricePerKilogram = 110000;

    function chooseService(type) {
      selectType(type);
      const pricingSection = document.getElementById('pricing');
      if (pricingSection) {
        pricingSection.scrollIntoView({ behavior: 'smooth' });
      }
    }

    function simulatePromo(type, grams) {
      selectType(type);
      setWeight(grams);
      const pricingSection = document.getElementById('pricing');
      if (pricingSection) {
        pricingSection.scrollIntoView({ behavior: 'smooth' });
      }
    }

    function setWeight(grams) {
      const input = document.getElementById('weightInput');
      if (input) {
        input.value = grams;
        calculateTotal();
      }
    }

    function selectType(type) {
      currentServiceType = type;
      document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('border-2', 'border-[#EB7424]', 'bg-[#FFF7EF]');
        btn.classList.add('border', 'border-[#EAE0D2]', 'bg-white');
        const dot = btn.querySelector('.tab-dot');
        if (dot) {
          dot.classList.remove('border-[#EB7424]', 'bg-[#EB7424]', 'text-white');
          dot.classList.add('border-[#D6CBC0]', 'bg-white', 'text-transparent');
        }
      });

      const selectedTab = document.getElementById('tab-' + type);
      if (selectedTab) {
        selectedTab.classList.remove('border', 'border-[#EAE0D2]', 'bg-white');
        selectedTab.classList.add('border-2', 'border-[#EB7424]', 'bg-[#FFF7EF]');
        const dot = selectedTab.querySelector('.tab-dot');
        if (dot) {
          dot.classList.remove('border-[#D6CBC0]', 'bg-white', 'text-transparent');
          dot.classList.add('border-[#EB7424]', 'bg-[#EB7424]', 'text-white');
        }
      }

      const pricingText = document.getElementById('pricingText');
      const pricingCalculate = document.getElementById('pricingCalculate');

      switch (type) {
        case 'express':
          pricePerKilogram = 110000;
          pricePerGram = 110;
          pricingText.textContent = 'Rp 110.000 /Kilogram | Rp 110 /Gram';
          pricingCalculate.textContent = 'gram x Rp 110';
          break;
        case 'reguler':
          pricePerKilogram = 85000;
          pricePerGram = 85;
          pricingText.textContent = 'Rp 85.000 /Kilogram | Rp 85 /Gram';
          pricingCalculate.textContent = 'gram x Rp 85';
          break;
        case 'laut':
          pricePerKilogram = 14000;
          pricePerGram = 14;
          pricingText.textContent = 'Rp 14.000 /Kilogram | Rp 14 /Gram';
          pricingCalculate.textContent = 'gram x Rp 14';
          break;
      }

      calculateTotal();
    }

    function findBestPromoForCalc(weightGrams, baseTotal) {
      if (!Array.isArray(publicPromos) || publicPromos.length === 0 || baseTotal <= 0) {
        return null;
      }
      const weightKg = weightGrams / 1000;
      const transportType = currentServiceType === 'laut' ? 2 : 1;
      let best = null;

      publicPromos.forEach(p => {
        const transportOk = !p.transportation_type || Number(p.transportation_type) === transportType;
        const minOk = weightKg >= Number(p.min_weight || 0);
        const maxOk = (p.max_weight === null || p.max_weight === '' || typeof p.max_weight === 'undefined')
          ? true
          : weightKg <= Number(p.max_weight);

        if (!transportOk || !minOk || !maxOk) return;

        let amount = 0;
        if (p.discount_type === 'percent') {
          amount = Math.round(baseTotal * (Number(p.discount_value) / 100));
          if (p.max_discount && Number(p.max_discount) > 0) {
            amount = Math.min(amount, Number(p.max_discount));
          }
        } else {
          amount = Number(p.discount_value);
        }
        amount = Math.max(0, Math.min(amount, baseTotal));
        const percent = baseTotal > 0 ? Math.round((amount / baseTotal) * 1000) / 10 : 0;

        if (!best || amount > best.amount) {
          best = { promo: p, amount, percent };
        }
      });

      return best;
    }

    function calculateTotal() {
      const weight = parseFloat(document.getElementById('weightInput').value);
      const totalPriceEl = document.getElementById('totalPrice');
      const strikeEl = document.getElementById('originalPriceStrike');
      const bannerEl = document.getElementById('promoSavingsBanner');
      const labelEl = document.getElementById('promoSavingsLabel');
      const badgeEl = document.getElementById('promoSavingsBadge');

      if (isNaN(weight) || weight <= 0) {
        totalPriceEl.textContent = 'Rp 0';
        if (strikeEl) strikeEl.classList.add('hidden');
        if (bannerEl) bannerEl.classList.add('hidden');
        return;
      }

      const baseTotal = Math.round(weight * pricePerGram);
      const best = findBestPromoForCalc(weight, baseTotal);

      if (best && best.amount > 0) {
        const finalTotal = Math.max(0, baseTotal - best.amount);
        totalPriceEl.textContent = `Rp ${finalTotal.toLocaleString('id-ID')}`;
        if (strikeEl) {
          strikeEl.textContent = `Rp ${baseTotal.toLocaleString('id-ID')}`;
          strikeEl.classList.remove('hidden');
        }
        if (bannerEl && labelEl && badgeEl) {
          labelEl.textContent = `${best.promo.name} (-Rp ${best.amount.toLocaleString('id-ID')})`;
          badgeEl.textContent = `Hemat ${best.percent}%`;
          bannerEl.classList.remove('hidden');
        }
      } else {
        totalPriceEl.textContent = `Rp ${baseTotal.toLocaleString('id-ID')}`;
        if (strikeEl) strikeEl.classList.add('hidden');
        if (bannerEl) bannerEl.classList.add('hidden');
      }
    }

    window.addEventListener('DOMContentLoaded', () => {
      selectType('express');
    });
  </script>
</body>

</html>
