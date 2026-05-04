@extends('layouts.home')
@section('main')
      <section class="py-16 px-4" id="home">
        <div class="container mx-auto flex flex-col-reverse lg:flex-row items-center gap-12">
          <!-- Teks -->
          <div class="lg:w-1/2 text-center lg:text-left">
            <h1
              class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-sky-900 via-orange-500 to-orange-500 mb-4">
              Bayar Sesuai Berat!<br>
              Tanpa Pembulatan.<br>
              Tanpa Drama.
            </h1>
            <p class="text-slate-500  text-lg">
              Nikmati layanan pengiriman dengan perhitungan berat aktual tanpa pembulatan ke atas. Cocok untuk
              pengiriman barang kecil hingga besar, bayar sesuai apa yang kamu kirim.
            </p>
          </div>

          <!-- Gambar -->
          <div class="lg:w-1/2 text-center">
            <img src="{{ asset('img/pengiriman.png') }}" alt="Transportasi" class="mx-auto lg:mx-0 w-100 bg-blend-darken">
          </div>
        </div>
      </section>
       <section class="mb-4" x-data="{ tab: 'jakarta' }">
        <div class="flex space-x-4 mb-4 justify-center">
          <button @click="tab = 'jakarta'"
            :class="tab === 'jakarta' ? 'border-b-2 border-orange-500 text-orange-500 ' : 'text-gray-600 dark:text-gray-400'"
            class="pb-2 font-medium transition-colors duration-200">
            Jakarta - Merauke
          </button>
          <button @click="tab = 'merauke'"
            :class="tab === 'merauke' ? 'border-b-2 border-orange-500 text-orange-500 ' : 'text-gray-600 dark:text-gray-400'"
            class="pb-2 font-medium transition-colors duration-200">
            Merauke - Jakarta
          </button>
        </div>
        <div class="max-w-4xl mx-auto  transition-all duration-300">
          <!-- Tabs Navigation -->
          <!-- Tab Content -->

          <div x-show="tab === 'jakarta'" x-transition>
            <div class="text-zinc-700 leading-relaxed bg-white rounded-xl p-6 backdrop-blur-lg mb-3">
              <strong class="text-orange-500">Menggunakan E-comerce : </strong>
              <span class="text-sm text-white px-2 bg-orange-500 rounded">Shopee</span>
              <span class="text-sm text-white px-2 bg-green-700 rounded">Toko Pedia</span>
              <span class="text-sm text-white px-2 bg-purple-700 rounded">Lazada</span>
              <span class="text-sm text-white px-2 bg-zinc-800 rounded">Lainnya..</span>
              <br>
              <br>
              Gunakan nama pengirim : <span class="text-white px-2 bg-orange-500 rounded">Namamu express/reguler/laut</span><br>
              Rubah Lokasi pengiriman pada alamat berikut :
              <br>
              <div class="text-white p-2 bg-orange-500 rounded-2xl mb-2">
                <span class="block ">Ruko Warna Ungu, Ruko Puri Beta 2</span>
                Jl. Puri Beta Sel. Raya, Jl. Taman Buah Raya No.65, RT.003/RW.013,Larangan Utara, Larangan,Kota Tangerang, Banten 15154

              </div>
              Silakan lakukan konfirmasi pengiriman melalui WhatsApp ke nomor:
              <a href="https://wa.me/6282238679940" target="_blank" class="text-blue-600 underline">+62
                822-3867-9940</a>

            </div>
            <div class="text-zinc-700 leading-relaxed bg-white rounded-xl p-6 backdrop-blur-lg">
              <strong class="text-orange-500">Tanpa E-comerce :</strong><br><br>
              Kirim barangmu ke Lokasi berikut :
              <br>
              <div class="text-white p-2 bg-orange-500 rounded-2xl mb-2">
                <span class="block ">Ruko Warna Ungu, Ruko Puri Beta 2</span>
                Jl. Puri Beta Sel. Raya, Jl. Taman Buah Raya No.65, RT.003/RW.013, Larangan Utara, Larangan,Kota Tangerang
                , Banten 15154
              </div>
              Silakan lakukan konfirmasi pengiriman melalui WhatsApp ke nomor:
              <a href="https://wa.me/6282238679940" target="_blank" class="text-blue-600 underline">+62
                822-3867-9940</a>
            </div>
          </div>

          <div x-show="tab === 'merauke'" x-transition>
            <p
              class="text-zinc-700 leading-relaxed text-zinc-700 leading-relaxed bg-white rounded-xl p-6 backdrop-blur-lg mb-3">
              <strong class="text-orange-500">Pengiriman Kendaraan : </strong><br>
              Barang akan dikirim menuju pulau Jawa setelah konfirmasi diterima. Mohon pastikan alamat penerima dan
              kontak tersedia dengan jelas.
              <br><br>
              Untuk pengiriman kendaraan, biaya dan prosedur pengiriman akan disesuaikan berdasarkan <strong>tipe
                kendaraan</strong> dan <strong>kapasitas mesin (CC)</strong>.
              <br><br>
              Silakan hubungi customer service untuk mendapatkan rincian biaya dan estimasi waktu pengiriman kendaraan:
              <a href="https://wa.me/6282238679940" target="_blank" class="text-blue-600 underline">+62
                822-3867-9940</a>
              <br><br>
              Pengiriman akan diproses dalam waktu yang ditentukan oleh jasa ekspedisi setelah proses validasi dan
              konfirmasi selesai.
            </p>
          </div>
        </div>

      </section>

      <section class="px-4 py-10 " id="about">
        <div class="max-w-6xl mx-auto flex flex-col lg:flex-row items-center gap-8">
          <!-- Gambar di kiri -->
          <div class="lg:w-1/2 text-center lg:text-left">
            <img src="{{ asset('img/crop-logo.png') }}" alt="logo" class="mx-auto lg:mx-0 w-72">
          </div>

          <!-- Teks di kanan -->
          <div class="lg:w-1/1">
            <h2
              class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-sky-900 via-orange-500 to-orange-500 mb-4">
              Tentang Kami
            </h2>
            <p class="text-sky-800 text-lg text-justify">
              Jastip Habibi telah berpengalaman lebih dari 5 tahun dalam bidang ekspedisi dan pengiriman paket di Merauke – Papua. Kami dikenal sebagai layanan pengiriman dengan harga paling terjangkau, cepat, dan aman. Dengan kepercayaan dari lebih dari 6.000+ pelanggan aktif dan jutaan paket yang kami proses setiap bulan, Jastip Habibi menjadi pilihan utama untuk pengiriman dari Jakarta ke Merauke, maupun sebaliknya. Layanan kami mencakup pengiriman via udara express, reguler, serta laut, menyesuaikan kebutuhan dan anggaran pelanggan. Komitmen kami adalah memberikan layanan terbaik dan memuaskan bagi semua pelanggan kami.
            </p>
          </div>
        </div>
      </section>
      <!-- Wrapper for Pricing and Calculation -->
      <section class="PricingAndCalculate relative my-10 px-4 md:px-8 lg:px-16" id="pricing">
        <h2
          class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-sky-900 via-orange-500 to-sky-500 mt-10 text-center mb-4">
          Harga
        </h2>
      
        <div class="w-full bg-gradient-to-br from-slate-400/50 to-white/50 rounded-[40px] border-[3px] border-white p-5">
          <!-- Grid Layout -->
          <div class="mt-8 grid grid-cols-1 lg:grid-cols-[1fr_2fr] gap-8">
            <!-- Left Section (Tabs) -->
            <div class="flex flex-col space-y-6">
              <button id="tab-express"
                class="tab-btn text-sky-900 text-2xl font-bold font-['Lexend'] px-6 py-4 rounded-full bg-white  "
                onclick="selectType('express')">Udara Express</button>
              <button id="tab-reguler"
                class="tab-btn text-sky-900 text-2xl font-bold font-['Lexend'] px-6 py-4 rounded-full bg-white  "
                onclick="selectType('reguler')">Udara Reguler</button>
              <button id="tab-laut"
                class="tab-btn text-sky-900 text-2xl font-bold font-['Lexend'] px-6 py-4 rounded-full bg-white  "
                onclick="selectType('laut')">Kapal / Laut</button>
            </div>
      
            <!-- Right Section (Calculate) -->
            <div class="space-y-6">
              <div class="bg-white rounded-[31px] px-6 py-4">
                <span id="pricingText" class="text-sky-900 text-xl font-bold font-['Lexend']">Rp 100.000 /Kilogram | Rp
                  1.000 /Gram</span>
              </div>
      
              <div class="text-sky-900 text-2xl font-bold font-['Lexend']">Simulasikan:</div>
              <hr class="border border-white">
      
              <div class="flex flex-col md:flex-row items-start md:items-center gap-4">
                <input type="number" id="weightInput" placeholder="Berat gram"
                  class="w-full md:w-44 h-12 rounded-3xl bg-white px-4" value="0" />
                <span class="text-sky-900 text-xl font-bold font-['Lexend']" id="pricingCalculate"> gram x Rp 1.000 </span>
              </div>
      
              <div class="flex flex-col md:flex-row justify-start gap-4">
                <div class="w-full md:w-96 h-20 bg-sky-900 rounded-[43px] flex items-center justify-center">
                  <span id="totalPrice" class="text-white text-4xl font-bold font-['Lexend']">Rp 0</span>
                </div>
                <button onclick="calculateTotal()"
                  class="w-full md:w-56 h-20 bg-white rounded-full text-sky-900 text-2xl font-bold font-['Lexend'] border border-sky-900 hover:bg-sky-900 hover:text-white">Hitung</button>
              </div>
            </div>
          </div>
        </div>


       <section class="px-4 py-20 mt-4 " id="resi">
        <div class=" mx-auto text-center">
          <div class="max-w-4xl mx-auto text-center">
            <h2
              class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-sky-900 via-orange-500 to-sky-500 mb-4">
              Cek Resi
            </h2>
            <p class="text-slate-500  mb-4">Terimakasih telah mempercayakan paket anda pada pengiriman kami,<br>
              silahkan cek resi paket anda pada form di bawah</p>
            <div class="flex justify-center space-x-5 mt-2">
              <input id="resiInput" type="text" class="w-full p-4 border bg-white rounded-full border-sky-900"
                placeholder="Masukkan Nomor Resi">
              <button onclick="cekResi()" 
                class="bg-sky-900 text-white px-10 py-2 rounded-full hover:bg-white hover:text-sky-900">
                Cek!!
              </button>
            </div>
          </div>
      </section>
        <!-- Testimonials Section (Grid Layout) -->
        <section class="mb-3">
          <h2
            class="text-center text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-sky-900 via-orange-500 to-sky-500 mb-5">
            Ulasan mereka?
          </h2>
          <div class="mb-6">

            <div class="flex items-center justify-center mb-3">
              <div class="text-3xl space-x-1">
                <!--<i class="text-yellow-400 fas fa-star"></i>-->
                <!--<i class="text-yellow-400 fas fa-star"></i>-->
                <!--<i class="text-yellow-400 fas fa-star"></i>-->
                <!--<i class="text-yellow-400 fas fa-star"></i>-->
                <!--<i class="text-neutral-400 fas fa-star"></i>-->
               @php
                    $avg = $ratings->filter(fn($r) => $r->rating > 3)->avg('rating');
                @endphp
                
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= floor($avg))
                        <i class="text-yellow-400 fas fa-star"></i>
                    @elseif ($i - $avg < 1)
                        <i class="text-yellow-400 fas fa-star-half-alt"></i>
                    @else
                        <i class="text-neutral-400 fas fa-star"></i>
                    @endif
                @endfor
              </div>
            </div>
            <h5 class="text-center mb-3"> {{ number_format($ratings->filter(fn($r) => $r->rating > 3)->avg('rating'), 1) }} out of {{$ratings->count() }} Review</h5>
            <div class="flex items-center justify-center space-x-2">

              <!--<button type="button" onclick="togglePopup()"-->
              <!--  class="inline-flex items-center px-4 py-2 text-sm font-medium text-sky-900 bg-white border border-sky-900 rounded-full hover:bg-sky-900 hover:text-white transition-colors duration-300">-->
              <!--  <i class="fas fa-star mr-2"></i> Beri Ulasan-->
              <!--</button>-->
                <button type="button" onclick="semuaulasan()"
                class="inline-flex items-center px-4 py-2 text-sm font-medium bg-purple-900 text-white border border-purple-900 rounded-full hover:bg-purple-900 hover:text-white transition-colors duration-300">
                <i class="fas fa-star mr-2"></i> Semua Ulasan
              </button>
            </div>
            <!-- Popup Modal semua ulasan -->
            <div id="popupModal" class="fixed inset-0 bg-black/10 backdrop-blur flex items-center justify-center hidden z-50">
              <div class="max-w-lg w-full p-6 relative">
                <!-- Tombol tutup -->
                <button onclick="closePopup()" class="w-full bg-red-500 text-white text-xl py-2 font-bold rounded-xl mb-2">Close</button>
                
                <div class="space-y-4 max-h-[80vh] overflow-y-auto">
                   @foreach (
                        $ratings
                            ->filter(fn ($r) =>
                                $r->rating > 3 &&
                                !preg_match(
                                    '/\b(lama|lambat|terlambat|kendala|estimasi|kendalanya)\b|sangat\s+lama|belum\s+(tiba|sampai)/i',
                                    $r->ulasan
                                )
                            )
                            ->take(20)
                        as $rating
                    )
                     <!-- Testimonial 1 -->
                        <div
                          class="w-full h-auto bg-neutral-100 rounded-2xl p-3 flex flex-col  hover:opacity-100 transition-opacity hover:shadow-lg  transition-all duration-300">
                          <div class="h-auto bg-white rounded-lg mb-3 p-2  transition-colors duration-300">
                            <div class="text-black text-base font-semibold font-['Lexend']  transition-colors duration-300">
                              <span class="text-yellow-400"><i class=" fas fa-star"></i> {{$rating->rating}} </span> | <span class="font-semibold ">{{ $rating->nama ?? 'customer' }}</span> 
                            </div>
                            <p class="text-stone-500 text-xs font-normal font-['Lexend']">
                              {{ $rating->pekerjaan ?? '-' }}
                            </p>
                          </div>
                          <div class="h-auto bg-white rounded-lg p-4  transition-colors duration-300">
                            <p class="text-black text-base text-sm font-['Lexend']  transition-colors duration-300">
                              {{ $rating->ulasan }}
                            </p>
                          </div>
                        </div>
                    @endforeach
                </div>
              </div>
            </div>
            <!-- Popup -->
            <div id="popup-ulasan" class="fixed inset-0 backdrop-blur flex items-center justify-center hidden z-50">
              <div class="bg-white rounded-2xl shadow-lg p-6 w-full max-w-lg relative">
                <!-- Tombol Tutup -->
                <button onclick="togglePopup()"
                  class="absolute top-2 right-3 text-gray-500 hover:text-red-500 text-2xl">&times;</button>

                <h2 class="text-xl font-bold text-sky-900 mb-4 text-center">Tulis Ulasan Anda</h2>

               <form action="{{ route('rating.store') }}" method="POST">
                    @csrf
                  <!-- Rating -->
                  <div class="mb-4">
                    <div id="rating-stars" class="star-rating text-yellow-400 text-4xl space-x-1 text-center">
                      <i class="fas fa-star" data-value="1"></i>
                      <i class="fas fa-star" data-value="2"></i>
                      <i class="fas fa-star" data-value="3"></i>
                      <i class="fas fa-star" data-value="4"></i>
                      <i class="fas fa-star" data-value="5"></i>
                    </div>
                    <input type="hidden" name="rating" id="rating-value" value="5">
                  </div>

                  <!-- Nama -->
                  <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nama (opsional)</label>
                    <input type="text" name="nama" class="w-full border border-gray-300 rounded-2xl px-3 py-2" required>
                  </div>

                  <!-- Pekerjaan -->
                  <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Pekerjaan (opsional)</label>
                    <input type="text" name="pekerjaan" class="w-full border border-gray-300 rounded-2xl px-3 py-2"
                      required>
                  </div>

                  <!-- Isi Ulasan -->
                  <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Ulasan</label>
                    <textarea name="ulasan" rows="4" class="w-full border border-gray-300 rounded-2xl px-3 py-2"
                      required></textarea>
                  </div>

                  <!-- Tombol Submit -->
                  <button type="submit"
                    class="w-full bg-sky-900 text-white py-2 rounded-2xl hover:bg-sky-800 transition">Kirim
                    Ulasan</button>
                </form>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 gap-4  justify-items-center md:grid-cols-2 lg:grid-cols-3 lg:gap-6 mt-2 ">
                @if($ratings->count() > 0)
                    @foreach (
                        $ratings
                            ->filter(fn ($r) =>
                                $r->rating > 3 &&
                                !preg_match(
                                    '/\b(lama|lambat|terlambat|kendala|estimasi|kendalanya)\b|sangat\s+lama|belum\s+(tiba|sampai)/i',
                                    $r->ulasan
                                )
                            )
                            ->take(6)
                        as $rating
                    )
                     <!-- Testimonial 1 -->
                        <div
                          class="w-full h-auto bg-neutral-100 rounded-2xl p-3 flex flex-col  hover:opacity-100 transition-opacity hover:shadow-lg  transition-all duration-300">
                          <div class="h-auto bg-white rounded-lg mb-3 p-2  transition-colors duration-300">
                            <div class="text-black text-base font-['Lexend']  transition-colors duration-300">
                             <span class="text-yellow-400"><i class=" fas fa-star"></i> {{$rating->rating}} </span> | <span class="font-semibold ">{{ $rating->nama ?? 'customer' }}</span> 
                            </div>
                            <p class="text-stone-500 text-xs font-normal font-['Lexend']">
                              {{ $rating->pekerjaan ?? '-' }}
                            </p>
                          </div>
                          <div class="h-auto bg-white rounded-lg p-4  transition-colors duration-300">
                            <p class="text-black text-base text-sm font-['Lexend']  transition-colors duration-300">
                              {{ $rating->ulasan }}
                            </p>
                          </div>
                        </div>
                    @endforeach
                @else
                    <!-- Testimonial 1 -->
                    <div
                      class="w-full h-auto bg-neutral-100 rounded-2xl p-3 flex flex-col  hover:opacity-100 transition-opacity hover:shadow-lg  transition-all duration-300">
                      <div class="h-auto bg-white rounded-lg mb-3 p-2  transition-colors duration-300">
                        <div class="text-black text-base font-semibold font-['Lexend']  transition-colors duration-300">
                          Customers
                        </div>
                        <p class="text-stone-500 text-xs font-normal font-['Lexend']">
                          Ibu Rumah Tangga
                        </p>
                      </div>
                      <div class="h-auto bg-white rounded-lg p-4  transition-colors duration-300">
                        <p class="text-black text-base font-normal font-['Lexend']  transition-colors duration-300">
                          Sekarang saya bisa menghemat pengeluaran saya kalau kirim barang kecil.
                        </p>
                      </div>
                    </div>
                    <!-- Testimonial 1 -->
                    <div
                      class="w-full h-auto bg-neutral-100 rounded-2xl p-3 flex flex-col hover:opacity-100 transition-opacity hover:shadow-lg  transition-all duration-300">
                      <div class="h-auto bg-white rounded-lg mb-3 p-2  transition-colors duration-300">
                        <div class="text-black text-base font-semibold font-['Lexend']  transition-colors duration-300">
                          Customers
                        </div>
                        <p class="text-stone-500 text-xs font-normal font-['Lexend']">
                          Olshop
                        </p>
                      </div>
                      <div class="h-auto bg-white rounded-lg p-4  transition-colors duration-300">
                        <p class="text-black text-base font-normal font-['Lexend']  transition-colors duration-300">
                          sebelum ada Jastip Habibi, saya selalu rugi kalau kirim barang kecil. Sekarang bisa hemat!
                        </p>
                      </div>
                    </div>
                    <!-- Testimonial 1 -->
                    <div
                      class="w-full h-auto bg-neutral-100 rounded-2xl p-3 flex flex-col  hover:opacity-100 transition-opacity hover:shadow-lg  transition-all duration-300">
                      <div class="h-auto bg-white rounded-lg mb-3 p-2 transition-colors duration-300">
                        <div class="text-black text-base font-semibold font-['Lexend']  transition-colors duration-300">
                          Customer
                        </div>
                        <p class="text-stone-500 text-xs font-normal font-['Lexend']">
                          Mahasiswa
                        </p>
                      </div>
                      <div class="h-auto bg-white rounded-lg p-4  transition-colors duration-300">
                        <p class="text-black text-base font-normal font-['Lexend']  transition-colors duration-300">
                          Saya sering kirim barang dari jawa, Jastip Habibi bikin saya bisa kirim barang kecil
                          tanpa rugi.
                        </p>
                      </div>
                    </div>
                @endif
          </div>
        </section>
@endsection
@push('scripts')
<script>
     function semuaulasan() {
        document.getElementById('popupModal').classList.remove('hidden');
      }
      function closePopup() {
        document.getElementById('popupModal').classList.add('hidden');
      }
    function togglePopup() {
      document.getElementById("popup-ulasan").classList.toggle("hidden");
    }
     const stars = document.querySelectorAll("#rating-stars i");
    const ratingValue = document.getElementById("rating-value");

    stars.forEach(star => {
      star.addEventListener("click", () => {
        const rating = star.getAttribute("data-value");
        ratingValue.value = rating;
        stars.forEach(s => {
          s.classList.toggle("text-yellow-400", s.getAttribute("data-value") <= rating);
          s.classList.toggle("text-gray-300", s.getAttribute("data-value") > rating);
        });
      });
    });
    let pricePerGram = 100;
    let pricePerKilogram = 100;

    function selectType(type) {
      // Reset semua tab
      document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('bg-white', 'rounded-full', 'p-4');
      });

      // Aktifkan tab yang dipilih
      const selectedTab = document.getElementById('tab-' + type);
      selectedTab.classList.add('bg-white', 'rounded-full', 'p-4');

      // Update teks harga
      const pricingText = document.getElementById('pricingText');
      const pricingCalculate = document.getElementById('pricingCalculate');
      switch (type) {
        case 'express':
          pricePerKilogram = 110000;
          pricingText.textContent = 'Rp 110.000 /Kilogram | Rp 110 /Gram';
          pricingCalculate.textContent = 'gram x Rp 110';
          pricePerGram = 110;
          break;
        case 'reguler':
          pricePerKilogram = 85000;
          pricingText.textContent = 'Rp 85.000 /Kilogram | Rp 85 /Gram';
          pricingCalculate.textContent = 'gram x Rp 85';
          pricePerGram = 85;
          break;
        case 'laut':
          pricePerKilogram = 14000;
          pricingText.textContent = 'Rp 14.000 /Kilogram | Rp 14 /Gram';
          pricingCalculate.textContent = 'gram x Rp 14';
          pricePerGram = 14;
          break;
      }

      // Hitung ulang total
      calculateTotal();
    }

    function calculateTotal() {
      const weight = parseFloat(document.getElementById('weightInput').value);
      const totalPriceEl = document.getElementById('totalPrice');

      if (isNaN(weight) || weight <= 0) {
        totalPriceEl.textContent = 'Rp 0';
        return;
      }

      const total = weight * pricePerGram;
      totalPriceEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    }
    window.addEventListener('DOMContentLoaded', () => {
      selectType('express');
    });
    
    
</script>
@endpush
   