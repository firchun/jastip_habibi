@extends('layouts.home')
@section('main')
            <!-- Popup Informasi Upload -->
            <div id="infoPopup"
                class="fixed inset-0 flex items-center justify-center bg-black/30 backdrop-blur-xs z-50 hidden">
                <div class="bg-gray-100 p-6 rounded-2xl relative text-sm max-w-lg shadow-lg w-[90%]">

                    <div class="flex gap-3 mb-4">

                        <div>
                            <p class="mb-2">
                               <!--<img src="/img/iklan.jpg" alt="Iklan" >-->
                               <!-- <br>-->
                                <strong class="text-red-700">Upload bukti transfer melalui link ini untuk mendapat 5 poin per paket. Kumpulkan poin sebanyak-banyaknya untuk mendapat reward dari kami!</strong>
                            </p>
                        </div>
                    </div>
                    <div class="text-center">
                        <button onclick="closePopup()"
                            class="px-4 py-2 mt-2 hover:bg-red-800 text-white bg-red-600 transition rounded-2xl border-3 w-full">
                            X Tutup
                        </button>
                    </div>

                </div>
            </div>

            <!-- kontent -->
            <div class="max-w-xl mx-auto space-y-4">

                <!-- Tombol -->
               <button
                    class="w-full max-w-full px-4 py-2 border bg-white rounded-full border-sky-900 cursor-pointer text-left"
                    onclick="searchResi()"
                    type="button"
                >
                    Masukkan Nomor Resi
                </button>
               <!-- Container tombol -->
                <div class="flex items-center gap-2 mb-4 w-full">
                  <!-- Tombol utama (80%) -->
                  <div class="w-[80%]">
                    <button onclick="toggleModalLainnya()"
                      class="w-full bg-blue-600 text-white px-4 py-3 rounded-2xl hover:bg-blue-700 transition flex items-center justify-center">
                      <i class="fas fa-box mr-2"></i> Lihat Paket anda yang lain
                    </button>
                  </div>
                
                  <!-- Tombol icon kecil (20%) -->
                  <div class="w-[20%]">
                    <button class="w-full h-full flex bg-purple-600 text-white px-4 py-3 rounded-2xl hover:bg-purple-700 transition flex items-center justify-center"
                      onclick="document.getElementById('popupInfo').classList.remove('hidden')">
                      <i class="fas fa-bars "></i>
                    </button>
                  </div>
                </div>
                <!--
                 @php
                    $isLive = false; 
                @endphp
                
                @if($isLive)
                    <a href="https://www.instagram.com/firman.id_25/live/17896784514227728?igsh=MXY4b3MxeHVpenpxNQ==" target="_blank"
                       class="inline-flex justify-center w-full items-center px-4 py-4 text-sm font-medium text-white bg-red-500 border rounded-2xl hover:bg-yellow-600 hover:text-white transition-colors duration-300">
                       <i class="fa-brands fa-instagram px-3"></i> Lihat Live Antrian
                    </a>
                @else
                    <a href="#"
                       class="inline-flex justify-center w-full items-center px-4 py-4 text-sm font-medium text-white bg-gray-400 border rounded-2xl cursor-not-allowed opacity-60 pointer-events-none">
                       Live antrian telah berhenti
                    </a>
                @endif -->
                <div id="delayWarningCard" class="hidden bg-red-50 border-2 border-red-400 text-red-800 p-4 rounded-2xl shadow-md mb-4">
                    <div class="flex items-start space-x-3">
                        <!-- Ikon Peringatan -->
                        <div class="text-3xl flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        
                        <!-- Konten Peringatan -->
                        <div class="flex-1">
                            <h3 class="font-bold text-lg mb-1">Pemberitahuan Keterlambatan</h3>
                            <p class="text-sm leading-relaxed">
                                Mohon maaf, paket Anda mengalami <span class="font-semibold">kendala dan keterlambatan</span> dalam pengiriman. 
                                Tim kami sedang berupaya menyelesaikan masalah ini. Terima kasih atas kesabaran Anda.<br>
                                Untuk informasi lebih lanjut bisa menghubungi :  <a href="https://wa.me/6282238679940" class="text-bold text-lg text-blue-600">+62 822-3867-9940</a>
                            </p>
                           
                        </div>
                    </div>
                </div>
                <div id="sampaiWarningCard" class="hidden bg-blue-50 border-2 border-blue-400 text-blue-800 p-4 rounded-2xl shadow-md mb-4">
                        <div class="flex items-start space-x-3">
                            <div class="flex-1">
                                <h3 class="font-bold text-lg mb-1">Paket Sudah Sampai!!!</h3>
                                <p class="text-sm leading-relaxed">
                                    Paket anda telah sampai pada kota tujuan, harap segera mengambil paket anda.<br>
                                    Waktu pengambilan : <br><b class="p-1 rounded bg-blue-700 text-white my-3">senin - jumat pukul 08.00-16.00, sabtu pukul 09.00-16.00</b><br>
                                    Terima kasih atas kesabaran Anda.<br>
                                    Informasi bisa menghubungi :  <a href="https://wa.me/6282238679940" class="text-bold text-lg text-blue-600">+62 822-3867-9940</a>
                                </p>
                               
                            </div>
                        </div>
                   
                    
                </div>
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
                    $message = '';
                @endphp
                
                @switch($today)
                    @case('Sunday')
                        @php $message = 'Hari ini kantor tutup, bisa di cek hari Senin jam 08.00 dikantor jastip habibi tercintah'; @endphp
                        @break
                
                    @case('Monday')
                    @case('Tuesday')
                    @case('Wednesday')
                    @case('Thursday')
                        @if($hour < 8)
                            @php $message = 'Kantor masih tutup yah, buka jam 08.00'; @endphp
                        @elseif($hour >= 17)
                            @php $message = 'Kantor sudah tutup yah, bisa cek besok '.$tomorrowIndo.' jam 08.00 dikantor jastip habibi tercintah'; @endphp
                        @endif
                        @break
                
                    @case('Friday')
                        @if($hour < 8)
                            @php $message = 'Kantor masih tutup yah, buka jam 08.00'; @endphp
                        @elseif($hour >= 17)
                            @php $message = 'Kantor sudah tutup yah, bisa cek besok '.$tomorrowIndo.' jam 09.00 dikantor jastip habibi tercintah'; @endphp
                        @endif
                        @break
                
                    @case('Saturday')
                        @if($hour < 9)
                            @php $message = 'Kantor belum buka yah, buka jam 09.00'; @endphp
                        @elseif($hour >= 17)
                            @php $message = 'Kantor sudah tutup yah, bisa di cek di hari Senin jam 08.00 dikantor jastip habibi tercintah'; @endphp
                        @endif
                        @break
                @endswitch
                
                @if($message !== '')
                    <div class="bg-red-50 border-2 border-red-400 text-red-800 p-4 rounded-2xl shadow-md mb-4">
                        <h3 class="font-bold text-lg mb-1">Sekarang jam {{ date('H:i') }} jadi {{ $message }}</h3>
                    </div>
                @endif
                @if(App\Models\Rating::where('user_id',$order->customer_id)->count() == 0)
                <button type="button" onclick="togglePopup()"
                    class="inline-flex justify-center w-full items-center px-4 py-2 text-sm font-medium text-yellow-600 bg-white border border-yellow-600 rounded-full hover:bg-yellow-600 hover:text-white transition-colors duration-300">
                    <i class="fas fa-star mr-2"></i>Anda Belum Memberi Ulasan
                </button>
                <!-- Popup ulasan -->
                <div id="popup-ulasan" class="fixed inset-0 backdrop-blur flex items-center justify-center hidden z-50">
                  <div class="bg-white rounded-2xl shadow-lg p-6 w-full max-w-lg relative">
                    <!-- Tombol Tutup -->
                    <button onclick="togglePopup()"
                      class="absolute top-2 right-3 text-gray-500 hover:text-red-500 text-2xl">&times;</button>
    
                    <h2 class="text-xl font-bold text-sky-900 mb-4 text-center">Tulis Ulasan Anda</h2>
    
                   <form action="{{ route('rating.store') }}" method="POST">
                        @csrf
                    <input type="hidden" name="customer_id" value="{{$order->customer_id}}">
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
                        <input type="text" name="nama" class="w-full border border-gray-300 rounded-2xl px-3 py-2" value="{{$order->customer->name}}" required>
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
                @endif
                <!-- Modal popup -->
                <div id="popupInfo" class="fixed inset-0 backdrop-blur-sm flex items-center justify-center bg-black/10 z-50 hidden ">
                  <div class="bg-white rounded-2xl shadow-lg max-w-md w-full p-6 mx-3">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-4">
                      <h2 class="text-lg font-semibold">Fitur Tambahan</h2>
                      <button onclick="document.getElementById('popupInfo').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                      </button>
                    </div>
                
                    <!-- 4 Tool Options -->
                    <div class="grid grid-cols-2 gap-4">
                      <div onclick="openPopup('popupPisah')" class="flex flex-col items-center bg-gray-100 p-4 rounded-lg hover:bg-gray-200 cursor-pointer transition">
                        <i class="fas fa-object-ungroup text-blue-600 text-2xl mb-2"></i>
                        <span class="text-sm text-center font-medium text-gray-700">Pisahkan Paket</span>
                      </div>
                      <div onclick="openPopup('popupKurir')" class="flex flex-col items-center bg-gray-100 p-4 rounded-lg hover:bg-gray-200 cursor-pointer transition">
                        <i class="fas fa-motorcycle text-green-600 text-2xl mb-2"></i>
                        <span class="text-sm text-center font-medium text-gray-700">Kurirkan Paket</span>
                      </div>
                      <div onclick="openPopup('popupPedalaman')" class="flex flex-col items-center bg-gray-100 p-4 rounded-lg hover:bg-gray-200 cursor-pointer transition">
                        <i class="fas fa-route text-yellow-600 text-2xl mb-2"></i>
                        <span class="text-sm text-center font-medium text-gray-700">Pengiriman Luar Kota</span>
                      </div>
                      <!--<div onclick="openPopup('popupRating')" class="flex flex-col items-center bg-gray-100 p-4 rounded-lg hover:bg-gray-200 cursor-pointer transition">-->
                      <!--  <i class="fas fa-star text-yellow-500 text-2xl mb-2"></i>-->
                      <!--  <span class="text-sm text-center font-medium text-gray-700">Rating & Ulasan</span>-->
                      <!--</div>-->
                    </div>
                                    <!-- Tombol Tutup -->
                    <div class="mt-6 ">
                      <button onclick="document.getElementById('popupInfo').classList.add('hidden')" class="w-full border border-red-600 text-red-600 px-4 py-2 rounded-2xl hover:text-white hover:bg-red-700">
                        Tutup
                      </button>
                    </div>
                  </div>
                </div>
               
                <!-- Popup Pisahkan Paket -->
                <div id="popupPisah" class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center z-50 hidden">
                  <div class="bg-white p-6 rounded-xl max-w-lg w-full mx-4">
                    <h3 class="text-lg font-semibold mb-2">Pisahkan Paket</h3>
                    <p class="mb-4 text-sm text-gray-600">Pisahkan paket anda dalam 1 bundel/karung agar mudah saat pengambilan.</p>
                    <div class="grid grid-cols-2 gap-4 mt-2 overflow-y-auto max-h-[50vh] pr-2">
                         @if($sampai->isEmpty())
                            <div class="col-span-2 border-2 border-gray-300 rounded-2xl p-4 text-center text-gray-500">
                              Tidak ada paket tersedia
                            </div>
                         @endif
                      @foreach ($sampai as $sampai_item)
                        <div 
                              class="bg-white border border-green-500 p-4 rounded-xl shadow-sm hover:bg-green-50 cursor-pointer"
                              onclick="toggleSelect(this)"
                              data-resi="{{ $sampai_item->no_resi }}"
                              data-harga="{{ number_format($sampai_item->total_fee, 0, ',', '.') }}"
                              data-via="{{ $sampai_item->transportation_type == 1 ? 'udara' : 'laut' }}"
                            >
                          <div class="text-[10px] md:text-sm font-bold text-blue-600">
                            {{ $sampai_item->no_resi }}
                          </div>
                          <p class="text-[10px] md:text-sm text-gray-700 mt-1">
                            Tanggal: 
                            <span class="text-red-500">{{ $sampai_item->date }}</span> |
                            Via {{ $sampai_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
                          </p>
                          <p class="text-[10px] md:text-sm mt-1">
                            Total harga: 
                            <span class="text-red-500">Rp {{ number_format($sampai_item->total_fee, 0, ',', '.') }}</span>
                          </p>
                        </div>
                      @endforeach
                     </div>
                     @if(!$sampai->isEmpty())
                        <button onclick="sendWhatsApp()" class="w-full mt-6 bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700">Ajukan</button>
                      @endif
                    <button onclick="closePopupAndBackToMain('popupPisah')" class="w-full mt-3 bg-red-600 text-white py-2 rounded-lg hover:bg-red-700">Tutup</button>
                  </div>
                </div>
                
                <!-- Popup Kurirkan Paket -->
                <div id="popupKurir" class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center z-50 hidden">
                  <div class="bg-white p-6 rounded-xl max-w-lg w-full mx-4">
                    <h3 class="text-lg font-semibold mb-2">Kurirkan Paket</h3>
                    <p class="mb-4 text-sm text-gray-600">Pilih paket yang ingin dikirim via kurir mitra,biaya pengantaran sesuai kurir.</p>
                    <div class="grid grid-cols-2 gap-4 mt-2 overflow-y-auto max-h-[50vh] pr-2">
                        @if($sampai->isEmpty())
                            <div class="col-span-2 border-2 border-gray-300 rounded-2xl p-4 text-center text-gray-500">
                              Tidak ada paket tersedia
                            </div>
                         @endif
                      @foreach ($sampai as $sampai_item)
                        <div 
                              class="bg-white border border-green-500 p-4 rounded-xl shadow-sm hover:bg-green-50 cursor-pointer"
                              onclick="togglePaketKurirSelect(this)"
                              data-resi="{{ $sampai_item->no_resi }}"
                              data-harga="{{ number_format($sampai_item->total_fee, 0, ',', '.') }}"
                              data-via="{{ $sampai_item->transportation_type == 1 ? 'udara' : 'laut' }}"
                            >
                          <div class="text-[10px] md:text-sm font-bold text-blue-600">
                            {{ $sampai_item->no_resi }}
                          </div>
                          <p class="text-[10px] md:text-sm text-gray-700 mt-1">
                            Tanggal: 
                            <span class="text-red-500">{{ $sampai_item->date }}</span> |
                            Via {{ $sampai_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
                          </p>
                          <p class="text-[10px] md:text-sm mt-1">
                            Total harga: 
                            <span class="text-red-500">Rp {{ number_format($sampai_item->total_fee, 0, ',', '.') }}</span>
                          </p>
                        </div>
                      @endforeach
                    </div>
                    @if(!$sampai->isEmpty())
                    <div class="mt-4">
                        <label class="block text-sm font-semibold mb-2">Pilih Kurir:</label>
                        <select id="selectedKurir" class="w-full border border-gray-300 rounded-lg p-2">
                          <option value="" disabled selected>-- Pilih Kurir --</option>
                          <!--<option value="+6285242579823|Ahmad">Kurir Ahmad</option>-->
                          <option value="+6281391648714|Hamid">Kurir Hamid</option>
                        </select>
                      </div>
                       <button onclick="sendKurirWhatsApp()" class="w-full mt-6 bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700">Ajukan</button>
                     @endif
                    <button onclick="closePopupAndBackToMain('popupKurir')" class="w-full mt-3 bg-red-600 text-white py-2 rounded-lg hover:bg-red-700">
                      Tutup
                    </button>
                
                  </div>
                </div>
                
                <!-- Popup Pedalaman -->
                <div id="popupPedalaman" class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center z-50 hidden">
                  <div class="bg-white p-6 rounded-xl max-w-lg w-full mx-4">
                    <h3 class="text-lg font-semibold mb-2">Pengiriman Luar Kota</h3>
                    <p class="mb-4 text-sm text-gray-600">Pilih paket anda yang akan di kirim ke luar kota, agar kami siapkan dan pisahkan.</p>
                    <div class="grid grid-cols-2 gap-4 mt-2 overflow-y-auto max-h-[50vh] pr-2">
                         @if($sampai->isEmpty())
                            <div class="col-span-2 border-2 border-gray-300 rounded-2xl p-4 text-center text-gray-500">
                              Tidak ada paket tersedia
                            </div>
                         @endif
                      @foreach ($sampai as $sampai_item)
                        <div 
                              class="bg-white border border-green-500 p-4 rounded-xl shadow-sm hover:bg-green-50 cursor-pointer"
                              onclick="togglePedalamanSelect(this)"
                              data-resi="{{ $sampai_item->no_resi }}"
                              data-harga="{{ number_format($sampai_item->total_fee, 0, ',', '.') }}"
                              data-via="{{ $sampai_item->transportation_type == 1 ? 'udara' : 'laut' }}"
                            >
                          <div class="text-[10px] md:text-sm font-bold text-blue-600">
                            {{ $sampai_item->no_resi }}
                          </div>
                          <p class="text-[10px] md:text-sm text-gray-700 mt-1">
                            Tanggal: 
                            <span class="text-red-500">{{ $sampai_item->date }}</span> |
                            Via {{ $sampai_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
                          </p>
                          <p class="text-[10px] md:text-sm mt-1">
                            Total harga: 
                            <span class="text-red-500">Rp {{ number_format($sampai_item->total_fee, 0, ',', '.') }}</span>
                          </p>
                        </div>
                      @endforeach
                    </div>
                    @if(!$sampai->isEmpty())
                        <button onclick="sendPedalamanWhatsApp()" class="w-full mt-6 bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700">Ajukan</button>
                    @endif
                    <button onclick="closePopupAndBackToMain('popupPedalaman')" class="w-full mt-3 bg-red-600 text-white py-2 rounded-lg hover:bg-red-700">Tutup</button>
                  </div>
                </div>
                
                <!-- Popup Rating -->
                <div id="popupRating" class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center z-50 hidden">
                  <div class="bg-white p-6 rounded-xl max-w-sm w-full mx-4">
                    <h3 class="text-lg font-semibold mb-2">Rating & Ulasan</h3>
                    <p class="mb-4 text-sm text-gray-600">Berikan penilaian & masukan.</p>
                    <button onclick="closePopupAndBackToMain('popupRating')" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700">Tutup</button>
                  </div>
                </div>

                @if ($belum_bayar->count() != 0)
                    <!-- Tombol untuk memunculkan modal -->
                    <button class="bg-green-600 text-white px-4 py-3 rounded-2xl hover:bg-green-700 w-full  transition" onclick="openModal()"><i class="fas fa-money-bill"></i> Konfirmasi bukti pembayaran</button>
                

                    <!-- Modal -->
                        <div id="konfirmasiModal" class="fixed inset-0 z-50 hidden items-center justify-center backdrop-blur">
                          <div class="bg-white w-full max-w-xl mx-auto rounded-2xl shadow-lg p-6 max-h-full overflow-hidden mx-3 my-2 flex flex-col">
                        
                            <!-- Header -->
                            <div class="flex justify-between items-center pb-3">
                              <h2 class="text-xl font-semibold text-purple-700">
                                <i class="fas fa-money-bill"></i> Konfirmasi Pembayaran
                              </h2>
                              <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-2xl bg-gray-300 hover:bg-gray-400">
                                Batal
                              </button>
                            </div>
                        
                            <!-- Form -->
                            <form id="formPembayaran" enctype="multipart/form-data" class="flex flex-col flex-grow">
                              <input type="hidden" name="customer_id" value="{{ $order->customer_id }}">
                        
                              <div class="my-2">
                                <label for="foto_bukti" class="block font-semibold mb-1">Foto Bukti Pembayaran</label>
                                <input type="file" name="foto_bukti" id="foto_bukti" class="w-full border rounded-2xl px-3 py-2" />
                              </div>
                        
                              <div class="my-4">
                                <label for="bank" class="block font-semibold mb-1">Bank yang Digunakan</label>
                                <select name="bank" id="bank" class="w-full border rounded-2xl px-3 py-2">
                                  <option value="">Pilih Bank</option>
                                  <option value="1" selected>BRI</option>
                                  <option value="2">Mandiri</option>
                                  <option value="3">BCA</option>
                                  <option value="4">BNI</option>
                                </select>
                              </div>
                        
                              <hr class="my-4">
                              <h4 class="font-semibold text-lg mb-3">Pilih Paket Anda yang Akan Dikonfirmasi</h4>
                        
                              <!-- Scrollable daftar paket -->
                              <div class="grid grid-cols-2 gap-4 overflow-y-auto pr-2 flex-grow max-h-[40vh]" >
                                @foreach ($belum_bayar as $item)
                                  <label class="border border-black rounded-2xl p-4 flex items-start gap-2 cursor-pointer">
                                    <input type="checkbox" name="order_id[]" value="{{ $item->id }}"
                                      class="w-5 h-5 mt-1 text-green-600 border-gray-300 rounded focus:ring-green-500" />
                                    <div>
                                      <span class="text-[10px] md:text-sm font-bold">{{ $item->no_resi }}</span>
                                      <p class="text-[10px] md:text-sm text-gray-700">
                                        Tanggal: <span class="text-red-500">{{ $item->date }}</span><br>
                                        Via: {{ $item->transportation_type == 1 ? 'Udara' : 'Laut' }}<br>
                                        Total harga: Rp <span class="text-red-500">{{ number_format($item->total_fee, 0, ',', '.') }}</span>
                                      </p>
                                    </div>
                                  </label>
                                @endforeach
                              </div>
                        
                              <!-- Tombol di bawah tetap -->
                              <div class="flex justify-center mt-6 space-x-2">
                                <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-2xl bg-gray-300 hover:bg-gray-400">Batal</button>
                                <button type="button" id="btnKonfirmasi" class="px-4 py-2 rounded-2xl bg-purple-600 text-white flex items-center gap-2">
                                  <div class="spinner-border spinner-border-sm add-save-loading hidden" role="status">
                                    <span class="sr-only">Loading...</span>
                                  </div>
                                  Konfirmasi
                                </button>
                              </div>
                            </form>
                          </div>
                        </div>
                  @endif
                <!-- Kartu Poin -->
                <div class="bg-orange-400 text-white p-4 rounded-2xl shadow-md flex items-center space-x-4">
                   
                    <!-- Ikon Bintang -->
                    <div class="text-5xl">
                        <i class="fas fa-star"></i>
                    </div>

                    <!-- Info Point -->
                    <div>
                        <p class="text-4xl font-bold leading-tight">{{$point}} <span class="text-xl font-normal">Point</span>
                        </p>
                        <p class="text-xs">Yuk kumpulkan point sebanyak-banyaknya dan dapatkan hadiah menarik!!</p>
                    </div>
                </div>
                <!-- Invoice -->
                <div id="invoiceCard" class="hidden border rounded-2xl overflow-hidden shadow bg-white">
                    <div class="divide-y text-sm" id="invoiceContent">
                        <!-- Data akan diisi lewat JavaScript -->
                    </div>
                </div>
               <div class=" bg-white p-6 rounded-2xl border transform scale-[0.96] sm:scale-90 md:scale-100">
                    <div id="status-icons" class="flex items-center mx-2 justify-center space-x-4 scale-[0.7] sm:scale-100">
                        
                    </div>
               </div>
              
                <div class="space-y-3 mb-[100px]">
                    <h2 class="text-center text-xl font-semibold mb-4">Status Pengiriman</h2>
                     @foreach ($data as $row)
                        <!-- Tracking Item 1 -->
                        <div class="flex items-start gap-4 relative">
                            <!-- Icon Marker + Dotted Line -->
                            <div class="flex flex-col items-center text-4xl text-black mt-1">
                                <i class="fas fa-map-marker-alt"></i>
                                <!-- Garis Titik-Titik -->
                                <div class="h-16 w-px mt-1 border-l-2 border-dotted border-black"></div>
                            </div>
    
                            <!-- Card -->
                            <div class="bg-white border border-black shadow-md rounded-2xl p-4 w-full">
                                <p class="text-sm text-gray-600">Status Pengiriman:</p>
                              
                                    <span class="text-sm md:text-lg font-semibold text-black">
                                     {{$row->status_name}}<br>   
                                    </span>
                                    <div class="text-[11px] md:text-sm bg-gray-200 p-2 rounded-lg">
                                        {{$row->description}}
                                    </div>
                                   <div id="status-wrapper"></div>
                                <p class="text-[11px] md:text-sm text-gray-500 mt-1">Petugas: <strong>{{$row->name}}</strong> | {{ \Carbon\Carbon::parse($row->date)->translatedFormat('d F Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>


            </div>
            <!-- Popup -->
            <div id="popup-resi" class="fixed inset-0 backdrop-blur flex items-center justify-center hidden">
                <div class="bg-white rounded-2xl p-6 w-full max-w-lg shadow-lg relative mx-2">

                   

                    <!-- Judul -->
                    <h2 class="text-xl font-semibold mb-4 text-purple-700">Cari Resi</h2>

                    <!-- Form -->
                    <form>
                        <div class="mb-4">
                            <input type="text" id="resi" name="resi"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-2xl shadow-sm focus:ring-purple-500 focus:border-purple-500"
                                placeholder="Masukkan nomor resi">
                        </div>
                        <button type="submit"
                            class="w-full bg-purple-600 text-white px-4 py-2 rounded-2xl hover:bg-purple-700 transition">
                            Cari
                        </button>
                    </form>
                         <!-- Tombol Tutup -->
                        <button onclick="toggleSearchResi()" 
                            class="w-full border border-red-600 text-red-600 px-4 py-2 rounded-2xl hover:text-white hover:bg-red-700 mt-3 transition">
                                Close
                        </button>
                </div>
            </div>
            <!-- Popup -->
            <div id="popup-lainnya" class="fixed inset-0 z-50 backdrop-blur flex items-center justify-center hidden bg-black/20">
                <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-6  max-h-[90vh] mx-3">

                    <!-- Tombol Tutup -->
                     <button onclick="toggleModalLainnya()"
                                            class="w-full border border-red-600 text-red-600 px-4 py-2 rounded-2xl hover:text-white hover:bg-red-700 mb-3 transition">
                                           Close
                    </button>
                    
                    @if ($pengiriman->count() != 0)
                        <div x-data="{ openPengiriman: false }" class="mt-4">
                            <h3 @click="openPengiriman = !openPengiriman" class="cursor-pointer text-lg font-semibold text-orange-600 text-center flex items-center justify-center gap-2">
                                Paket dalam pengiriman 
                                <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $pengiriman->count() }}</span>
                                <svg x-show="!openPengiriman" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 20 20" fill="currentColor"><path d="M10 3a1 1 0 01.894.553l5 10A1 1 0 0115 15H5a1 1 0 01-.894-1.447l5-10A1 1 0 0110 3z"/></svg>
                                <svg x-show="openPengiriman" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 20 20" fill="currentColor"><path d="M10 17a1 1 0 01-.894-.553l-5-10A1 1 0 015 5h10a1 1 0 01.894 1.447l-5 10A1 1 0 0110 17z"/></svg>
                            </h3>
                    
                            <div x-show="openPengiriman" x-transition class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-2 gap-4 mt-2 overflow-y-auto max-h-[50vh] pr-2">
                                @foreach ($pengiriman as $pengiriman_item)
                                    <div class="bg-white border border-orange-400 p-4 rounded-xl shadow-sm">
                                        <a href="{{ url('/paket', $pengiriman_item->no_resi) }}"
                                           class="text-[10px] md:text-sm font-bold text-blue-600 hover:underline">{{ $pengiriman_item->no_resi }}</a>
                                        <p class="text-[10px] md:text-sm text-gray-700 mt-1">
                                            Tanggal: 
                                            <span class="text-red-500">{{ $pengiriman_item->date }}</span> |
                                            Via {{ $pengiriman_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
                                        </p>
                                        <p class="text-[10px] md:text-sm mt-1">
                                            Total harga: 
                                            <span class="text-red-500">Rp {{ number_format($pengiriman_item->total_fee, 0, ',', '.') }}</span>
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    @if ($sampai->count() != 0)
                        <div x-data="{ openSampai: false }" class="mt-6">
                            <h3 @click="openSampai = !openSampai" class="cursor-pointer text-lg  justify-center font-semibold text-green-600 flex items-center gap-2">
                                Paket siap diambil 
                                <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $sampai->count() }}</span>
                                <svg x-show="!openSampai" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 20 20" fill="currentColor"><path d="M10 3a1 1 0 01.894.553l5 10A1 1 0 0115 15H5a1 1 0 01-.894-1.447l5-10A1 1 0 0110 3z"/></svg>
                                <svg x-show="openSampai" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 20 20" fill="currentColor"><path d="M10 17a1 1 0 01-.894-.553l-5-10A1 1 0 015 5h10a1 1 0 01.894 1.447l-5 10A1 1 0 0110 17z"/></svg>
                            </h3>
                    
                            <div x-show="openSampai" x-transition class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-2 gap-4 mt-2 overflow-y-auto max-h-[50vh] pr-2">
                                @foreach ($sampai as $sampai_item)
                                    <div class="bg-white border border-green-500 p-4 rounded-xl shadow-sm">
                                        <a href="{{ url('/paket', $sampai_item->no_resi) }}"
                                           class="text-[10px] md:text-sm font-bold text-blue-600 hover:underline">{{ $sampai_item->no_resi }}</a>
                                        <p class="text-[10px] md:text-sm text-gray-700 mt-1">
                                            Tanggal: 
                                            <span class="text-red-500">{{ $sampai_item->date }}</span> |
                                            Via {{ $sampai_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
                                        </p>
                                        <p class="text-[10px] md:text-sm mt-1">
                                            Total harga: 
                                            <span class="text-red-500">Rp {{ number_format($sampai_item->total_fee, 0, ',', '.') }}</span>
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
@endsection
@push('scripts')
<script>
  const selectedPaketKurir = [];

  function togglePaketKurirSelect(element) {
    const resi = element.dataset.resi;
    const harga = element.dataset.harga;
    const via = element.dataset.via;

    const index = selectedPaketKurir.findIndex(p => p.resi === resi);

    if (index > -1) {
      selectedPaketKurir.splice(index, 1);
      element.classList.remove('ring-2', 'ring-green-400');
    } else {
      selectedPaketKurir.push({ resi, harga, via });
      element.classList.add('ring-2', 'ring-green-400');
    }
  }

  function sendKurirWhatsApp() {
    const selectEl = document.getElementById('selectedKurir');
    const value = selectEl.value;

    if (!value || selectedPaketKurir.length === 0) {
      alert('Silakan pilih kurir dan setidaknya satu paket.');
      return;
    }

    const [nomor, kurirName] = value.split('|');
    const namaPelanggan = @json($order->customer->name ?? 'Pelanggan');

    let message = `Pak ${kurirName}, Tolong kurirkan paket saya\nNama : ${namaPelanggan}\n`;

    selectedPaketKurir.forEach(p => {
      message += `\nResi: ${p.resi}\nHarga: Rp ${p.harga}\nVia ${p.via}\nLink: https://jastiphabibi/paket/${p.resi}\n------------------------------`;
    });

    message += `\n\nKe Alamat : \n\n\n\n------------------------------\nPesan ini di generate langsung oleh Web Jastip Habibi,dan ${namaPelanggan} merupakan pelanggan jastip habibi`;

    const encoded = encodeURIComponent(message);
    window.open(`https://wa.me/${nomor}?text=${encoded}`, '_blank');
  }
</script>
<script>
  const selectedPedalaman = [];

  function togglePedalamanSelect(element) {
    const resi = element.dataset.resi;
    const harga = element.dataset.harga;
    const via = element.dataset.via;

    const index = selectedPedalaman.findIndex(p => p.resi === resi);

    if (index > -1) {
      selectedPedalaman.splice(index, 1);
      element.classList.remove('ring-2', 'ring-green-400');
    } else {
      selectedPedalaman.push({ resi, harga, via });
      element.classList.add('ring-2', 'ring-green-400');
    }
  }

  function sendPedalamanWhatsApp() {
    if (selectedPedalaman.length === 0) {
      alert('Silakan pilih minimal satu paket terlebih dahulu.');
      return;
    }

    const nama = @json($order->customer->name ?? 'Pelanggan'); // Ganti jika nama pelanggan ada di tempat lain

    let message = `Tolong siapkan paket saya untuk dikirim luar kota\nNama: ${nama}\n\n`;

    selectedPedalaman.forEach(p => {
      message += `Resi: ${p.resi}\nHarga: Rp ${p.harga}\nVia ${p.via}\nLink: https://jastiphabibi/paket/${p.resi}\n------------------------------\n`;
    });

    message += `Terimakasih`;

    const encodedMessage = encodeURIComponent(message);
    const phone = '6282238679940';
    const url = `https://wa.me/${phone}?text=${encodedMessage}`;

    window.open(url, '_blank');
  }
</script>
<script>
  const selectedPaket = [];

  function toggleSelect(element) {
    const resi = element.dataset.resi;
    const harga = element.dataset.harga;
    const via = element.dataset.via;

    const index = selectedPaket.findIndex(p => p.resi === resi);

    if (index > -1) {
      selectedPaket.splice(index, 1);
      element.classList.remove('ring-2', 'ring-green-400');
    } else {
      selectedPaket.push({ resi, harga, via });
      element.classList.add('ring-2', 'ring-green-400');
    }
  }

  function sendWhatsApp() {
    if (selectedPaket.length === 0) {
      alert('Silakan pilih minimal satu paket terlebih dahulu.');
      return;
    }

    const nama = @json($order->customer->name ?? 'Pelanggan'); // pastikan variabel ini tersedia
    let message = `Tolong untuk pisahkan paket\nNama: ${nama}\n\n`;

    selectedPaket.forEach(p => {
      message += `Resi: ${p.resi}\nHarga: Rp ${p.harga}\nVia ${p.via}\nLink: https://jastiphabibi/paket/${p.resi}\n------------------------------\n`;
    });

    message += `Terimakasih`;

    const encodedMessage = encodeURIComponent(message);
    const phone = '6282238679940';
    const url = `https://wa.me/${phone}?text=${encodedMessage}`;

    window.open(url, '_blank');
  }
</script>
            <script>
              function openPopup(id) {
                // Sembunyikan semua popup
                const popups = ['popupInfo', 'popupPisah', 'popupKurir', 'popupPedalaman', 'popupRating'];
                popups.forEach(p => document.getElementById(p).classList.add('hidden'));
            
                // Tampilkan popup yang diminta
                document.getElementById(id).classList.remove('hidden');
              }
            
              function closePopupAndBackToMain(id) {
                  // Tutup popup fitur
                  const popup = document.getElementById(id);
                  if (popup) {
                    popup.classList.add('hidden');
                  }
                
                  // Tampilkan kembali popup utama
                  if (id !== 'popupInfo') {
                    document.getElementById('popupInfo').classList.remove('hidden');
                  }
                }
              
            </script>
            <script>
            
            //     window.addEventListener('load', function () {
            //     document.getElementById('infoPopup').classList.remove('hidden');
            // });
    
            function closePopup() {
                document.getElementById('infoPopup').classList.add('hidden');
            }
            @if ($belum_bayar->count() != 0)
            window.addEventListener("DOMContentLoaded", () => {
                const chance = Math.random(); // angka acak antara 0 dan 1
                const popup = document.getElementById("infoPopup");
            
                // Misalnya: tampilkan hanya jika angka acak < 0.3 (30% kemungkinan)
                if (chance < 0.3) {
                  popup.classList.remove("hidden");
                }
              });
             @endif
            function searchResi() {
                document.getElementById("popup-resi").classList.remove("hidden");
            }
    
            function toggleSearchResi() {
                document.getElementById("popup-resi").classList.toggle("hidden");
            }
            function toggleModalLainnya() {
                document.getElementById("popup-lainnya").classList.toggle("hidden");
            }
              function openModal() {
                document.getElementById('konfirmasiModal').classList.remove('hidden');
                document.getElementById('konfirmasiModal').classList.add('flex');
            }
            function closeModal() {
                document.getElementById('konfirmasiModal').classList.remove('flex');
                document.getElementById('konfirmasiModal').classList.add('hidden');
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
        </script>
        <script>
            function getStatusIcon(id) {
                switch (id) {
                    case 1: // Input
                        return `<i class="fas fa-box"></i>`;
                    case 2: // Pengemasan
                        return `<i class="fas fa-truck-loading"></i>`;
                    case 3: // Pengiriman
                        return `<i class="fas fa-shipping-fast"></i>`;
                    case 4: // Sampai
                        return `<i class="fas fa-map-marker-alt"></i>`;
                    case 5: // Pembayaran
                        return `<i class="fas fa-check-circle"></i>`;
                    case 6: // Siap diambil
                        return `<i class="fas fa-money-check-alt"></i>`;
                    case 7: // Sudah diambil
                        return `<i class="fas fa-handshake"></i>`;
                    default:
                        return '';
                }
            }
        
            function loadStatusIcons(noResi) {
                fetch(`/status-icons/${noResi}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const container = document.getElementById('status-icons');
                            container.innerHTML = '';
                            data.data.forEach(status => {
                                const div = document.createElement('div');
                                div.className = 'flex flex-col items-center justify-center w-1/2 sm:w-auto mb-2';
                                div.innerHTML = `
                                    <div class="w-10 h-10 flex items-center  justify-center rounded-full mb-1 
                                        ${status.done ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-600'}">
                                        ${getStatusIcon(status.id)}
                                    </div>
                                    <span class="text-[10px] text-center">${status.name}</span>
                                `;
                                container.appendChild(div);
                            });
                        }
                    });
            }
        
            loadStatusIcons('{{ $resi }}');
        </script>
        <script>
        function formatTanggalIndo(tanggalString) {
          const tanggal = new Date(tanggalString);
          return new Intl.DateTimeFormat('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
          }).format(tanggal);
        }
            // simpan bukti pembayaran
         $('#btnKonfirmasi').click(function() {

            // console.log('tombol save');
          $('.add-save-loading').show();
            // var formData = $('#updateStatus').serialize();
            var formData = new FormData($('#formPembayaran')[0]);

            // Tambahkan file foto ke FormData
            var fotoBukti = $('#foto_bukti')[0].files[0];
            formData.append('foto_bukti', fotoBukti);


            $.ajax({
                type: 'POST',
                url: '/storeProofPayment',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    
                    $('.add-save-loading').hide;
                    $('#konfirmasiModal').modal('hide');
                    $('#foto_bukti').val('');
                    // alert(response.message);
                    getAlert(response.message, response.alert)
                },
                error: function(xhr) {
                  $('.add-save-loading').hide;
                    alert('Terjadi kesalahan: ' + xhr.responseText)
                    // alert('Terjadi kesalahan: ' + xhr.responseText);
                }
            });
        });
        //akhir simpan bukti pembayaran
       
        function loadData() {

            var no = "{{ $resi }}";

            $('#list-status tbody').html('');

            $.getJSON("{{ url('/') }}/order/get-status-by-resi2/" + no, function(data) {
                var items = [];
            
                $.each(data['data'], function(key, val) {
                    let image = val.foto ? `
                        <a href="${val.foto_url || '{{ url('/') }}/img/fotos/' + val.foto}" 
                           class="mt-2 inline-block bg-blue-500 hover:bg-blue-600 text-white text-xs font-medium px-3 py-1 rounded" 
                           target="_blank">Lihat Foto 1</a>` : '';
            
                    let image2 = val.foto2 ? `
                        <a href="${val.foto2_url || '{{ url('/') }}/img/fotos/' + val.foto2}" 
                           class="mt-2 inline-block bg-blue-500 hover:bg-blue-600 text-white text-xs font-medium px-3 py-1 rounded" 
                           target="_blank">Lihat Foto 2</a>` : '';
            
                    let images = '';
                    $.each(val.fotos || [], function(keyFoto, valFoto) {
                        var imgSrc = valFoto.foto_url || '{{ url('/') }}/img/fotos/' + valFoto.foto;
                        images += `
                            <a href="${imgSrc}" 
                               class="mt-2 inline-block bg-green-500 hover:bg-green-600 text-white text-xs font-medium px-3 py-1 rounded" 
                               target="_blank">Lihat Foto ${keyFoto + 1}</a>`;
                    });
            
                    items.push(`
                        
                            ${image}
                            ${image2}
                            ${images}
                           
                    `);
                });
            
                $('#status-wrapper').html(items.join(''));
            });

            // 1622552697485, 1622550086076

            /**
             * get by id with...
             */
           $.getJSON("{{ url('/') }}/order/get-by-resi-api/" + no, function (data) {
                const d = data['data'];
            
                const infoCard = `
                    <div class="text-center px-4 py-2 bg-orange-400">
                        <span class="text-2xl font-bold text-white">${d.no_resi}</span>
                    </div>
                    <div class="flex justify-between align-center px-4 py-2 space-x-3">
                        <span class="text-2xl font-bold">Rp ${Number(d.total_fee).toLocaleString('id-ID')}</span>
                        <span class="text-right">
                            ${d.customer.name}<br>
                            <span class="text-gray-500 text-sm">${d.customer.phone}</span>
                        </span>
                    </div>
                    <div class="flex justify-between align-center px-4 py-2 space-x-3">
                        <span class="text-xs">Tanggal Timbang<br> <span class="font-bold text-lg">${formatTanggalIndo(d.date)}</span></span>
                        <span class="text-right">
                            <span class="text-xs">Tujuan<br> 
                                <span class="font-bold text-lg">${d.subdivision.name} ${d.transportation_type == 1 ? 'Udara' : 'Laut'}</span>
                            </span>
                        </span>
                    </div>
                    <div class="flex justify-between align-center px-4 py-2">
                        <span class="text-xs">Berat<br> <span class="font-bold text-xl">${d.weight_item} Kg</span></span>
                        <span class="text-right">
                            <span class="text-xs">Volume<br> <span class="font-bold text-xl">${d.weight_volume ?? 'null'}</span></span>
                        </span>
                    </div>
                    <div class="flex justify-between px-4 py-2">
                        <span class="font-medium">Harga Pengiriman</span>
                        <span>Rp ${Number(d.postal_fee).toLocaleString('id-ID')}</span>
                    </div>`;
            
                let otherFees = "";
                $.each(d.order_fees, function (key, val) {
                    otherFees += `
                    <div class="flex justify-between px-4 py-2">
                        <span class="font-medium">- ${val.name}</span>
                        <span>Rp ${Number(val.pivot.fee).toLocaleString('id-ID')}</span>
                    </div>`;
                });
            
                const totalFee = `
                    <div class="flex justify-between px-4 py-2 font-bold text-gray-800">
                        <span>Total Harga</span>
                        <span>Rp ${Number(d.total_fee).toLocaleString('id-ID')}</span>
                    </div>`;
            
                const description = d.description ? `
                    <div class="px-4 py-2">
                        <span class="text-sm text-gray-500 italic">${d.description}</span>
                    </div>` : "";
            
                let estimasi = "";
                // $.each(d.order_cartons, function (key, val) {
                //     estimasi += `
                //     <div class="px-4 py-2 text-center">
                //         <span class="text-xs">Estimasi Pengiriman<br>
                //           <span class="font-bold text-2xl">${formatTanggalIndo(val.date_estimation)}</span>
                //         </span>
                //     </div>`;
                // });
                if (d.order_cartons.length > 0) {
                    let val = d.order_cartons[0];
                    estimasi += `
                        <div class="px-4 py-2 text-center">
                            <span class="text-xs">Estimasi Paket Sampai<br>
                               <span class="font-bold text-2xl">${formatTanggalIndo(val.date_estimation)}</span>
                            </span>
                        </div>`;
                }
            
                $('#invoiceContent').html(infoCard + otherFees + totalFee + description + estimasi);
                $('#invoiceCard').removeClass('hidden');
            });

        }

        loadData();
    </script>
    <script>
// Fungsi untuk mengecek keterlambatan paket
function checkPackageDelay() {
    var no = "{{ $resi }}";
    
    $.getJSON("{{ url('/') }}/order/get-by-resi-api/" + no, function(orderData) {
        const order = orderData['data'];
        
        // Ambil date_estimation dari order_cartons
        if (order.order_cartons && order.order_cartons.length > 0) {
            const dateEstimation = new Date(order.order_cartons[0].date_estimation);
            const today = new Date();
            
            // Set waktu ke 00:00:00 untuk perbandingan tanggal saja
            dateEstimation.setHours(0, 0, 0, 0);
            today.setHours(0, 0, 0, 0);
            
            // Hitung selisih hari
            const diffTime = today - dateEstimation;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            // Cek apakah sudah melewati estimasi (diffDays >= 1)
            if (diffDays >= 1) {
                // Cek status paket apakah sudah sampai (status_id 4)
                $.getJSON("{{ url('/') }}/order/get-status-by-resi2/" + no, function(statusData) {
                    const statuses = statusData['data'];
                    
                    const hasInput = statuses.some(status => status.status_id === 1);
                    
                    // Cek apakah ada status_id = 4 (Sampai)
                    const hasSampaiStatus = statuses.some(status => status.status_id === 4);
                    
                    // Cek apakah ada status_id = 6 (siap diambil)
                    const hasSiapStatus = statuses.some(status => status.status_id === 6);
                    
                    // Cek apakah ada status_id = 7 (sudah diambil)
                    const hasSudahStatus = statuses.some(status => status.status_id === 7);
                    
                    // Jika belum ada status sampai dan sudah melewati estimasi, tampilkan warning
                    if (hasInput && !hasSampaiStatus && !hasSiapStatus && !hasSudahStatus ) {
                        $('#delayWarningCard').removeClass('hidden');
                    }else if ((hasSampaiStatus || hasSiapStatus) && !hasSudahStatus){
                        $('#sampaiWarningCard').removeClass('hidden');
                    }
                });
            }
        }
    });
}

// Panggil fungsi saat halaman dimuat
$(document).ready(function() {
    checkPackageDelay();
});

// Atau tambahkan ke fungsi loadData() yang sudah ada
// Tambahkan checkPackageDelay(); di dalam atau setelah fungsi loadData()
</script>

@endpush
