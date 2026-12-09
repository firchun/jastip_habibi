<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
  <title>Login - Jastip Habibi</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="{{ asset('img/crop-logo.png') }}" type="image/png" />
  <meta name="description" content="Masuk ke dashboard operasional Jastip Habibi - Pengiriman Termurah se-Papua." />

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

    .page-surface {
      background: radial-gradient(circle at 18% 22%, rgba(251, 189, 128, 0.34) 0%, rgba(253, 232, 206, 0.18) 38%, rgba(253, 249, 244, 0) 68%),
        radial-gradient(circle at 86% 80%, rgba(235, 116, 36, 0.12) 0%, rgba(253, 249, 244, 0) 55%),
        #FDF9F4;
    }

    .brand-panel {
      background: linear-gradient(145deg, #FDEBD6 0%, #FCD6AE 52%, #F6BC83 100%);
    }
  </style>
</head>

<body class="min-h-screen page-surface antialiased selection:bg-[#EB7424] selection:text-white flex flex-col">

  <!-- Minimal Header -->
  <header class="w-full py-5 px-5 sm:px-8">
    <div class="max-w-6xl mx-auto flex items-center justify-between gap-4">
      <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
        <img src="{{ asset('img/logo-jastip.png') }}" alt="Jastip Habibi" class="h-9 sm:h-10 w-auto object-contain">
      </a>

      <div class="flex items-center gap-2.5">
        <a href="{{ url('/') }}#resi"
          class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/90 hover:bg-white border border-[#EDE2D4] text-xs font-semibold text-[#57524D] hover:text-[#EB7424] transition-colors">
          <i class="fas fa-search text-[11px] text-[#EB7424]"></i> Cek Resi
        </a>
        <a href="{{ url('/') }}"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/90 hover:bg-[#EB7424] border border-[#EDE2D4] hover:border-[#EB7424] text-xs font-bold text-[#1A1A1A] hover:text-white transition-all">
          <i class="fas fa-arrow-left text-[11px]"></i> Beranda
        </a>
      </div>
    </div>
  </header>

  <!-- Main Centered Split Login Card -->
  <main class="flex-1 flex items-center justify-center px-5 sm:px-8 py-6 sm:py-10">
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-[0_24px_60px_-24px_rgba(120,65,20,0.18)] border border-[#EFE5D8] overflow-hidden grid grid-cols-1 lg:grid-cols-12">

      <!-- Left Brand Showcase Panel (Desktop) -->
      <div class="hidden lg:flex lg:col-span-5 brand-panel p-10 flex-col justify-between relative overflow-hidden">
        <!-- Subtle decorative shapes -->
        <div class="absolute -top-16 -right-16 w-56 h-56 rounded-full bg-white/25 pointer-events-none"></div>
        <div class="absolute -bottom-20 -left-16 w-60 h-60 rounded-full bg-[#EB7424]/15 pointer-events-none"></div>

        <div class="relative z-10 space-y-3">
        
          <h2 class="text-2xl xl:text-3xl font-extrabold text-[#1A1A1A] leading-tight">
            Kelola Pengiriman<br>Jakarta – Merauke<br>Lebih Mudah.
          </h2>
          <p class="font-handwriting text-2xl text-[#5C3A1E] -rotate-2 pt-1">
            Tanpa pembulatan, tanpa drama!
          </p>
        </div>

        <!-- Illustration -->
        <div class="relative z-10 my-6 flex items-center justify-center">
          <div class="w-56 h-56 rounded-full bg-white/45 flex items-center justify-center p-4">
            <img src="{{ asset('img/pengiriman.png') }}" alt="Ilustrasi Pengiriman Jastip Habibi"
              class="w-48 h-auto object-contain drop-shadow-[0_14px_20px_rgba(120,65,20,0.18)]">
          </div>
        </div>

        <!-- Mini Feature List -->
        <div class="relative z-10 space-y-2.5 text-xs font-semibold text-[#4B3A2A]">
          <div class="flex items-center gap-2.5 bg-white/60 backdrop-blur px-3.5 py-2 rounded-xl">
            <i class="fas fa-scale-balanced text-[#EB7424]"></i>
            <span>Perhitungan berat aktual per gram</span>
          </div>
          <div class="flex items-center gap-2.5 bg-white/60 backdrop-blur px-3.5 py-2 rounded-xl">
            <i class="fas fa-route text-[#EB7424]"></i>
            <span>Monitoring resi &amp; status paket real-time</span>
          </div>
        </div>
      </div>

      <!-- Right Form Panel -->
      <div class="lg:col-span-7 p-7 sm:p-10 lg:p-12 flex flex-col justify-center">
        <div class="w-full max-w-md mx-auto">
          <!-- Heading -->
          <div class="mb-7">
            <div class="w-8 h-[3px] bg-[#EB7424] rounded-full mb-3"></div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1A1A1A] tracking-tight">Selamat Datang</h1>
            <p class="text-sm text-[#6B6661] mt-1.5">
              Masuk ke akun Anda untuk mengakses dashboard Jastip Habibi.
            </p>
          </div>

          <!-- Session Error / Status Alert -->
          @if (session('error'))
            <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm font-semibold text-red-700 flex items-center gap-2.5">
              <i class="fas fa-circle-exclamation shrink-0"></i>
              <span>{{ session('error') }}</span>
            </div>
          @endif

          @if (session('status'))
            <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-semibold text-emerald-700 flex items-center gap-2.5">
              <i class="fas fa-circle-check shrink-0"></i>
              <span>{{ session('status') }}</span>
            </div>
          @endif

          <!-- Login Form -->
          <form method="POST" action="{{ route('login') }}" id="kt_login_signin_form" class="space-y-5" x-data="{ showPass: false }">
            @csrf

            <!-- Email -->
            <div>
              <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#57524D] mb-2">
                Email
              </label>
              <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#9C948C]">
                  <i class="fas fa-envelope text-sm"></i>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                  placeholder="nama@email.com"
                  class="w-full bg-[#FAF5EE] focus:bg-white border {{ $errors->has('email') ? 'border-red-400' : 'border-[#E7DBCC]' }} rounded-2xl pl-11 pr-4 py-3.5 text-sm font-medium text-[#1A1A1A] placeholder-[#A8A098] focus:outline-none focus:border-[#EB7424] focus:ring-4 focus:ring-[#EB7424]/15 transition-all" />
              </div>
              @error('email')
                <p class="mt-1.5 text-xs font-semibold text-red-600 flex items-center gap-1.5" role="alert">
                  <i class="fas fa-circle-exclamation text-[11px]"></i> {{ $message }}
                </p>
              @enderror
            </div>

            <!-- Password -->
            <div>
              <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#57524D]">
                  Password
                </label>
              </div>
              <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#9C948C]">
                  <i class="fas fa-lock text-sm"></i>
                </span>
                <input id="password" :type="showPass ? 'text' : 'password'" name="password" required autocomplete="current-password"
                  placeholder="Masukkan password Anda"
                  class="w-full bg-[#FAF5EE] focus:bg-white border {{ $errors->has('password') ? 'border-red-400' : 'border-[#E7DBCC]' }} rounded-2xl pl-11 pr-12 py-3.5 text-sm font-medium text-[#1A1A1A] placeholder-[#A8A098] focus:outline-none focus:border-[#EB7424] focus:ring-4 focus:ring-[#EB7424]/15 transition-all" />
                <button type="button" @click="showPass = !showPass" aria-label="Tampilkan atau sembunyikan password"
                  class="absolute right-3.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full text-[#8C837A] hover:text-[#EB7424] flex items-center justify-center transition-colors cursor-pointer">
                  <i class="fas text-sm" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
              </div>
              @error('password')
                <p class="mt-1.5 text-xs font-semibold text-red-600 flex items-center gap-1.5" role="alert">
                  <i class="fas fa-circle-exclamation text-[11px]"></i> {{ $message }}
                </p>
              @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between pt-0.5">
              <label class="inline-flex items-center gap-2.5 text-xs sm:text-sm text-[#57524D] cursor-pointer select-none">
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                  class="w-4 h-4 rounded accent-[#EB7424] border-[#D6CBC0]">
                <span>Ingat saya di perangkat ini</span>
              </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="kt_login_signin_submit"
              class="w-full py-3.5 px-6 rounded-full bg-[#EB7424] hover:bg-[#D46216] text-white font-bold text-sm sm:text-base shadow-lg shadow-orange-500/25 hover:shadow-orange-500/35 flex items-center justify-center gap-2 transition-all cursor-pointer">
              <span>Sign In</span>
              <i class="fas fa-arrow-right text-xs"></i>
            </button>
          </form>

          <!-- Help / Footer Note -->
          <div class="mt-8 pt-6 border-t border-[#F2E9DD] flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#8C837A]">
            <span>&copy; 2020-{{ date('Y') }} Jastip Habibi</span>
           
          </div>
        </div>
      </div>
    </div>
  </main>

</body>

</html>
