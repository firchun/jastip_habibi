<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
  <title>Lacak Resi {{ $resi }} - Jastip Habibi</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="{{ asset('img/crop-logo.png') }}" type="image/png" />

  <meta name="description" content="Lacak status pengiriman paket {{ $resi }} di Jastip Habibi. Pengiriman termurah, cepat, dan transparan se-Papua.">
  <meta name="author" content="Jastip Habibi">

  <!-- Tailwind CSS v4, Fonts, AlpineJS, FontAwesome -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #FDF9F4;
      color: #1A1A1A;
    }

    .hero-surface {
      background: radial-gradient(circle at 82% 35%, rgba(251, 189, 128, 0.36) 0%, rgba(253, 232, 206, 0.22) 38%, rgba(253, 249, 244, 0) 70%),
        linear-gradient(180deg, #FDF8F2 0%, #FAF3EA 100%);
    }

    .offer-banner {
      background: linear-gradient(125deg, #EB7424 0%, #F48B3B 55%, #F7A75E 100%);
    }

    .soft-card {
      background-color: #FFFFFF;
      border: 1px solid #EFE5D8;
      box-shadow: 0 14px 36px -22px rgba(24, 24, 27, 0.14);
    }

    [x-cloak] {
      display: none !important;
    }
  </style>
</head>

<body class="min-h-screen antialiased selection:bg-[#EB7424] selection:text-white">

  <!-- WhatsApp Floating Button -->
  <a href="https://wa.me/6282238679940" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp Jastip Habibi"
    class="fixed bottom-6 right-6 bg-[#25D366] hover:bg-[#1FB858] text-white w-14 h-14 rounded-full shadow-lg shadow-green-600/25 flex items-center justify-center z-40 transition-all duration-300 hover:scale-105">
    <i class="fab fa-whatsapp text-2xl"></i>
  </a>

  <!-- Navbar (serasi dengan welcome.blade.php) -->
  <header x-data="{ open: false }" class="sticky top-0 z-40 bg-[#FDF9F4]/90 backdrop-blur-md border-b border-[#EFE5D8]">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 h-20 flex items-center justify-between gap-4">
      <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
        <img src="{{ asset('img/logo-jastip.png') }}" alt="Jastip Habibi" class="h-10 w-auto object-contain">
      </a>

      <nav class="hidden lg:flex items-center gap-8 text-sm font-medium text-[#57524D]">
        <a href="{{ url('/') }}#home" class="hover:text-[#EB7424] transition-colors">Beranda</a>
        <a href="{{ url('/') }}#services" class="hover:text-[#EB7424] transition-colors">Layanan</a>
        <a href="{{ url('/') }}#pricing" class="hover:text-[#EB7424] transition-colors">Harga</a>
        <a href="{{ url('/') }}#panduan" class="hover:text-[#EB7424] transition-colors">Cara Kirim</a>
        <a href="{{ url('/paket-new/' . $resi) }}" class="relative text-[#1A1A1A] font-semibold after:content-[''] after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-[2px] after:bg-[#EB7424] after:rounded-full">Cek Resi</a>
        <a href="{{ url('/') }}#about" class="hover:text-[#EB7424] transition-colors">Tentang Kami</a>
      </nav>

      <div class="hidden lg:flex items-center gap-3">
        <a href="{{ url('/paket/' . $resi) }}" title="Lihat Tampilan Lama"
          class="px-4 py-2 rounded-full bg-white border border-[#EDE2D4] text-[#57524D] hover:text-[#EB7424] hover:border-[#EB7424] text-xs font-semibold transition-colors">
          Versi Lama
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

      <button @click="open = !open" type="button" aria-label="Toggle Menu"
        class="lg:hidden w-10 h-10 rounded-xl bg-white border border-[#EDE2D4] text-[#1A1A1A] flex items-center justify-center">
        <i class="fas" :class="open ? 'fa-times' : 'fa-bars'"></i>
      </button>
    </div>

    <!-- Mobile Drawer -->
    <div x-show="open" x-cloak x-transition class="lg:hidden bg-[#FDF9F4] border-t border-[#EFE5D8] px-5 py-4 space-y-2 shadow-lg">
      <a @click="open = false" href="{{ url('/') }}" class="block py-2 text-sm font-medium text-[#44403C] hover:text-[#EB7424]">Beranda</a>
      <a @click="open = false" href="{{ url('/') }}#services" class="block py-2 text-sm font-medium text-[#44403C] hover:text-[#EB7424]">Layanan</a>
      <a @click="open = false" href="{{ url('/') }}#pricing" class="block py-2 text-sm font-medium text-[#44403C] hover:text-[#EB7424]">Harga &amp; Simulasi</a>
      <a @click="open = false" href="{{ url('/paket/' . $resi) }}" class="block py-2 text-sm font-medium text-[#44403C] hover:text-[#EB7424]">Lihat Versi Lama</a>
      <div class="pt-3 border-t border-[#EFE5D8]">
        @guest
          <a href="{{ route('login') }}" class="block w-full text-center py-2.5 rounded-full bg-[#EB7424] text-white text-sm font-semibold">Login</a>
        @endguest
        @auth
          <a href="{{ url('/home') }}" class="block w-full text-center py-2.5 rounded-full bg-[#EB7424] text-white text-sm font-semibold">Dashboard</a>
        @endauth
      </div>
    </div>
  </header>

  <!-- TOP TRACKING HERO BAR -->
  <section class="hero-surface border-b border-[#EFE5D8] py-8 lg:py-10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2">
          <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#8C837A]">
            <a href="{{ url('/') }}" class="hover:text-[#EB7424] transition-colors inline-flex items-center gap-1">
              <i class="fas fa-arrow-left text-[11px]"></i> Beranda
            </a>
            <span>/</span>
            <span class="text-[#EB7424]">Lacak Paket</span>
          </div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1A1A1A] tracking-tight">
            Tracking Resi <span class="text-[#EB7424]">{{ $resi }}</span>
          </h1>
          <p class="text-sm text-[#6B6661]">
            Pantau detail tagihan, progres perjalanan, dan riwayat paket Anda secara real-time.
          </p>
        </div>

        <!-- Inline Resi Search Pill -->
        <form onsubmit="event.preventDefault(); goToResi('topResiInput');"
          class="w-full lg:max-w-md bg-white p-1.5 pl-5 rounded-full shadow-[0_12px_30px_-14px_rgba(24,24,27,0.12)] border border-[#EDE2D4] flex items-center gap-2">
          <i class="fas fa-search text-[#EB7424] text-sm shrink-0"></i>
          <input id="topResiInput" type="text" value=""
            class="w-full bg-transparent text-sm text-[#1A1A1A] placeholder-[#9C948C] focus:outline-none py-2"
            placeholder="Cari nomor resi lain...">
          <button type="submit"
            class="px-5 py-2.5 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white text-xs sm:text-sm font-bold transition-all cursor-pointer shrink-0">
            Lacak
          </button>
        </form>
      </div>
    </div>
  </section>

  <!-- MAIN CONTENT -->
  <main class="max-w-7xl mx-auto px-5 sm:px-8 py-8 lg:py-10">

    <!-- Toast / Flash Feedback -->
    <div id="toastAlert" class="hidden mb-6 rounded-2xl p-4 text-sm font-semibold flex items-center justify-between gap-3 border"></div>

    @if(session('error'))
      <div class="mb-6 rounded-2xl p-4 bg-red-50 border border-red-200 text-red-700 text-sm font-semibold flex items-center gap-2.5">
        <i class="fas fa-circle-exclamation"></i> {{ session('error') }}
      </div>
    @endif
    @if(session('success'))
      <div class="mb-6 rounded-2xl p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold flex items-center gap-2.5">
        <i class="fas fa-circle-check"></i> {{ session('success') }}
      </div>
    @endif

    @php
      date_default_timezone_set('Asia/Jayapura');
      $hariIndonesia = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
      ];
      $today = date('l');
      $tomorrow = date('l', strtotime('+1 day'));
      $tomorrowIndo = $hariIndonesia[$tomorrow];
      $hour = date('H');
      $officeMessage = '';
    @endphp

    @switch($today)
      @case('Sunday')
        @php $officeMessage = 'Hari ini kantor tutup, bisa di cek hari Senin jam 08.00 di kantor Jastip Habibi tercinta.'; @endphp
        @break
      @case('Monday')
      @case('Tuesday')
      @case('Wednesday')
      @case('Thursday')
        @if($hour < 8)
          @php $officeMessage = 'Kantor masih tutup yah, buka jam 08.00 WIT.'; @endphp
        @elseif($hour >= 17)
          @php $officeMessage = 'Kantor sudah tutup yah, bisa cek besok ' . $tomorrowIndo . ' jam 08.00 di kantor Jastip Habibi tercinta.'; @endphp
        @endif
        @break
      @case('Friday')
        @if($hour < 8)
          @php $officeMessage = 'Kantor masih tutup yah, buka jam 08.00 WIT.'; @endphp
        @elseif($hour >= 17)
          @php $officeMessage = 'Kantor sudah tutup yah, bisa cek besok ' . $tomorrowIndo . ' jam 09.00 di kantor Jastip Habibi tercinta.'; @endphp
        @endif
        @break
      @case('Saturday')
        @if($hour < 9)
          @php $officeMessage = 'Kantor belum buka yah, buka jam 09.00 WIT.'; @endphp
        @elseif($hour >= 17)
          @php $officeMessage = 'Kantor sudah tutup yah, bisa di cek di hari Senin jam 08.00 di kantor Jastip Habibi tercinta.'; @endphp
        @endif
        @break
    @endswitch

    <!-- STATUS TERAKHIR BANNER (Tampil paling atas agar langsung terlihat di HP) -->
    @php
      $latestStatus = $data->last();
      $belumUlasan = App\Models\Rating::where('user_id', $order->customer_id)->count() == 0;
    @endphp
    @if($latestStatus)
      <div class="mb-6 bg-white rounded-3xl p-5 sm:p-6 border-2 border-[#EB7424]/35 shadow-[0_16px_40px_-20px_rgba(235,116,36,0.28)] relative overflow-hidden">
        <div class="absolute top-0 left-0 w-1.5 h-full bg-[#EB7424]"></div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pl-2">
          <div class="flex items-start gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-[#EB7424] text-white flex items-center justify-center text-lg shadow-md shadow-orange-500/30 shrink-0 mt-0.5">
              <i class="fas fa-location-dot"></i>
            </div>
            <div class="space-y-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#FDEBD6] text-[#B8500E] text-[11px] font-extrabold uppercase tracking-wider">
                  <span class="w-1.5 h-1.5 rounded-full bg-[#EB7424] animate-pulse"></span>
                  Status Terakhir
                </span>
                <span class="text-xs font-semibold text-[#8C837A]">
                  {{ \Carbon\Carbon::parse($latestStatus->date)->translatedFormat('d F Y') }}
                </span>
              </div>
              <h2 class="text-lg sm:text-xl font-extrabold text-[#1A1A1A] leading-snug">
                {{ $latestStatus->status_name }}
              </h2>
              @if(!empty($latestStatus->description))
                <p class="text-xs sm:text-sm text-[#57524D] leading-relaxed">
                  {{ $latestStatus->description }}
                </p>
              @endif
              
            </div>
          </div>

          <div class="flex flex-col sm:items-end gap-2.5 pt-3 sm:pt-0 border-t sm:border-t-0 border-[#F2E9DD] shrink-0">
           
            <div class="flex flex-wrap items-center gap-2">
              <a href="#riwayat-status"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#FAF5EE] hover:bg-[#FDEBD6] text-[#1A1A1A] border border-[#EAE0D2] text-xs font-bold transition-colors">
                Lihat Riwayat <i class="fas fa-arrow-down text-[#EB7424] text-[10px]"></i>
              </a>
              @if($belumUlasan)
                <button type="button" onclick="togglePopup()"
                  class="relative inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-gradient-to-r from-[#F59E0B] via-[#EB7424] to-[#E05D10] hover:brightness-105 text-white text-xs font-extrabold shadow-md shadow-orange-500/35 hover:scale-[1.03] transition-all cursor-pointer">
                  <span class="absolute -top-1 -right-1 flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-300 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-yellow-400 border border-white"></span>
                  </span>
                  <i class="fas fa-star text-yellow-200 text-xs"></i>
                  <span>Beri Ulasan</span>
                </button>
              @endif
            </div>
          </div>
        </div>
      </div>
    @endif

    <!-- Notice Banners -->
    <div class="space-y-4 mb-6">
      @if($officeMessage !== '')
        <div class="bg-[#FFF4EC] border border-[#F7C6A1] text-[#9A420C] p-4 rounded-2xl flex items-start gap-3">
          <div class="w-9 h-9 rounded-full bg-[#FDE1C8] text-[#EB7424] flex items-center justify-center shrink-0 mt-0.5">
            <i class="fas fa-clock text-sm"></i>
          </div>
          <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#B8500E]">Info Jam Operasional ({{ date('H:i') }} WIT)</p>
            <p class="text-sm font-semibold mt-0.5">{{ $officeMessage }}</p>
          </div>
        </div>
      @endif

      <!-- Delay Warning Card (diaktifkan oleh checkPackageDelay) -->
      <div id="delayWarningCard" class="hidden bg-red-50 border border-red-200 text-red-800 p-5 rounded-2xl">
        <div class="flex items-start gap-3.5">
          <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
            <i class="fas fa-exclamation-triangle"></i>
          </div>
          <div class="space-y-1">
            <h3 class="font-bold text-base">Pemberitahuan Keterlambatan</h3>
            <p class="text-sm leading-relaxed text-red-700">
              Mohon maaf, paket Anda mengalami <span class="font-semibold">kendala dan keterlambatan</span> dalam pengiriman. Tim kami sedang berupaya menyelesaikan masalah ini. Terima kasih atas kesabaran Anda.
            </p>
            <p class="text-sm pt-1">
              Informasi lebih lanjut hubungi:
              <a href="https://wa.me/6282238679940" target="_blank" class="font-bold text-red-900 underline">+62 822-3867-9940</a>
            </p>
          </div>
        </div>
      </div>

      <!-- Arrived Warning Card (diaktifkan oleh checkPackageDelay) -->
      <div id="sampaiWarningCard" class="hidden bg-[#FFF7EF] border border-[#F5C59A] text-[#7C3409] p-5 rounded-2xl">
        <div class="flex items-start gap-3.5">
          <div class="w-10 h-10 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center shrink-0">
            <i class="fas fa-box-open"></i>
          </div>
          <div class="space-y-1.5">
            <h3 class="font-bold text-base text-[#1A1A1A]">Paket Sudah Sampai!</h3>
            <p class="text-sm leading-relaxed text-[#57524D]">
              Paket Anda telah sampai di kota tujuan, harap segera mengambil paket Anda.
            </p>
            <p class="inline-block text-xs font-bold bg-[#EB7424] text-white px-3 py-1 rounded-full">
              Senin – Jumat: 08.00–16.00 | Sabtu: 09.00–16.00
            </p>
            <p class="text-xs text-[#6B6661] pt-1">
              Informasi hubungi: <a href="https://wa.me/6282238679940" target="_blank" class="font-bold text-[#EB7424] underline">+62 822-3867-9940</a>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- MAIN 2-COLUMN GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

      <!-- LEFT COLUMN: Invoice, Poin, & Quick Actions -->
      <div class="lg:col-span-5 space-y-5">

        <!-- Invoice / Detail Paket Card -->
        <div id="invoiceCard" class="soft-card rounded-3xl overflow-hidden">
          <div id="invoiceContent" class="p-6 text-center text-sm text-[#8C837A]">
            <i class="fas fa-circle-notch fa-spin text-[#EB7424] text-xl mb-2"></i>
            <p>Memuat detail paket {{ $resi }}...</p>
          </div>
        </div>

        <!-- Kartu Poin Reward -->
        <div class="offer-banner rounded-3xl p-5 sm:p-6 text-white shadow-lg shadow-orange-500/20 relative overflow-hidden">
          <div class="absolute -right-8 -top-8 w-32 h-32 rounded-full bg-white/15 pointer-events-none"></div>
          <div class="relative z-10 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
              <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center text-3xl shrink-0">
                <i class="fas fa-star text-yellow-200"></i>
              </div>
              <div>
                <p class="text-3xl font-extrabold leading-none">
                  {{ $point }} <span class="text-base font-semibold text-white/90">Point</span>
                </p>
                <p class="text-xs text-white/90 mt-1.5 leading-relaxed">
                  Yuk kumpulkan point sebanyak-banyaknya dan dapatkan hadiah menarik!
                </p>
              </div>
            </div>
            <button type="button" onclick="openInfoPopup()" title="Cara dapat poin"
              class="w-9 h-9 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center shrink-0 transition-colors cursor-pointer">
              <i class="fas fa-info text-xs"></i>
            </button>
          </div>
        </div>

        <!-- Panel Aksi Cepat -->
        <div class="soft-card rounded-3xl p-5 space-y-3">
          <p class="text-xs font-bold uppercase tracking-wider text-[#8C837A]">Aksi &amp; Layanan Paket</p>

          @if ($belum_bayar->count() != 0)
            <button type="button" onclick="openModal()"
              class="w-full py-3.5 px-5 rounded-2xl bg-[#16A34A] hover:bg-[#15803D] text-white font-bold text-sm shadow-sm shadow-green-600/20 flex items-center justify-center gap-2.5 transition-all cursor-pointer">
              <i class="fas fa-money-bill-wave"></i>
              <span>Konfirmasi Bukti Pembayaran</span>
              <span class="px-2 py-0.5 rounded-full bg-white/20 text-xs">{{ $belum_bayar->count() }}</span>
            </button>
          @endif

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <button type="button" onclick="toggleModalLainnya()"
              class="w-full py-3 px-4 rounded-2xl bg-[#EB7424] hover:bg-[#D46216] text-white font-bold text-sm flex items-center justify-center gap-2 transition-all cursor-pointer">
              <i class="fas fa-boxes-stacked text-xs"></i>
              <span>Paket Lainnya</span>
              @if(($pengiriman->count() + $sampai->count()) > 0)
                <span class="px-2 py-0.5 rounded-full bg-white/25 text-xs">{{ $pengiriman->count() + $sampai->count() }}</span>
              @endif
            </button>

            <button type="button" onclick="openPopup('popupInfo')"
              class="w-full py-3 px-4 rounded-2xl bg-[#FAF5EE] hover:bg-[#FDEBD6] text-[#1A1A1A] border border-[#EAE0D2] font-bold text-sm flex items-center justify-center gap-2 transition-all cursor-pointer">
              <i class="fas fa-sliders text-[#EB7424] text-xs"></i>
              <span>Fitur Tambahan</span>
            </button>
          </div>

          @if($belumUlasan)
            <button type="button" onclick="togglePopup()"
              class="w-full py-3 px-4 rounded-2xl bg-[#FFFBEB] hover:bg-[#FEF3C7] text-[#B45309] border border-[#FDE68A] font-bold text-sm flex items-center justify-center gap-2 transition-all cursor-pointer">
              <i class="fas fa-star text-[#F59E0B]"></i>
              <span>Anda Belum Memberi Ulasan – Beri Ulasan</span>
            </button>
          @endif
        </div>
      </div>

      <!-- RIGHT COLUMN: 7-Step Progress Bar & Vertical Timeline -->
      <div class="lg:col-span-7 space-y-6">

        <!-- 7-Step Progress Card -->
        <div class="soft-card rounded-3xl p-6">
          <div class="flex items-center justify-between gap-3 mb-5">
            <div>
              <div class="w-7 h-[3px] bg-[#EB7424] rounded-full mb-2"></div>
              <h2 class="text-lg font-extrabold text-[#1A1A1A]">Progres Pengiriman</h2>
            </div>
            
          </div>

          <div id="status-icons" class="grid grid-cols-4 sm:grid-cols-7 gap-3">
            <!-- Diisi otomatis via /status-icons/{resi} -->
            <div class="col-span-full text-center py-4 text-xs text-[#8C837A]">
              <i class="fas fa-circle-notch fa-spin text-[#EB7424] mr-1"></i> Memuat status...
            </div>
          </div>
        </div>

        <!-- Timeline Riwayat Status Pengiriman -->
        <div id="riwayat-status" class="soft-card rounded-3xl p-6 sm:p-7 scroll-mt-24">
          <div class="flex items-center justify-between gap-3 mb-6">
            <div>
              <div class="w-7 h-[3px] bg-[#EB7424] rounded-full mb-2"></div>
              <h2 class="text-lg sm:text-xl font-extrabold text-[#1A1A1A]">Riwayat Status Pengiriman</h2>
            </div>
            <span class="text-xs font-semibold text-[#78716C]">{{ $data->count() }} pembaruan</span>
          </div>

          <div class="space-y-4">
            @forelse ($data->reverse() as $row)
              @php $isLatest = $loop->first; @endphp
              <div class="flex items-start gap-4 relative">
                <!-- Timeline Marker + Connector Line -->
                <div class="flex flex-col items-center shrink-0 pt-1">
                  <div class="w-9 h-9 rounded-full flex items-center justify-center {{ $isLatest ? 'bg-[#EB7424] text-white shadow-md shadow-orange-500/30' : 'bg-[#FDEBD6] text-[#EB7424]' }}">
                    <i class="fas fa-location-dot text-sm"></i>
                  </div>
                  @if(!$loop->last)
                    <div class="w-0.5 flex-1 min-h-[3.5rem] mt-2 border-l-2 border-dashed border-[#E6D6C3]"></div>
                  @endif
                </div>

                <!-- Timeline Content Card -->
                <div class="flex-1 rounded-2xl p-4 sm:p-5 border {{ $isLatest ? 'bg-[#FFFBF6] border-[#EB7424]/40' : 'bg-[#FAF5EE]/70 border-[#EFE5D8]' }}">
                  <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="text-sm sm:text-base font-extrabold text-[#1A1A1A]">
                        {{ $row->status_name }}
                      </span>
                      @if($isLatest)
                        <span class="px-2 py-0.5 rounded-full bg-[#EB7424] text-white text-[10px] font-bold uppercase tracking-wider">Terbaru</span>
                      @endif
                    </div>
                    <span class="text-xs font-semibold text-[#8C837A] bg-white px-2.5 py-1 rounded-full border border-[#EFE5D8]">
                      {{ \Carbon\Carbon::parse($row->date)->translatedFormat('d F Y') }}
                    </span>
                  </div>

                  @if(!empty($row->description))
                    <div class="text-xs sm:text-sm text-[#4B443E] bg-white rounded-xl px-3.5 py-2.5 border border-[#EFE5D8] leading-relaxed">
                      {{ $row->description }}
                    </div>
                  @endif

                  <!-- Lampiran Foto per status -->
                  <div class="flex flex-wrap gap-2 mt-2.5" id="status-photos-{{ $row->id }}">
                    @if(!empty($row->foto))
                      <a href="{{ $row->foto_url ?? url('/img/fotos/' . $row->foto) }}" target="_blank"
                        class="inline-flex items-center gap-1.5 bg-[#EB7424] hover:bg-[#D46216] text-white text-xs font-semibold px-3 py-1.5 rounded-full transition-colors">
                        <i class="fas fa-image text-[11px]"></i> Lihat Foto 1
                      </a>
                    @endif
                    @if(!empty($row->foto2))
                      <a href="{{ $row->foto2_url ?? url('/img/fotos/' . $row->foto2) }}" target="_blank"
                        class="inline-flex items-center gap-1.5 bg-[#EB7424] hover:bg-[#D46216] text-white text-xs font-semibold px-3 py-1.5 rounded-full transition-colors">
                        <i class="fas fa-image text-[11px]"></i> Lihat Foto 2
                      </a>
                    @endif
                    @if(!empty($row->fotos) && count($row->fotos) > 0)
                      @foreach($row->fotos as $fotoIdx => $fotoItem)
                        <a href="{{ $fotoItem->foto_url ?? url('/img/fotos/' . $fotoItem->foto) }}" target="_blank"
                          class="inline-flex items-center gap-1.5 bg-[#16A34A] hover:bg-[#15803D] text-white text-xs font-semibold px-3 py-1.5 rounded-full transition-colors">
                          <i class="fas fa-camera text-[11px]"></i> Foto Lampiran {{ $fotoIdx + 1 }}
                        </a>
                      @endforeach
                    @endif
                  </div>

                  <p class="text-xs text-[#78716C] mt-3 flex items-center gap-1.5">
                    <i class="fas fa-user-check text-[#EB7424] text-[11px]"></i>
                    Petugas: <strong class="text-[#44403C]">{{ $row->name }}</strong>
                  </p>
                </div>
              </div>
            @empty
              <div class="text-center py-10 text-sm text-[#8C837A] bg-[#FAF5EE] rounded-2xl border border-[#EFE5D8]">
                Belum ada riwayat status untuk resi ini.
              </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- ==================== MODALS ==================== -->

  <!-- Popup Informasi Upload Poin -->
  <div id="infoPopup" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden p-4">
    <div class="bg-[#FDF9F4] p-6 rounded-3xl max-w-md w-full shadow-2xl border border-[#EFE5D8] text-center space-y-4">
      <div class="w-14 h-14 rounded-2xl bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center text-2xl mx-auto">
        <i class="fas fa-gift"></i>
      </div>
      <h3 class="text-lg font-extrabold text-[#1A1A1A]">Dapatkan 5 Poin per Paket!</h3>
      <p class="text-sm text-[#4B443E] leading-relaxed">
        <strong class="text-[#EB7424]">Upload bukti transfer melalui link ini untuk mendapat 5 poin per paket.</strong> Kumpulkan poin sebanyak-banyaknya untuk mendapatkan reward menarik dari kami!
      </p>
      <button type="button" onclick="closeInfoPopup()"
        class="w-full py-3 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white font-bold text-sm transition-colors cursor-pointer">
        Mengerti
      </button>
    </div>
  </div>

  <!-- Popup Beri Ulasan -->
  @if(App\Models\Rating::where('user_id', $order->customer_id)->count() == 0)
    <div id="popup-ulasan" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
      <div class="bg-white rounded-3xl shadow-2xl p-6 sm:p-7 w-full max-w-lg relative border border-[#EFE5D8]">
        <button type="button" onclick="togglePopup()"
          class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#FAF5EE] hover:bg-[#EB7424] text-[#44403C] hover:text-white flex items-center justify-center transition-colors cursor-pointer">
          <i class="fas fa-times"></i>
        </button>

        <h2 class="text-xl font-extrabold text-[#1A1A1A] mb-5 text-center">Tulis Ulasan Anda</h2>

        <form action="{{ route('rating.store') }}" method="POST" class="space-y-4">
          @csrf
          <input type="hidden" name="customer_id" value="{{ $order->customer_id }}">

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
            <label class="block text-xs font-bold uppercase tracking-wider text-[#6B6661] mb-1.5">Nama</label>
            <input type="text" name="nama" value="{{ $order->customer->name ?? '' }}" required
              class="w-full border border-[#E5D9C8] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#EB7424]">
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#6B6661] mb-1.5">Pekerjaan</label>
            <input type="text" name="pekerjaan" required
              class="w-full border border-[#E5D9C8] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#EB7424]">
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#6B6661] mb-1.5">Ulasan</label>
            <textarea name="ulasan" rows="4" required
              class="w-full border border-[#E5D9C8] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#EB7424]"></textarea>
          </div>

          <button type="submit"
            class="w-full bg-[#EB7424] hover:bg-[#D46216] text-white font-bold py-3 rounded-full shadow-md shadow-orange-500/20 transition-all cursor-pointer">
            Kirim Ulasan
          </button>
        </form>
      </div>
    </div>
  @endif

  <!-- Modal Fitur Tambahan -->
  <div id="popupInfo" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden p-4">
    <div class="bg-[#FDF9F4] rounded-3xl shadow-2xl max-w-md w-full p-6 border border-[#EFE5D8]">
      <div class="flex justify-between items-center pb-4 mb-5 border-b border-[#EAE0D2]">
        <h2 class="text-lg font-extrabold text-[#1A1A1A]">Fitur Tambahan</h2>
        <button type="button" onclick="document.getElementById('popupInfo').classList.add('hidden')"
          class="w-9 h-9 rounded-full bg-white hover:bg-[#EB7424] text-[#44403C] hover:text-white border border-[#EAE0D2] flex items-center justify-center transition-colors cursor-pointer">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <button type="button" onclick="openPopup('popupPisah')"
          class="flex flex-col items-center bg-white p-4 rounded-2xl border border-[#EFE5D8] hover:border-[#EB7424] hover:shadow-md cursor-pointer transition-all">
          <div class="w-11 h-11 rounded-full bg-[#FDEBD6] text-[#EB7424] flex items-center justify-center text-lg mb-2.5">
            <i class="fas fa-object-ungroup"></i>
          </div>
          <span class="text-xs text-center font-bold text-[#1A1A1A]">Pisahkan Paket</span>
        </button>

        <button type="button" onclick="openPopup('popupKurir')"
          class="flex flex-col items-center bg-white p-4 rounded-2xl border border-[#EFE5D8] hover:border-[#EB7424] hover:shadow-md cursor-pointer transition-all">
          <div class="w-11 h-11 rounded-full bg-[#DCFCE7] text-[#16A34A] flex items-center justify-center text-lg mb-2.5">
            <i class="fas fa-motorcycle"></i>
          </div>
          <span class="text-xs text-center font-bold text-[#1A1A1A]">Kurirkan Paket</span>
        </button>

        <button type="button" onclick="openPopup('popupPedalaman')"
          class="flex flex-col items-center bg-white p-4 rounded-2xl border border-[#EFE5D8] hover:border-[#EB7424] hover:shadow-md cursor-pointer transition-all">
          <div class="w-11 h-11 rounded-full bg-[#FEF3C7] text-[#D97706] flex items-center justify-center text-lg mb-2.5">
            <i class="fas fa-route"></i>
          </div>
          <span class="text-xs text-center font-bold text-[#1A1A1A]">Luar Kota</span>
        </button>
      </div>

      <button type="button" onclick="document.getElementById('popupInfo').classList.add('hidden')"
        class="w-full mt-5 py-2.5 rounded-full bg-white border border-[#E5D9C8] hover:bg-[#1A1A1A] hover:text-white text-sm font-bold text-[#57524D] transition-colors cursor-pointer">
        Tutup
      </button>
    </div>
  </div>

  <!-- Popup Pisahkan Paket -->
  <div id="popupPisah" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden p-4">
    <div class="bg-[#FDF9F4] p-6 rounded-3xl max-w-lg w-full shadow-2xl border border-[#EFE5D8]">
      <h3 class="text-lg font-extrabold text-[#1A1A1A]">Pisahkan Paket</h3>
      <p class="mt-1 mb-4 text-xs sm:text-sm text-[#6B6661]">Pisahkan paket Anda dalam 1 bundel/karung agar mudah saat pengambilan.</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 overflow-y-auto max-h-[45vh] pr-1">
        @forelse ($sampai as $sampai_item)
          <div onclick="toggleSelect(this)"
            data-resi="{{ $sampai_item->no_resi }}"
            data-harga="{{ number_format($sampai_item->total_fee, 0, ',', '.') }}"
            data-via="{{ $sampai_item->transportation_type == 1 ? 'udara' : 'laut' }}"
            class="bg-white border border-[#E5D9C8] hover:border-[#EB7424] p-4 rounded-2xl cursor-pointer transition-all">
            <div class="text-sm font-extrabold text-[#EB7424]">{{ $sampai_item->no_resi }}</div>
            <p class="text-xs text-[#6B6661] mt-1">
              {{ $sampai_item->date }} • Via {{ $sampai_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
            </p>
            <p class="text-xs font-bold text-[#1A1A1A] mt-1">
              Rp {{ number_format($sampai_item->total_fee, 0, ',', '.') }}
            </p>
          </div>
        @empty
          <div class="col-span-full bg-white border border-dashed border-[#D6CBC0] rounded-2xl p-6 text-center text-sm text-[#8C837A]">
            Tidak ada paket berstatus sampai yang tersedia.
          </div>
        @endforelse
      </div>
      <div class="mt-5 flex flex-col sm:flex-row gap-2.5">
        @if(!$sampai->isEmpty())
          <button type="button" onclick="sendWhatsApp()"
            class="flex-1 py-3 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white font-bold text-sm transition-colors cursor-pointer">
            Ajukan via WhatsApp
          </button>
        @endif
        <button type="button" onclick="closePopupAndBackToMain('popupPisah')"
          class="flex-1 py-3 rounded-full bg-white border border-[#E5D9C8] hover:bg-[#1A1A1A] hover:text-white text-[#57524D] font-bold text-sm transition-colors cursor-pointer">
          Kembali
        </button>
      </div>
    </div>
  </div>

  <!-- Popup Kurirkan Paket -->
  <div id="popupKurir" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden p-4">
    <div class="bg-[#FDF9F4] p-6 rounded-3xl max-w-lg w-full shadow-2xl border border-[#EFE5D8]">
      <h3 class="text-lg font-extrabold text-[#1A1A1A]">Kurirkan Paket</h3>
      <p class="mt-1 mb-4 text-xs sm:text-sm text-[#6B6661]">Pilih paket yang ingin dikirim via kurir mitra (biaya pengantaran sesuai kurir).</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 overflow-y-auto max-h-[40vh] pr-1">
        @forelse ($sampai as $sampai_item)
          <div onclick="togglePaketKurirSelect(this)"
            data-resi="{{ $sampai_item->no_resi }}"
            data-harga="{{ number_format($sampai_item->total_fee, 0, ',', '.') }}"
            data-via="{{ $sampai_item->transportation_type == 1 ? 'udara' : 'laut' }}"
            class="bg-white border border-[#E5D9C8] hover:border-[#EB7424] p-4 rounded-2xl cursor-pointer transition-all">
            <div class="text-sm font-extrabold text-[#EB7424]">{{ $sampai_item->no_resi }}</div>
            <p class="text-xs text-[#6B6661] mt-1">
              {{ $sampai_item->date }} • Via {{ $sampai_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
            </p>
            <p class="text-xs font-bold text-[#1A1A1A] mt-1">
              Rp {{ number_format($sampai_item->total_fee, 0, ',', '.') }}
            </p>
          </div>
        @empty
          <div class="col-span-full bg-white border border-dashed border-[#D6CBC0] rounded-2xl p-6 text-center text-sm text-[#8C837A]">
            Tidak ada paket berstatus sampai yang tersedia.
          </div>
        @endforelse
      </div>

      @if(!$sampai->isEmpty())
        <div class="mt-4">
          <label for="selectedKurir" class="block text-xs font-bold uppercase tracking-wider text-[#6B6661] mb-1.5">Pilih Kurir Mitra</label>
          <select id="selectedKurir"
            class="w-full bg-white border border-[#E5D9C8] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#EB7424]">
            <option value="" disabled selected>-- Pilih Kurir --</option>
            <option value="+6281391648714|Hamid">Kurir Hamid</option>
          </select>
        </div>
      @endif

      <div class="mt-5 flex flex-col sm:flex-row gap-2.5">
        @if(!$sampai->isEmpty())
          <button type="button" onclick="sendKurirWhatsApp()"
            class="flex-1 py-3 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white font-bold text-sm transition-colors cursor-pointer">
            Ajukan ke Kurir
          </button>
        @endif
        <button type="button" onclick="closePopupAndBackToMain('popupKurir')"
          class="flex-1 py-3 rounded-full bg-white border border-[#E5D9C8] hover:bg-[#1A1A1A] hover:text-white text-[#57524D] font-bold text-sm transition-colors cursor-pointer">
          Kembali
        </button>
      </div>
    </div>
  </div>

  <!-- Popup Pengiriman Luar Kota (Pedalaman) -->
  <div id="popupPedalaman" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden p-4">
    <div class="bg-[#FDF9F4] p-6 rounded-3xl max-w-lg w-full shadow-2xl border border-[#EFE5D8]">
      <h3 class="text-lg font-extrabold text-[#1A1A1A]">Pengiriman Luar Kota</h3>
      <p class="mt-1 mb-4 text-xs sm:text-sm text-[#6B6661]">Pilih paket yang akan dikirim ke luar kota agar kami siapkan dan pisahkan.</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 overflow-y-auto max-h-[45vh] pr-1">
        @forelse ($sampai as $sampai_item)
          <div onclick="togglePedalamanSelect(this)"
            data-resi="{{ $sampai_item->no_resi }}"
            data-harga="{{ number_format($sampai_item->total_fee, 0, ',', '.') }}"
            data-via="{{ $sampai_item->transportation_type == 1 ? 'udara' : 'laut' }}"
            class="bg-white border border-[#E5D9C8] hover:border-[#EB7424] p-4 rounded-2xl cursor-pointer transition-all">
            <div class="text-sm font-extrabold text-[#EB7424]">{{ $sampai_item->no_resi }}</div>
            <p class="text-xs text-[#6B6661] mt-1">
              {{ $sampai_item->date }} • Via {{ $sampai_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
            </p>
            <p class="text-xs font-bold text-[#1A1A1A] mt-1">
              Rp {{ number_format($sampai_item->total_fee, 0, ',', '.') }}
            </p>
          </div>
        @empty
          <div class="col-span-full bg-white border border-dashed border-[#D6CBC0] rounded-2xl p-6 text-center text-sm text-[#8C837A]">
            Tidak ada paket berstatus sampai yang tersedia.
          </div>
        @endforelse
      </div>
      <div class="mt-5 flex flex-col sm:flex-row gap-2.5">
        @if(!$sampai->isEmpty())
          <button type="button" onclick="sendPedalamanWhatsApp()"
            class="flex-1 py-3 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white font-bold text-sm transition-colors cursor-pointer">
            Ajukan via WhatsApp
          </button>
        @endif
        <button type="button" onclick="closePopupAndBackToMain('popupPedalaman')"
          class="flex-1 py-3 rounded-full bg-white border border-[#E5D9C8] hover:bg-[#1A1A1A] hover:text-white text-[#57524D] font-bold text-sm transition-colors cursor-pointer">
          Kembali
        </button>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Pembayaran -->
  @if ($belum_bayar->count() != 0)
    <div id="konfirmasiModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
      <div class="bg-[#FDF9F4] w-full max-w-xl rounded-3xl shadow-2xl border border-[#EFE5D8] p-6 max-h-[90vh] flex flex-col">
        <div class="flex justify-between items-center pb-4 mb-4 border-b border-[#EAE0D2]">
          <h2 class="text-lg font-extrabold text-[#1A1A1A] flex items-center gap-2">
            <span class="w-9 h-9 rounded-full bg-[#DCFCE7] text-[#16A34A] flex items-center justify-center text-sm">
              <i class="fas fa-money-bill-wave"></i>
            </span>
            Konfirmasi Pembayaran
          </h2>
          <button type="button" onclick="closeModal()"
            class="w-9 h-9 rounded-full bg-white hover:bg-[#EB7424] text-[#44403C] hover:text-white border border-[#EAE0D2] flex items-center justify-center transition-colors cursor-pointer">
            <i class="fas fa-times"></i>
          </button>
        </div>

        <form id="formPembayaran" enctype="multipart/form-data" class="flex flex-col flex-grow overflow-hidden space-y-4">
          <input type="hidden" name="customer_id" value="{{ $order->customer_id }}">

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label for="foto_bukti" class="block text-xs font-bold uppercase tracking-wider text-[#6B6661] mb-1.5">Foto Bukti Transfer</label>
              <input type="file" name="foto_bukti" id="foto_bukti"
                class="w-full bg-white border border-[#E5D9C8] rounded-xl px-3 py-2 text-xs file:mr-3 file:py-1 file:px-3 file:rounded-full file:border-0 file:bg-[#FDEBD6] file:text-[#B8500E] file:font-semibold" />
            </div>

            <div>
              <label for="bank" class="block text-xs font-bold uppercase tracking-wider text-[#6B6661] mb-1.5">Bank Tujuan</label>
              <select name="bank" id="bank"
                class="w-full bg-white border border-[#E5D9C8] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-[#EB7424]">
                <option value="">Pilih Bank</option>
                <option value="1" selected>BRI</option>
                <option value="2">Mandiri</option>
                <option value="3">BCA</option>
                <option value="4">BNI</option>
              </select>
            </div>
          </div>

          <div class="flex flex-col flex-grow overflow-hidden">
            <h4 class="text-xs font-bold uppercase tracking-wider text-[#6B6661] mb-2">Pilih Paket yang Dikonfirmasi</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 overflow-y-auto pr-1 max-h-[36vh]">
              @foreach ($belum_bayar as $item)
                <label class="bg-white border border-[#E5D9C8] hover:border-[#EB7424] rounded-2xl p-3.5 flex items-start gap-3 cursor-pointer transition-colors">
                  <input type="checkbox" name="order_id[]" value="{{ $item->id }}" {{ $item->id == $order->id ? 'checked' : '' }}
                    class="w-4 h-4 mt-1 accent-[#EB7424] rounded" />
                  <div class="text-xs space-y-0.5">
                    <span class="font-extrabold text-[#1A1A1A] block">{{ $item->no_resi }}</span>
                    <p class="text-[#6B6661]">{{ $item->date }} • Via {{ $item->transportation_type == 1 ? 'Udara' : 'Laut' }}</p>
                    <p class="font-bold text-[#EB7424]">Rp {{ number_format($item->total_fee, 0, ',', '.') }}</p>
                  </div>
                </label>
              @endforeach
            </div>
          </div>

          <div class="flex items-center gap-3 pt-3 border-t border-[#EAE0D2]">
            <button type="button" onclick="closeModal()"
              class="flex-1 py-3 rounded-full bg-white border border-[#E5D9C8] hover:bg-[#1A1A1A] hover:text-white text-[#57524D] text-sm font-bold transition-colors cursor-pointer">
              Batal
            </button>
            <button type="button" id="btnKonfirmasi"
              class="flex-1 py-3 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white text-sm font-bold flex items-center justify-center gap-2 transition-colors cursor-pointer">
              <i class="fas fa-circle-notch fa-spin add-save-loading hidden"></i>
              <span>Kirim Konfirmasi</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  @endif

  <!-- Modal Lihat Paket Lainnya -->
  <div id="popup-lainnya" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center hidden p-4">
    <div class="bg-[#FDF9F4] w-full max-w-xl rounded-3xl shadow-2xl border border-[#EFE5D8] p-6 max-h-[88vh] flex flex-col">
      <div class="flex items-center justify-between pb-4 mb-4 border-b border-[#EAE0D2]">
        <h3 class="text-lg font-extrabold text-[#1A1A1A]">Paket Anda yang Lain</h3>
        <button type="button" onclick="toggleModalLainnya()"
          class="w-9 h-9 rounded-full bg-white hover:bg-[#EB7424] text-[#44403C] hover:text-white border border-[#EAE0D2] flex items-center justify-center transition-colors cursor-pointer">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <div class="overflow-y-auto space-y-5 pr-1">
        @if ($pengiriman->count() != 0)
          <div x-data="{ openPengiriman: true }">
            <button type="button" @click="openPengiriman = !openPengiriman"
              class="w-full flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-[#EFE5D8] cursor-pointer">
              <span class="text-sm font-extrabold text-[#EB7424] flex items-center gap-2">
                <i class="fas fa-plane-departure"></i> Paket dalam Pengiriman
                <span class="bg-[#FDEBD6] text-[#B8500E] text-xs px-2.5 py-0.5 rounded-full">{{ $pengiriman->count() }}</span>
              </span>
              <i class="fas text-xs text-[#8C837A]" :class="openPengiriman ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
            </button>

            <div x-show="openPengiriman" x-transition class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-3">
              @foreach ($pengiriman as $pengiriman_item)
                <a href="{{ url('/paket-new', $pengiriman_item->no_resi) }}"
                  class="block bg-white border {{ $pengiriman_item->no_resi === $resi ? 'border-[#EB7424] ring-2 ring-[#EB7424]/15' : 'border-[#EFE5D8] hover:border-[#EB7424]' }} p-4 rounded-2xl transition-all">
                  <div class="text-sm font-extrabold text-[#1A1A1A] flex items-center justify-between">
                    <span>{{ $pengiriman_item->no_resi }}</span>
                    <i class="fas fa-arrow-right text-[#EB7424] text-xs"></i>
                  </div>
                  <p class="text-xs text-[#6B6661] mt-1">
                    {{ $pengiriman_item->date }} • Via {{ $pengiriman_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
                  </p>
                  <p class="text-xs font-bold text-[#EB7424] mt-1.5">
                    Rp {{ number_format($pengiriman_item->total_fee, 0, ',', '.') }}
                  </p>
                </a>
              @endforeach
            </div>
          </div>
        @endif

        @if ($sampai->count() != 0)
          <div x-data="{ openSampai: true }">
            <button type="button" @click="openSampai = !openSampai"
              class="w-full flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-[#EFE5D8] cursor-pointer">
              <span class="text-sm font-extrabold text-[#16A34A] flex items-center gap-2">
                <i class="fas fa-circle-check"></i> Paket Siap Diambil
                <span class="bg-[#DCFCE7] text-[#15803D] text-xs px-2.5 py-0.5 rounded-full">{{ $sampai->count() }}</span>
              </span>
              <i class="fas text-xs text-[#8C837A]" :class="openSampai ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
            </button>

            <div x-show="openSampai" x-transition class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-3">
              @foreach ($sampai as $sampai_item)
                <a href="{{ url('/paket-new', $sampai_item->no_resi) }}"
                  class="block bg-white border {{ $sampai_item->no_resi === $resi ? 'border-[#16A34A] ring-2 ring-green-500/15' : 'border-[#EFE5D8] hover:border-[#16A34A]' }} p-4 rounded-2xl transition-all">
                  <div class="text-sm font-extrabold text-[#1A1A1A] flex items-center justify-between">
                    <span>{{ $sampai_item->no_resi }}</span>
                    <i class="fas fa-arrow-right text-[#16A34A] text-xs"></i>
                  </div>
                  <p class="text-xs text-[#6B6661] mt-1">
                    {{ $sampai_item->date }} • Via {{ $sampai_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
                  </p>
                  <p class="text-xs font-bold text-[#16A34A] mt-1.5">
                    Rp {{ number_format($sampai_item->total_fee, 0, ',', '.') }}
                  </p>
                </a>
              @endforeach
            </div>
          </div>
        @endif

        @if ($pengiriman->count() == 0 && $sampai->count() == 0)
          <div class="bg-white rounded-2xl p-8 text-center text-sm text-[#8C837A] border border-[#EFE5D8]">
            Tidak ada paket aktif lainnya dalam 2 bulan terakhir.
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- DARK CHARCOAL FOOTER (serasi dengan welcome.blade.php) -->
  <footer class="bg-[#161616] text-[#D6D3D1] relative overflow-hidden mt-14">
    <svg class="absolute bottom-0 right-0 w-72 h-40 opacity-40 pointer-events-none" viewBox="0 0 320 180" fill="none">
      <path d="M20 180 C90 110, 190 140, 320 40" stroke="#EB7424" stroke-width="1.5" />
      <path d="M70 180 C140 125, 220 145, 320 75" stroke="#EB7424" stroke-width="1" stroke-opacity="0.6" />
    </svg>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 pt-14 pb-10 relative z-10">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-10 border-b border-white/10">
        <div class="lg:col-span-3 space-y-4">
          <div class="inline-block bg-white/95 px-3.5 py-2 rounded-xl">
            <img src="{{ asset('img/logo-jastip.png') }}" alt="Jastip Habibi" class="h-8 w-auto object-contain">
          </div>
          <p class="text-xs text-[#A8A29E] leading-relaxed">
            Pengiriman Termurah se-Papua. Bayar sesuai berat aktual, tanpa pembulatan dan tanpa drama.
          </p>
        </div>

        <div class="lg:col-span-3 space-y-3">
          <h3 class="text-sm font-bold text-white">Layanan</h3>
          <ul class="space-y-2 text-xs text-[#A8A29E]">
            <li><a href="{{ url('/') }}#panduan" class="hover:text-[#EB7424] transition-colors">Pengiriman Paket Jakarta – Merauke</a></li>
            <li><a href="{{ url('/') }}#pricing" class="hover:text-[#EB7424] transition-colors">Pengiriman tanpa pembulatan</a></li>
            <li><a href="{{ url('/') }}#services" class="hover:text-[#EB7424] transition-colors">Packing Paket</a></li>
            <li><a href="{{ url('/') }}#resi" class="hover:text-[#EB7424] transition-colors">Tracking Resi</a></li>
          </ul>
        </div>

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

        <div class="lg:col-span-3 space-y-3">
          <h3 class="text-sm font-bold text-white">Kontak &amp; Lacak Cepat</h3>
          <p class="text-xs text-[#A8A29E]">
            Telepon / WhatsApp:
            <a href="https://wa.me/6282238679940" target="_blank" rel="noopener noreferrer" class="text-white font-semibold hover:text-[#EB7424] transition-colors">
              +62 822-3867-9940
            </a>
          </p>
          <form onsubmit="event.preventDefault(); goToResi('footerResiInput');"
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

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    const currentResi = @json($resi);
    const customerName = @json($order->customer->name ?? 'Pelanggan');
    const baseUrl = "{{ url('/') }}";

    function goToResi(inputId) {
      const el = document.getElementById(inputId);
      const val = el ? el.value.trim() : '';
      if (!val) {
        alert('Mohon masukkan nomor resi terlebih dahulu.');
        if (el) el.focus();
        return;
      }
      window.location.href = `${baseUrl}/paket-new/${encodeURIComponent(val)}`;
    }

    function showToast(message, type = 'alert-success') {
      const el = document.getElementById('toastAlert');
      if (!el) return;
      el.className = 'mb-6 rounded-2xl p-4 text-sm font-semibold flex items-center justify-between gap-3 border';
      if (type === 'alert-success') {
        el.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-800');
      } else if (type === 'alert-warning') {
        el.classList.add('bg-amber-50', 'border-amber-200', 'text-amber-800');
      } else {
        el.classList.add('bg-red-50', 'border-red-200', 'text-red-800');
      }
      el.innerHTML = `<span>${message}</span><button type="button" onclick="this.parentElement.classList.add('hidden')" class="text-xs underline cursor-pointer">Tutup</button>`;
      el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Modal helpers
    function openInfoPopup() { document.getElementById('infoPopup')?.classList.remove('hidden'); }
    function closeInfoPopup() { document.getElementById('infoPopup')?.classList.add('hidden'); }
    function toggleModalLainnya() { document.getElementById('popup-lainnya')?.classList.toggle('hidden'); }
    function togglePopup() { document.getElementById('popup-ulasan')?.classList.toggle('hidden'); }

    function openModal() {
      const m = document.getElementById('konfirmasiModal');
      if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
    }
    function closeModal() {
      const m = document.getElementById('konfirmasiModal');
      if (m) { m.classList.remove('flex'); m.classList.add('hidden'); }
    }

    function openPopup(id) {
      ['popupInfo', 'popupPisah', 'popupKurir', 'popupPedalaman'].forEach(p => {
        document.getElementById(p)?.classList.add('hidden');
      });
      document.getElementById(id)?.classList.remove('hidden');
    }

    function closePopupAndBackToMain(id) {
      document.getElementById(id)?.classList.add('hidden');
      if (id !== 'popupInfo') {
        document.getElementById('popupInfo')?.classList.remove('hidden');
      }
    }

    // Close modals when clicking backdrop
    ['infoPopup', 'popup-ulasan', 'popupInfo', 'popupPisah', 'popupKurir', 'popupPedalaman', 'konfirmasiModal', 'popup-lainnya'].forEach(id => {
      const el = document.getElementById(id);
      if (el) {
        el.addEventListener('click', (e) => {
          if (e.target === el) {
            el.classList.add('hidden');
            el.classList.remove('flex');
          }
        });
      }
    });

    // Random 30% info popup for unpaid orders (preserved from paket2)
    @if ($belum_bayar->count() != 0)
      window.addEventListener('DOMContentLoaded', () => {
        if (Math.random() < 0.3) {
          openInfoPopup();
        }
      });
    @endif

    // Interactive Rating Stars
    const stars = document.querySelectorAll('#rating-stars i');
    const ratingValue = document.getElementById('rating-value');
    stars.forEach(star => {
      star.addEventListener('click', () => {
        const rating = Number(star.getAttribute('data-value'));
        if (ratingValue) ratingValue.value = rating;
        stars.forEach(s => {
          const val = Number(s.getAttribute('data-value'));
          s.classList.toggle('text-[#F59E0B]', val <= rating);
          s.classList.toggle('text-gray-300', val > rating);
        });
      });
    });

    // Multi-select helpers for Pisahkan, Kurirkan, Luar Kota
    const selectedPaket = [];
    const selectedPaketKurir = [];
    const selectedPedalaman = [];

    function toggleCardSelection(list, element) {
      const resi = element.dataset.resi;
      const harga = element.dataset.harga;
      const via = element.dataset.via;
      const idx = list.findIndex(p => p.resi === resi);
      if (idx > -1) {
        list.splice(idx, 1);
        element.classList.remove('ring-2', 'ring-[#EB7424]', 'bg-[#FFF7EF]', 'border-[#EB7424]');
      } else {
        list.push({ resi, harga, via });
        element.classList.add('ring-2', 'ring-[#EB7424]', 'bg-[#FFF7EF]', 'border-[#EB7424]');
      }
    }

    function toggleSelect(el) { toggleCardSelection(selectedPaket, el); }
    function togglePaketKurirSelect(el) { toggleCardSelection(selectedPaketKurir, el); }
    function togglePedalamanSelect(el) { toggleCardSelection(selectedPedalaman, el); }

    function sendWhatsApp() {
      if (selectedPaket.length === 0) { alert('Silakan pilih minimal satu paket terlebih dahulu.'); return; }
      let message = `Tolong untuk pisahkan paket\nNama: ${customerName}\n\n`;
      selectedPaket.forEach(p => {
        message += `Resi: ${p.resi}\nHarga: Rp ${p.harga}\nVia ${p.via}\nLink: https://jastiphabibi/paket/${p.resi}\n------------------------------\n`;
      });
      message += `Terimakasih`;
      window.open(`https://wa.me/6282238679940?text=${encodeURIComponent(message)}`, '_blank');
    }

    function sendKurirWhatsApp() {
      const selectEl = document.getElementById('selectedKurir');
      const value = selectEl ? selectEl.value : '';
      if (!value || selectedPaketKurir.length === 0) {
        alert('Silakan pilih kurir dan setidaknya satu paket.');
        return;
      }
      const [nomor, kurirName] = value.split('|');
      let message = `Pak ${kurirName}, Tolong kurirkan paket saya\nNama : ${customerName}\n`;
      selectedPaketKurir.forEach(p => {
        message += `\nResi: ${p.resi}\nHarga: Rp ${p.harga}\nVia ${p.via}\nLink: https://jastiphabibi/paket/${p.resi}\n------------------------------`;
      });
      message += `\n\nKe Alamat : \n\n\n\n------------------------------\nPesan ini di generate langsung oleh Web Jastip Habibi,dan ${customerName} merupakan pelanggan jastip habibi`;
      window.open(`https://wa.me/${nomor}?text=${encodeURIComponent(message)}`, '_blank');
    }

    function sendPedalamanWhatsApp() {
      if (selectedPedalaman.length === 0) { alert('Silakan pilih minimal satu paket terlebih dahulu.'); return; }
      let message = `Tolong siapkan paket saya untuk dikirim luar kota\nNama: ${customerName}\n\n`;
      selectedPedalaman.forEach(p => {
        message += `Resi: ${p.resi}\nHarga: Rp ${p.harga}\nVia ${p.via}\nLink: https://jastiphabibi/paket/${p.resi}\n------------------------------\n`;
      });
      message += `Terimakasih`;
      window.open(`https://wa.me/6282238679940?text=${encodeURIComponent(message)}`, '_blank');
    }

    // Status icons (7 stages)
    function getStatusIcon(id) {
      switch (id) {
        case 1: return '<i class="fas fa-box"></i>';
        case 2: return '<i class="fas fa-boxes-packing"></i>';
        case 3: return '<i class="fas fa-shipping-fast"></i>';
        case 4: return '<i class="fas fa-location-dot"></i>';
        case 5: return '<i class="fas fa-receipt"></i>';
        case 6: return '<i class="fas fa-box-open"></i>';
        case 7: return '<i class="fas fa-handshake"></i>';
        default: return '<i class="fas fa-circle"></i>';
      }
    }

    function loadStatusIcons(noResi) {
      fetch(`${baseUrl}/status-icons/${encodeURIComponent(noResi)}`)
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            const container = document.getElementById('status-icons');
            container.innerHTML = '';
            data.data.forEach(status => {
              const div = document.createElement('div');
              div.className = 'flex flex-col items-center text-center';
              div.innerHTML = `
                <div class="w-11 h-11 rounded-full flex items-center justify-center text-sm mb-2 transition-all ${
                  status.done
                    ? 'bg-[#EB7424] text-white shadow-md shadow-orange-500/25'
                    : 'bg-[#FAF5EE] text-[#B5AAA0] border border-[#EFE5D8]'
                }">
                  ${getStatusIcon(status.id)}
                </div>
                <span class="text-[11px] leading-tight font-semibold ${status.done ? 'text-[#1A1A1A]' : 'text-[#9C948C]'}">${status.name}</span>
              `;
              container.appendChild(div);
            });
          }
        });
    }

    function formatTanggalIndo(tanggalString) {
      if (!tanggalString) return '-';
      const tanggal = new Date(tanggalString);
      return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
      }).format(tanggal);
    }

    // Submit bukti pembayaran
    $('#btnKonfirmasi').click(function () {
      const btn = $(this);
      $('.add-save-loading').removeClass('hidden');
      btn.prop('disabled', true);

      const formData = new FormData($('#formPembayaran')[0]);
      const fotoBukti = $('#foto_bukti')[0]?.files?.[0];
      if (fotoBukti) {
        formData.set('foto_bukti', fotoBukti);
      }

      $.ajax({
        type: 'POST',
        url: `${baseUrl}/storeProofPayment`,
        data: formData,
        processData: false,
        contentType: false,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
          $('.add-save-loading').addClass('hidden');
          btn.prop('disabled', false);
          closeModal();
          $('#foto_bukti').val('');
          showToast(response.message || 'Bukti pembayaran berhasil dikirim.', response.alert || 'alert-success');
        },
        error: function (xhr) {
          $('.add-save-loading').addClass('hidden');
          btn.prop('disabled', false);
          showToast('Terjadi kesalahan saat mengirim bukti pembayaran.', 'alert-danger');
        }
      });
    });

    // Load Invoice Detail & Check Delay
    function loadData() {
      $.getJSON(`${baseUrl}/order/get-by-resi-api/${encodeURIComponent(currentResi)}`, function (data) {
        const d = data['data'];
        if (!d) return;

        const viaLabel = d.transportation_type == 1 ? 'Udara' : 'Laut';
        const viaIcon = d.transportation_type == 1 ? 'fa-plane' : 'fa-ship';

        let otherFees = '';
        $.each(d.order_fees || [], function (key, val) {
          otherFees += `
            <div class="flex items-center justify-between text-sm py-2">
              <span class="text-[#6B6661]">${val.name}</span>
              <span class="font-semibold text-[#1A1A1A]">Rp ${Number(val.pivot.fee).toLocaleString('id-ID')}</span>
            </div>`;
        });

        let estimasi = '';
        if (d.order_cartons && d.order_cartons.length > 0 && d.order_cartons[0].date_estimation) {
          estimasi = `
            <div class="mt-4 bg-[#FFF7EF] border border-[#F5C59A] rounded-2xl p-4 text-center">
              <p class="text-[11px] font-bold uppercase tracking-wider text-[#B8500E]">Estimasi Paket Sampai</p>
              <p class="text-lg font-extrabold text-[#1A1A1A] mt-0.5">${formatTanggalIndo(d.order_cartons[0].date_estimation)}</p>
            </div>`;
        }

        const discountAmount = Number(d.discount_amount || 0);
        const discountPercent = Number(d.discount_percent || 0);
        const promoName = d.promo?.name || 'Promo Pengiriman';
        const originalTotal = Number(d.total_fee) + discountAmount;
        const formattedPercent = Number.isInteger(discountPercent)
          ? discountPercent
          : Number(discountPercent.toFixed(1));

        const promoBadgeHtml = discountAmount > 0 ? `
          <div class="mt-2 inline-flex flex-wrap items-center gap-1.5 px-3 py-1 rounded-full bg-[#ECFDF5] border border-[#A7F3D0] text-[#065F46] text-xs font-extrabold">
            <i class="fas fa-tag text-[#10B981] text-[11px]"></i>
            <span>Hemat ${formattedPercent}%</span>
            <span class="font-semibold text-[#047857]">(-Rp ${discountAmount.toLocaleString('id-ID')})</span>
          </div>` : '';

        const promoRowHtml = discountAmount > 0 ? `
          <div class="flex items-center justify-between text-sm py-2 text-[#059669]">
            <span class="font-semibold">
              <i class="fas fa-tag text-[11px] mr-1"></i>${promoName} (Hemat ${formattedPercent}%)
            </span>
            <span class="font-bold">- Rp ${discountAmount.toLocaleString('id-ID')}</span>
          </div>` : '';

        const html = `
          <div class="bg-[#1A1A1A] px-6 py-5 text-white flex items-center justify-between gap-3 rounded-xl">
            <div>
              <p class="text-[11px] uppercase tracking-wider text-[#A8A29E] font-semibold">Nomor Resi</p>
              <p class="text-xl font-extrabold tracking-tight mt-0.5">${d.no_resi}</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white text-black text-xs font-bold shrink-0">
              <i class="fas ${viaIcon} text-[11px]"></i> ${viaLabel}
            </span>
          </div>

          <div class="p-6 space-y-5">
            <!-- Customer & Total -->
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-[#F2E9DD]">
              <div>
                <p class="text-xs text-[#8C837A] font-medium">Total Tagihan</p>
                ${discountAmount > 0 ? `<p class="text-xs font-semibold text-[#9C948C] line-through mt-0.5">Rp ${originalTotal.toLocaleString('id-ID')}</p>` : ''}
                <p class="text-2xl sm:text-3xl font-extrabold text-[#EB7424] mt-0.5">
                  Rp ${Number(d.total_fee).toLocaleString('id-ID')}
                </p>
                ${promoBadgeHtml}
              </div>
              <div class="text-right">
                <p class="text-sm font-bold text-[#1A1A1A]">${d.customer?.name ?? '-'}</p>
                <p class="text-xs text-[#78716C] mt-0.5">${d.customer?.phone ?? '-'}</p>
              </div>
            </div>

            <!-- Metadata Grid -->
            <div class="grid grid-cols-2 gap-3">
              <div class="bg-[#FAF5EE] rounded-2xl p-3.5 border border-[#F0E6D8]">
                <p class="text-[11px] text-[#8C837A] font-semibold">Tanggal Timbang</p>
                <p class="text-sm font-extrabold text-[#1A1A1A] mt-0.5">${formatTanggalIndo(d.date)}</p>
              </div>
              <div class="bg-[#FAF5EE] rounded-2xl p-3.5 border border-[#F0E6D8]">
                <p class="text-[11px] text-[#8C837A] font-semibold">Tujuan</p>
                <p class="text-sm font-extrabold text-[#1A1A1A] mt-0.5">${d.subdivision?.name ?? '-'} (${viaLabel})</p>
              </div>
              <div class="bg-[#FAF5EE] rounded-2xl p-3.5 border border-[#F0E6D8]">
                <p class="text-[11px] text-[#8C837A] font-semibold">Berat Aktual</p>
                <p class="text-sm font-extrabold text-[#1A1A1A] mt-0.5">${d.weight_item ?? 0} Kg</p>
              </div>
              <div class="bg-[#FAF5EE] rounded-2xl p-3.5 border border-[#F0E6D8]">
                <p class="text-[11px] text-[#8C837A] font-semibold">Volume</p>
                <p class="text-sm font-extrabold text-[#1A1A1A] mt-0.5">${d.weight_volume ? d.weight_volume + ' Kg' : '-'}</p>
              </div>
            </div>

            <!-- Rincian Biaya -->
            <div class="pt-2 border-t border-[#F2E9DD] divide-y divide-[#F5EFE6]">
              <div class="flex items-center justify-between text-sm py-2">
                <span class="text-[#6B6661]">Harga Pengiriman</span>
                <span class="font-semibold text-[#1A1A1A]">Rp ${Number(d.postal_fee).toLocaleString('id-ID')}</span>
              </div>
              ${otherFees}
              ${promoRowHtml}
              <div class="flex items-center justify-between text-sm pt-3 font-extrabold text-[#1A1A1A]">
                <span>Total Harga</span>
                <span class="text-[#EB7424]">Rp ${Number(d.total_fee).toLocaleString('id-ID')}</span>
              </div>
            </div>

            ${d.description ? `
              <div class="bg-[#FAF5EE] rounded-xl px-4 py-3 text-xs text-[#57524D] italic border border-[#EFE5D8]">
                <i class="fas fa-note-sticky text-[#EB7424] mr-1.5 not-italic"></i>${d.description}
              </div>` : ''}

            ${estimasi}
          </div>
        `;

        $('#invoiceContent').html(html);

        // Check Package Delay
        if (d.order_cartons && d.order_cartons.length > 0 && d.order_cartons[0].date_estimation) {
          const dateEstimation = new Date(d.order_cartons[0].date_estimation);
          const today = new Date();
          dateEstimation.setHours(0, 0, 0, 0);
          today.setHours(0, 0, 0, 0);
          const diffDays = Math.ceil((today - dateEstimation) / (1000 * 60 * 60 * 24));

          if (diffDays >= 1) {
            $.getJSON(`${baseUrl}/order/get-status-by-resi2/${encodeURIComponent(currentResi)}`, function (statusData) {
              const statuses = statusData['data'] || [];
              const hasInput = statuses.some(s => s.status_id === 1);
              const hasSampai = statuses.some(s => s.status_id === 4);
              const hasSiap = statuses.some(s => s.status_id === 6);
              const hasSudah = statuses.some(s => s.status_id === 7);

              if (hasInput && !hasSampai && !hasSiap && !hasSudah) {
                $('#delayWarningCard').removeClass('hidden');
              } else if ((hasSampai || hasSiap) && !hasSudah) {
                $('#sampaiWarningCard').removeClass('hidden');
              }
            });
          }
        }
      });
    }

    $(document).ready(function () {
      loadStatusIcons(currentResi);
      loadData();
    });
  </script>
</body>

</html>
