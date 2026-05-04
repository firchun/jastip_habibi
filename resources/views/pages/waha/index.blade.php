<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kirim Tagihan via WhatsApp </title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          brand: { 50:'#f0fdf4', 100:'#dcfce7', 500:'#22c55e', 600:'#16a34a', 700:'#15803d', 900:'#14532d' },
        },
        fontFamily: { sans: ['Inter','ui-sans-serif','system-ui'] }
      }
    }
  }
</script>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
  *{box-sizing:border-box}
  ::-webkit-scrollbar{width:5px;height:5px}
  ::-webkit-scrollbar-track{background:#f1f5f9}
  ::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:99px}
  .log-enter{animation:slideIn .2s ease}
  @keyframes slideIn{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:translateY(0)}}
  .spin{animation:spin 1s linear infinite}
  @keyframes spin{to{transform:rotate(360deg)}}
  .fade-in{animation:fadeIn .3s ease}
  @keyframes fadeIn{from{opacity:0}to{opacity:1}}
  .progress-animate{transition:width .4s cubic-bezier(.4,0,.2,1)}
  input[type=checkbox]{accent-color:#16a34a}
  select,input[type=text],input[type=date],input[type=password],textarea{
    border:1px solid #e2e8f0;border-radius:8px;padding:8px 12px;font-size:13px;
    background:#fff;color:#1e293b;width:100%;outline:none;transition:border-color .15s, box-shadow .15s;
  }
  select:focus,input[type=text]:focus,input[type=date]:focus,input[type=password]:focus,textarea:focus{
    border-color:#16a34a;box-shadow:0 0 0 3px rgba(22,163,74,.12);
  }
</style>
</head>
<body class="bg-gray-50 text-slate-800 min-h-screen" style="font-family:'Inter',sans-serif">

<!-- HEADER -->
<header class="bg-white border-b border-gray-200 sticky top-0 z-40">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <div class="w-8 h-8 rounded-lg bg-green-600 flex items-center justify-center">
        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.555 4.116 1.528 5.845L.057 23.5l5.854-1.534A11.945 11.945 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.959 0-3.786-.513-5.369-1.41l-.385-.228-3.974 1.042 1.057-3.872-.252-.399A9.954 9.954 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
      </div>
      <div>
        <p class="font-600 text-sm font-semibold text-slate-800">Kirim tagihan otomatis</p>
        <p class="text-xs text-slate-500">Powered with Waha API</p>
      </div>
    </div>
    <div class="flex items-center gap-2">
      <span class="text-xs text-slate-500">Status Waha:</span>
      <span id="waha-status-badge" class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">
        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
        Belum dicek
      </span>
      <button onclick="checkWahaStatus()" class="text-xs text-green-700 underline hover:no-underline ml-1">Cek</button>
    </div>
  </div>
</header>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 space-y-5">

  <!-- KONFIGURASI WAHA -->
  <div class="bg-white rounded-xl border border-gray-200 p-5">
    <p class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
      <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      Konfigurasi Waha API
    </p>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div>
        <label class="text-xs font-medium text-slate-500 mb-1 block">Base URL Waha</label>
        <input type="text" id="waha_url" placeholder="http://localhost:3000" value="http://localhost:3000">
      </div>
      <div>
        <label class="text-xs font-medium text-slate-500 mb-1 block">Session Name</label>
        <input type="text" id="waha_session" placeholder="default" value="default">
      </div>
      <div>
        <label class="text-xs font-medium text-slate-500 mb-1 block">API Key (opsional)</label>
        <input type="password" id="waha_apikey" placeholder="••••••••">
      </div>
      <div>
        <label class="text-xs font-medium text-slate-500 mb-1 block">Delay antar pesan (ms)</label>
        <input type="text" id="waha_delay" value="800" placeholder="800">
      </div>
    </div>

    <!-- Konfigurasi Backend -->
    <div class="mt-4 pt-4 border-t border-gray-100">
      
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!--<div>-->
        <!--  <label class="text-xs font-medium text-slate-500 mb-1 block">Base URL Laravel</label>-->
        <!--  <input type="text" id="laravel_url" placeholder="https://yourdomain.com" value="">-->
        <!--</div>-->
        <!--<div>-->
        <!--  <label class="text-xs font-medium text-slate-500 mb-1 block">CSRF Token</label>-->
        <!--  <input type="text" id="csrf_token" placeholder="(dari meta tag atau session)" value="">-->
        <!--</div>-->
        <div class="flex items-end">
          <button onclick="checkWahaStatus()" class="w-full bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition">
            Test Koneksi Waha
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- FILTER -->
  <div class="bg-white rounded-xl border border-gray-200 p-5">
    <p class="text-sm font-semibold text-slate-700 mb-4">Filter & Pencarian</p>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
      <div>
        <label class="text-xs font-medium text-slate-500 mb-1 block">Transportasi</label>
        <select id="f_transport">
          <option value="1">Udara</option>
          <option value="2">Laut</option>
        </select>
      </div>
      <div>
        <label class="text-xs font-medium text-slate-500 mb-1 block">Status Tagihan</label>
        <select id="f_status">
          <option value="0">Semua</option>
          <option value="1" selected>Belum Dikirim</option>
        </select>
      </div>
      <div>
        <label class="text-xs font-medium text-slate-500 mb-1 block">Status Barang</label>
        <select id="f_order">
          <option value="0">Semua</option>
          <option value="1" selected>Belum Diambil</option>
        </select>
      </div>
      <div>
        <label class="text-xs font-medium text-slate-500 mb-1 block">Tanggal Mulai</label>
        <input type="date" id="f_date_start">
      </div>
      <div>
        <label class="text-xs font-medium text-slate-500 mb-1 block">Tanggal Akhir</label>
        <input type="date" id="f_date_end">
      </div>
      <div class="flex items-end">
        <button onclick="loadData()" id="btn-load"
          class="w-full bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition flex items-center justify-center gap-2">
          <svg id="load-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          Cari Data
        </button>
      </div>
    </div>
  </div>

  <!-- STAT CARDS -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
    <div class="bg-white rounded-xl border border-gray-200 p-4">
      <p class="text-xs text-slate-500 mb-1">Total Pelanggan</p>
      <p class="text-2xl font-semibold text-slate-800" id="stat-total">0</p>
    </div>
    <div class="bg-white rounded-xl border border-blue-200 p-4">
      <p class="text-xs text-slate-500 mb-1">Dipilih</p>
      <p class="text-2xl font-semibold text-blue-600" id="stat-selected">0</p>
    </div>
    <div class="bg-white rounded-xl border border-green-200 p-4">
      <p class="text-xs text-slate-500 mb-1">Berhasil Kirim</p>
      <p class="text-2xl font-semibold text-green-600" id="stat-ok">0</p>
    </div>
    <div class="bg-white rounded-xl border border-red-200 p-4">
      <p class="text-xs text-slate-500 mb-1">Gagal Kirim</p>
      <p class="text-2xl font-semibold text-red-500" id="stat-fail">0</p>
    </div>
  </div>

  <!-- TABEL -->
  <div class="bg-white rounded-xl border border-gray-200">
    <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center gap-3 justify-between">
      <div class="flex items-center gap-2">
        <p class="text-sm font-semibold text-slate-700">Daftar Pelanggan</p>
        <span id="tbl-count" class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">0 data</span>
      </div>
      <div class="flex flex-wrap gap-2 items-center">
        <input type="text" id="tbl-search" placeholder="Cari nama / nomor HP..."
          oninput="filterTable()" style="width:220px">
        <button onclick="selectAll(true)"
          class="text-xs border border-gray-200 hover:bg-gray-50 px-3 py-1.5 rounded-lg transition text-slate-600">
          ✓ Pilih Semua
        </button>
        <button onclick="selectAll(false)"
          class="text-xs border border-gray-200 hover:bg-gray-50 px-3 py-1.5 rounded-lg transition text-slate-600">
          ✕ Batal Pilih
        </button>
        <button onclick="sendSelected()" id="btn-send-sel"
          class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg transition flex items-center gap-1">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
          Kirim Terpilih
        </button>
        <button onclick="sendAll()" id="btn-send-all"
          class="text-xs bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg transition flex items-center gap-1">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
          Kirim Semua
        </button>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-gray-50 text-xs text-slate-500 font-medium uppercase tracking-wide border-b border-gray-100">
            <th class="px-4 py-3 w-10">
              <input type="checkbox" id="chk-all" onchange="toggleAll(this)" class="rounded">
            </th>
            <th class="px-4 py-3 text-left cursor-pointer hover:text-slate-700" onclick="sortTable('name')">
              Nama <span class="sort-indicator" data-col="name"></span>
            </th>
            <th class="px-4 py-3 text-left">No HP</th>
            <th class="px-4 py-3 text-right">Total Tagihan</th>
            <th class="px-4 py-3 text-center">Jml Order</th>
            <th class="px-4 py-3 text-center">Status Kirim</th>
            <th class="px-4 py-3 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbl-body">
          <tr>
            <td colspan="7" class="text-center py-12 text-slate-400 text-sm">
              Klik <strong>"Cari Data"</strong> untuk memuat data pelanggan
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div id="pagination-wrap" class="hidden px-4 py-3 border-t border-gray-100 flex items-center justify-between text-xs text-slate-500">
      <span id="pag-info"></span>
      <div class="flex gap-1" id="pag-buttons"></div>
    </div>
  </div>

  <!-- PROGRESS & LOG -->
  <div id="log-section" class="bg-white rounded-xl border border-gray-200 hidden">
    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
      <p class="text-sm font-semibold text-slate-700">Log Pengiriman</p>
      <div class="flex gap-2">
        <button onclick="exportLog()" class="text-xs border border-gray-200 hover:bg-gray-50 px-3 py-1.5 rounded-lg transition text-slate-600">
          ↓ Export Log
        </button>
        <button onclick="clearLog()" class="text-xs border border-gray-200 hover:bg-gray-50 px-3 py-1.5 rounded-lg transition text-slate-600">
          Hapus Log
        </button>
      </div>
    </div>

    <div id="progress-section" class="hidden px-4 pt-4">
      <div class="flex items-center justify-between text-xs text-slate-500 mb-1.5">
        <span id="prog-label-text">Mengirim pesan...</span>
        <span id="prog-label">0 / 0</span>
      </div>
      <div class="w-full bg-gray-100 rounded-full h-2">
        <div id="progress-bar" class="h-2 rounded-full bg-green-500 progress-animate" style="width:0%"></div>
      </div>
      <div class="flex gap-4 mt-2 text-xs text-slate-500">
        <span>✓ <span id="prog-ok" class="text-green-600 font-medium">0</span> berhasil</span>
        <span>✕ <span id="prog-fail" class="text-red-500 font-medium">0</span> gagal</span>
        <span id="prog-eta" class="ml-auto"></span>
      </div>
    </div>

    <div id="log-list" class="p-4 space-y-1.5 max-h-72 overflow-y-auto"></div>
  </div>

</div>


<!-- ===================== MODAL DETAIL ===================== -->
<div id="modal-overlay" class="fixed inset-0 z-50 bg-black/50 hidden items-center justify-center fade-in" style="display:none!important">
  <div class="bg-white rounded-2xl w-full max-w-lg mx-4 max-h-[90vh] flex flex-col shadow-xl">
    <div class="px-5 py-4 border-b border-gray-100 flex items-start justify-between">
      <div>
        <p class="font-semibold text-slate-800" id="m-name">-</p>
        <p class="text-sm text-slate-500 mt-0.5" id="m-phone">-</p>
      </div>
      <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 transition p-1">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <div class="overflow-y-auto flex-1 px-5 py-4 space-y-4">
      <!-- Filter modal -->
      <div class="grid grid-cols-3 gap-2">
        <div>
          <label class="text-xs font-medium text-slate-500 mb-1 block">Dari Tanggal</label>
          <input type="date" id="m-date-start">
        </div>
        <div>
          <label class="text-xs font-medium text-slate-500 mb-1 block">Sampai</label>
          <input type="date" id="m-date-end">
        </div>
        <div>
          <label class="text-xs font-medium text-slate-500 mb-1 block">Status Bayar</label>
          <select id="m-status-bayar">
            <option value="0">Semua</option>
            <option value="1" selected>Belum Bayar</option>
          </select>
        </div>
      </div>
      <button onclick="refreshModal()" class="w-full text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 py-2 rounded-lg transition">
        Perbarui Filter
      </button>

      <!-- Daftar order -->
      <div>
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Daftar Order</p>
        <div id="m-orders" class="space-y-2">
          <p class="text-sm text-slate-400 text-center py-4">Memuat...</p>
        </div>
      </div>

      <!-- Total -->
      <div class="flex justify-between items-center bg-green-50 rounded-lg px-3 py-2.5 border border-green-100">
        <span class="text-sm font-medium text-green-800">Total Tagihan Terpilih</span>
        <span class="text-sm font-bold text-green-700" id="m-total">Rp 0</span>
      </div>

      <!-- Preview pesan -->
      <div>
        <div class="flex items-center justify-between mb-1">
          <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Preview Pesan WA</p>
          <button onclick="copyMsg()" class="text-xs text-green-700 hover:underline">Copy</button>
        </div>
        <textarea id="m-preview" rows="9"
          class="w-full text-xs font-mono bg-gray-50 border border-gray-200 rounded-lg p-3 resize-none"
          style="font-family:monospace"></textarea>
      </div>
    </div>

    <div class="px-5 py-3 border-t border-gray-100 flex gap-2 justify-end">
      <button onclick="closeModal()" class="text-sm border border-gray-200 hover:bg-gray-50 px-4 py-2 rounded-lg transition text-slate-600">
        Tutup
      </button>
      <button onclick="copyMsg()"
        class="text-sm bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
        Copy Pesan
      </button>
      <button onclick="sendSingle()" id="btn-send-single"
        class="text-sm bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
        Kirim via Waha
      </button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div id="toast" class="fixed bottom-6 right-6 z-50 hidden max-w-xs">
  <div class="bg-slate-800 text-white text-sm px-4 py-3 rounded-xl shadow-lg flex items-center gap-2 fade-in">
    <span id="toast-msg"></span>
  </div>
</div>


<script>
// ============================================================
//  KONFIGURASI — sesuaikan dengan environment Anda
// ============================================================
const CONFIG = {
  // Base URL Laravel — bisa di-set via input atau env
  // Jika di dalam Laravel blade, ganti dengan: "{{ url('/') }}"
//   laravelBase: () => document.getElementById('laravel_url').value.replace(/\/$/,'') || '',
  laravelBase: () => "{{ url('/') }}",

  // Endpoint backend
  endpoints: {
    getBill:       (transport, status, order) => `/customer/get-bill/${transport}/${status}/${order}`,
    getOrderActive:(id, transport, ds, de, status) => `/customer/get-order-active/${id}/${transport}/${ds}/${de}/${status}`,
    sendBill:      (orderId) => `/order/send-bill/${orderId}`,
  },

  // Waha
  wahaBase:    () => document.getElementById('waha_url').value.replace(/\/$/,''),
  wahaSession: () => document.getElementById('waha_session').value || 'default',
  wahaApiKey:  () => document.getElementById('waha_apikey').value,
  sendDelay:   () => parseInt(document.getElementById('waha_delay').value) || 800,
};

// ============================================================
//  STATE
// ============================================================
let allData       = [];
let filteredData  = [];
let activeOrders  = [];
let currentCustId = null;
let isSending     = false;
let sendOk = 0, sendFail = 0;
let sortCol = 'name', sortAsc = true;
let logEntries = [];

// Pagination
const PAGE_SIZE = 20;
let currentPage = 1;

// ============================================================
//  INIT
// ============================================================
(function init() {
  const today = new Date();
  const past  = new Date(); past.setDate(past.getDate() - 30);
  const fmt = d => d.toISOString().split('T')[0];
  document.getElementById('f_date_start').value = fmt(past);
  document.getElementById('f_date_end').value   = fmt(today);
  document.getElementById('m-date-start').value  = fmt(past);
  document.getElementById('m-date-end').value    = fmt(today);
})();

// ============================================================
//  LOAD DATA dari backend Laravel
// ============================================================
async function loadData() {
  if (isSending) { showToast('Tunggu proses pengiriman selesai'); return; }

  const transport = document.getElementById('f_transport').value;
  const status    = document.getElementById('f_status').value;
  const order     = document.getElementById('f_order').value;
  const base      = CONFIG.laravelBase();

  setLoading(true);

  try {
    const url = base + CONFIG.endpoints.getBill(transport, status, order);
    const res = await fetch(url, { headers: laravelHeaders() });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const json = await res.json();

    // Struktur respons DataTables: { data: [...] }
    // Setiap item diharapkan punya: id, name, phone, orders[]
    allData = Array.isArray(json.data) ? json.data : json;
    filteredData = [...allData];
    currentPage = 1;

    renderTable();
    updateStats();
    addLog('info', `✓ Data berhasil dimuat: ${allData.length} pelanggan`);
  } catch (e) {
    addLog('error', `✕ Gagal memuat data: ${e.message}`);
    showToast('Gagal memuat data — ' + e.message);

    // ---- MODE DEMO (hapus blok ini di production) ----
    loadDemoData();
  } finally {
    setLoading(false);
  }
}

function loadDemoData() {
  allData = [
    { id:1, name:'Budi Santoso',   phone:'628111222333', orders:[
      { id:101, date:'2026-04-01', no_resi:'JH-001', total_fee:150000, postal_fee:80000,  weight_item:1.2, weight_volume:1.5, transportation_type:1, is_send_bill:0, description:'Sepatu Nike',  order_fees:[], statuses:[] },
      { id:102, date:'2026-04-10', no_resi:'JH-002', total_fee:230000, postal_fee:100000, weight_item:2.1, weight_volume:2.5, transportation_type:1, is_send_bill:0, description:'Tas Adidas',   order_fees:[], statuses:[] },
    ]},
    { id:2, name:'Siti Rahayu',    phone:'628222333444', orders:[
      { id:103, date:'2026-04-05', no_resi:'JH-003', total_fee:320000, postal_fee:120000, weight_item:0.8, weight_volume:1.0, transportation_type:1, is_send_bill:1, description:'Baju Zara',    order_fees:[], statuses:[] },
    ]},
    { id:3, name:'Ahmad Fauzi',    phone:'628333444555', orders:[
      { id:104, date:'2026-04-15', no_resi:'JH-004', total_fee:180000, postal_fee:90000,  weight_item:1.5, weight_volume:1.8, transportation_type:2, is_send_bill:0, description:'GoPro Hero',   order_fees:[], statuses:[] },
      { id:105, date:'2026-04-18', no_resi:'JH-005', total_fee:450000, postal_fee:200000, weight_item:3.0, weight_volume:3.5, transportation_type:2, is_send_bill:0, description:'Laptop Stand', order_fees:[{name:'Packing Kayu', pivot:{fee:50000}}], statuses:[] },
    ]},
    { id:4, name:'Dewi Lestari',   phone:'628444555666', orders:[
      { id:106, date:'2026-04-20', no_resi:'JH-006', total_fee:95000,  postal_fee:50000,  weight_item:0.5, weight_volume:0.6, transportation_type:1, is_send_bill:0, description:'Skincare Set', order_fees:[], statuses:[] },
    ]},
    { id:5, name:'Reza Firmansyah',phone:'628555666777', orders:[
      { id:107, date:'2026-04-22', no_resi:'JH-007', total_fee:670000, postal_fee:250000, weight_item:4.2, weight_volume:5.0, transportation_type:1, is_send_bill:0, description:'Kamera Mirrorless', order_fees:[{name:'Asuransi', pivot:{fee:30000}}], statuses:[{id:5}] },
    ]},
  ];
  filteredData = [...allData];
  currentPage = 1;
  renderTable();
  updateStats();
  addLog('info', `📦 Mode demo aktif — ${allData.length} pelanggan dimuat`);
}

// ============================================================
//  RENDER TABEL
// ============================================================
function renderTable() {
  const tbody = document.getElementById('tbl-body');
  document.getElementById('tbl-count').textContent = filteredData.length + ' data';

  if (!filteredData.length) {
    tbody.innerHTML = `<tr><td colspan="7" class="text-center py-12 text-slate-400 text-sm">Tidak ada data ditemukan</td></tr>`;
    document.getElementById('pagination-wrap').classList.add('hidden');
    return;
  }

  const start = (currentPage - 1) * PAGE_SIZE;
  const page  = filteredData.slice(start, start + PAGE_SIZE);

  tbody.innerHTML = page.map(c => {
    const total   = c.orders.reduce((s, o) => s + Number(o.total_fee), 0);
    const allSent = c.orders.every(o => o.is_send_bill == 1);
    const badge   = allSent
      ? `<span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-green-50 text-green-700 border border-green-100"><span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Terkirim</span>`
      : `<span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-red-50 text-red-600 border border-red-100"><span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>Belum</span>`;
    return `
      <tr class="border-b border-gray-50 hover:bg-gray-50/60 transition" data-id="${c.id}" data-name="${c.name}" data-phone="${c.phone}">
        <td class="px-4 py-3 text-center">
          <input type="checkbox" class="row-chk rounded" data-id="${c.id}" onchange="updateSelectedCount()">
        </td>
        <td class="px-4 py-3 font-medium text-slate-800">${c.name}</td>
        <td class="px-4 py-3 text-slate-500 font-mono text-xs">${c.phone}</td>
        <td class="px-4 py-3 text-right font-medium text-slate-700">Rp ${total.toLocaleString('id-ID')}</td>
        <td class="px-4 py-3 text-center">
          <span class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full">${c.orders.length} order</span>
        </td>
        <td class="px-4 py-3 text-center">${badge}</td>
        <td class="px-4 py-3 text-center">
          <button onclick="openModal(${c.id})"
            class="text-xs bg-white hover:bg-blue-50 border border-blue-200 text-blue-600 px-3 py-1.5 rounded-lg transition">
            Detail
          </button>
        </td>
      </tr>`;
  }).join('');

  renderPagination();
}

function renderPagination() {
  const total = filteredData.length;
  const pages = Math.ceil(total / PAGE_SIZE);
  const wrap  = document.getElementById('pagination-wrap');
  if (pages <= 1) { wrap.classList.add('hidden'); return; }
  wrap.classList.remove('hidden');

  const start = (currentPage - 1) * PAGE_SIZE + 1;
  const end   = Math.min(currentPage * PAGE_SIZE, total);
  document.getElementById('pag-info').textContent = `Menampilkan ${start}–${end} dari ${total}`;

  const btns = document.getElementById('pag-buttons');
  let html = '';
  for (let i = 1; i <= pages; i++) {
    const active = i === currentPage ? 'bg-green-600 text-white border-green-600' : 'bg-white text-slate-600 hover:bg-gray-50';
    html += `<button onclick="goPage(${i})" class="text-xs border border-gray-200 w-7 h-7 rounded-lg transition ${active}">${i}</button>`;
  }
  btns.innerHTML = html;
}

function goPage(p) { currentPage = p; renderTable(); }

// ============================================================
//  FILTER & SORT
// ============================================================
function filterTable() {
  const q = document.getElementById('tbl-search').value.toLowerCase();
  filteredData = allData.filter(c =>
    c.name.toLowerCase().includes(q) || c.phone.toLowerCase().includes(q)
  );
  currentPage = 1;
  sortDataInPlace();
  renderTable();
}

function sortTable(col) {
  if (sortCol === col) sortAsc = !sortAsc; else { sortCol = col; sortAsc = true; }
  sortDataInPlace();
  renderTable();
}

function sortDataInPlace() {
  filteredData.sort((a, b) => {
    const va = a[sortCol] || ''; const vb = b[sortCol] || '';
    return sortAsc ? String(va).localeCompare(String(vb)) : String(vb).localeCompare(String(va));
  });
}

// ============================================================
//  SELECT
// ============================================================
function toggleAll(chk) {
  document.querySelectorAll('.row-chk').forEach(c => c.checked = chk.checked);
  updateSelectedCount();
}

function selectAll(v) {
  document.querySelectorAll('.row-chk').forEach(c => c.checked = v);
  document.getElementById('chk-all').checked = v;
  updateSelectedCount();
}

function updateSelectedCount() {
  const n = document.querySelectorAll('.row-chk:checked').length;
  document.getElementById('stat-selected').textContent = n;
}

function getCheckedIds() {
  return [...document.querySelectorAll('.row-chk:checked')].map(c => Number(c.dataset.id));
}

function updateStats() {
  document.getElementById('stat-total').textContent = allData.length;
}

// ============================================================
//  BUILD PESAN WA
// ============================================================
function buildMsg(customer, checkedOrderIds) {
  const name = customer.name;
  const nl   = '\n';
  let text   = `Hi *${name}*, _Jastip anda sudah di input_${nl}`;
  let totalFee = 0, postalFee = 0;
  let otherFees = {};

  const orders = checkedOrderIds
    ? customer.orders.filter(o => checkedOrderIds.includes(o.id))
    : customer.orders.filter(o => o.is_send_bill == 0);

  orders.forEach(o => {
    const via    = o.transportation_type == 1 ? 'Udara' : 'Laut';
    const weight = o.transportation_type == 1 ? o.weight_item : (o.weight_volume || o.weight_item);
    let feeLines = '';

    (o.order_fees || []).forEach(f => {
      feeLines += `- ${f.name}: ${Number(f.pivot.fee).toLocaleString('id-ID')}${nl}`;
      otherFees[f.name] = (otherFees[f.name] || 0) + Number(f.pivot.fee);
    });

    text += `${nl}Tanggal: ${o.date}${nl}No Resi: ${o.no_resi}${nl}Berat: ${weight} kg${nl}Ongkos Kirim: Rp ${Number(o.postal_fee).toLocaleString('id-ID')}${nl}${feeLines}*Total Harga: Rp ${Number(o.total_fee).toLocaleString('id-ID')}*${nl}Description: ${o.description || '-'}${nl}Via ${via}${nl}Cek status: https://jastiphabibi.id/paket/${o.no_resi}${nl}`;
    totalFee  += Number(o.total_fee);
    postalFee += Number(o.postal_fee);
  });

  let otherLine = '';
  for (const [k, v] of Object.entries(otherFees)) {
    otherLine += `- ${k}: Rp ${v.toLocaleString('id-ID')}${nl}`;
  }

  text += `${nl}----------------------------${nl}*Ongkos Kirim: Rp ${postalFee.toLocaleString('id-ID')}*${nl}${otherLine}*Total: Rp ${totalFee.toLocaleString('id-ID')}*${nl}`;
  return text;
}

// ============================================================
//  WAHA API
// ============================================================
function wahaHeaders() {
  const h = { 'Content-Type': 'application/json' };
  const key = CONFIG.wahaApiKey();
  if (key) h['X-Api-Key'] = key;
  return h;
}

async function sendWaha(phone, message) {
  const url     = CONFIG.wahaBase();
  const session = CONFIG.wahaSession();
  const chatId  = phone.replace(/\D/g, '') + '@c.us';

  const res = await fetch(`${url}/api/sendText`, {
    method:  'POST',
    headers: wahaHeaders(),
    body: JSON.stringify({ session, chatId, text: message }),
  });

  if (!res.ok) {
    let errMsg = `HTTP ${res.status}`;
    try { const j = await res.json(); errMsg = j.message || j.error || errMsg; } catch (_) {}
    throw new Error(errMsg);
  }
  return await res.json();
}

async function checkWahaStatus() {
  const badge = document.getElementById('waha-status-badge');
  badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-yellow-400 spin"></span> Mengecek...`;
  try {
    const res = await fetch(`${CONFIG.wahaBase()}/api/sessions/${CONFIG.wahaSession()}`, { headers: wahaHeaders() });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const data = await res.json();
    const status = data.status || data.engine?.state || 'UNKNOWN';
    const ok = status === 'WORKING' || status === 'CONNECTED';
    badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full ${ok ? 'bg-green-500' : 'bg-red-400'}"></span> ${status}`;
    badge.className = `inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full ${ok ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600'}`;
    addLog(ok ? 'success' : 'error', `Waha status: ${status}`);
  } catch (e) {
    badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-red-400"></span> Error`;
    badge.className = 'inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-red-50 text-red-600';
    addLog('error', `Gagal cek Waha: ${e.message}`);
  }
}

// ============================================================
//  MARK SENT di backend Laravel
// ============================================================
async function markSentBackend(orderId) {
  const base = CONFIG.laravelBase();
  const url  = base + CONFIG.endpoints.sendBill(orderId);
  const res  = await fetch(url, { headers: laravelHeaders() });
  return res.ok;
}

// function laravelHeaders() {
//   const h   = { 'Accept': 'application/json' };
//   const tok = document.getElementById('csrf_token').value;
//   if (tok) h['X-CSRF-TOKEN'] = tok;
//   return h;
// }
const CSRF_TOKEN = '{{ csrf_token() }}';

function laravelHeaders() {
  return {
    'Accept': 'application/json',
    'X-CSRF-TOKEN': CSRF_TOKEN,
    'X-Requested-With': 'XMLHttpRequest',
  };
}

// ============================================================
//  SEND BATCH
// ============================================================
async function sendSelected() {
  const ids = getCheckedIds();
  if (!ids.length) { showToast('Pilih minimal 1 pelanggan'); return; }
  await sendBatch(allData.filter(c => ids.includes(c.id)));
}

async function sendAll() {
  if (!allData.length) { showToast('Tidak ada data — klik Cari Data dulu'); return; }
  await sendBatch([...allData]);
}

async function sendBatch(customers) {
  if (isSending) { showToast('Proses pengiriman sedang berjalan'); return; }
  isSending = true;
  sendOk = 0; sendFail = 0;
  document.getElementById('stat-ok').textContent   = 0;
  document.getElementById('stat-fail').textContent  = 0;
  document.getElementById('log-section').classList.remove('hidden');
  document.getElementById('progress-section').classList.remove('hidden');

  const total = customers.length;
  const delay = CONFIG.sendDelay();
  const startTime = Date.now();

  updateProgress(0, total);

  for (let i = 0; i < customers.length; i++) {
    const c   = customers[i];
    const msg = buildMsg(c, null);
    const elapsed = Date.now() - startTime;
    const perItem = i > 0 ? elapsed / i : delay;
    const remaining = Math.round(((total - i) * perItem) / 1000);
    document.getElementById('prog-eta').textContent = i > 0 ? `~${remaining}s tersisa` : '';

    try {
      const resp = await sendWaha(c.phone, msg);
      const msgId = resp?.id || resp?.key?.id || resp?.messageId || 'sent';
      sendOk++;
      document.getElementById('stat-ok').textContent  = sendOk;
      document.getElementById('prog-ok').textContent  = sendOk;
      addLog('success', `✓ ${c.name}  |  ${c.phone}  |  msg: ${msgId}`);

      // Tandai terkirim di backend
      for (const o of c.orders) {
        if (o.is_send_bill == 0) {
          await markSentBackend(o.id).catch(() => {});
          o.is_send_bill = 1;
        }
      }
    } catch (e) {
      sendFail++;
      document.getElementById('stat-fail').textContent  = sendFail;
      document.getElementById('prog-fail').textContent  = sendFail;
      addLog('error', `✕ ${c.name}  |  ${c.phone}  |  ${e.message}`);
    }

    updateProgress(i + 1, total);
    if (i < customers.length - 1) await sleep(delay);
  }

  document.getElementById('prog-eta').textContent = '';
  document.getElementById('progress-section').classList.add('hidden');
  addLog('info', `━━ Selesai: ${sendOk} berhasil, ${sendFail} gagal, total ${total} ━━`);
  renderTable(); // refresh badge
  isSending = false;
}

function updateProgress(done, total) {
  const pct = total > 0 ? Math.round(done / total * 100) : 0;
  document.getElementById('progress-bar').style.width = pct + '%';
  document.getElementById('prog-label').textContent   = `${done} / ${total}`;
}

// ============================================================
//  SEND SINGLE (dari modal)
// ============================================================
async function sendSingle() {
  const c = allData.find(x => x.id === currentCustId);
  if (!c) return;

  const checked = [...document.querySelectorAll('.m-chk:checked')].map(x => Number(x.value));
  const msg     = buildMsg(c, checked);

  const btn = document.getElementById('btn-send-single');
  btn.disabled = true;
  btn.textContent = 'Mengirim...';

  try {
    const resp  = await sendWaha(c.phone, msg);
    const msgId = resp?.id || resp?.key?.id || 'sent';
    sendOk++;
    document.getElementById('stat-ok').textContent = sendOk;
    addLog('success', `✓ ${c.name}  |  ${c.phone}  |  msg: ${msgId}`);

    for (const o of c.orders) {
      if (checked.includes(o.id)) {
        await markSentBackend(o.id).catch(() => {});
        o.is_send_bill = 1;
      }
    }
    showToast('Pesan berhasil dikirim!');
    closeModal();
    renderTable();
  } catch (e) {
    sendFail++;
    document.getElementById('stat-fail').textContent = sendFail;
    addLog('error', `✕ ${c.name}  |  ${c.phone}  |  ${e.message}`);
    showToast('Gagal kirim: ' + e.message);
  } finally {
    btn.disabled = false;
    btn.textContent = 'Kirim via Waha';
    document.getElementById('log-section').classList.remove('hidden');
  }
}

// ============================================================
//  MODAL DETAIL
// ============================================================
async function openModal(id) {
  currentCustId = id;
  const c = allData.find(x => x.id === id);
  if (!c) return;

  document.getElementById('m-name').textContent  = c.name;
  document.getElementById('m-phone').textContent = c.phone;
  document.getElementById('modal-overlay').style.cssText = 'display:flex!important';

  // Coba ambil dari backend, fallback ke data lokal
  const transport  = document.getElementById('f_transport').value;
  const ds         = document.getElementById('m-date-start').value;
  const de         = document.getElementById('m-date-end').value;
  const statusBayar = document.getElementById('m-status-bayar').value;
  const base       = CONFIG.laravelBase();

  if (base) {
    try {
      const url = base + CONFIG.endpoints.getOrderActive(id, transport, ds, de, statusBayar);
      const res = await fetch(url, { headers: laravelHeaders() });
      if (res.ok) {
        const json = await res.json();
        const fresh = allData.find(x => x.id === id);
        if (fresh && json.data) {
          fresh.orders = json.data.orders || fresh.orders;
          fresh.name   = json.data.name   || fresh.name;
          fresh.phone  = json.data.phone  || fresh.phone;
        }
      }
    } catch (_) {}
  }

  renderModalOrders(c);
}

function closeModal() {
  document.getElementById('modal-overlay').style.cssText = 'display:none!important';
}

function refreshModal() {
  const c = allData.find(x => x.id === currentCustId);
  if (c) renderModalOrders(c);
}

function renderModalOrders(c) {
  const ds  = document.getElementById('m-date-start').value;
  const de  = document.getElementById('m-date-end').value;
  const sb  = document.getElementById('m-status-bayar').value;

  let orders = c.orders.filter(o => {
    if (ds && o.date < ds) return false;
    if (de && o.date > de) return false;
    if (sb == '1') {
      const paid = (o.statuses || []).some(s => s.id == 5);
      if (paid || o.is_send_bill == 1) return false;
    }
    return true;
  });

  activeOrders = orders;
  let total = 0;

  const container = document.getElementById('m-orders');
  container.innerHTML = orders.length ? orders.map(o => {
    total += Number(o.total_fee);
    const sent   = o.is_send_bill == 1;
    const paid   = (o.statuses || []).some(s => s.id == 5);
    const via    = o.transportation_type == 1 ? 'Udara' : 'Laut';
    const statusTxt = paid
      ? `<span class="text-green-600 text-xs">Sudah dibayar</span>`
      : sent
        ? `<span class="text-blue-500 text-xs">Tagihan terkirim</span>`
        : `<span class="text-red-500 text-xs">Belum dikirim</span>`;
    const dimmed = (sent || paid) ? 'opacity-50' : '';

    return `
      <div class="border border-gray-100 rounded-lg px-3 py-2.5 ${dimmed}">
        <div class="flex items-center justify-between mb-1">
          <div class="flex items-center gap-2">
            <input type="checkbox" class="m-chk rounded" value="${o.id}" ${(!sent && !paid) ? 'checked' : ''} onchange="updateModalTotal()">
            <span class="text-sm font-medium text-slate-700">${o.no_resi}</span>
            <span class="text-xs bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded">${via}</span>
          </div>
          <span class="text-sm font-semibold text-slate-700">Rp ${Number(o.total_fee).toLocaleString('id-ID')}</span>
        </div>
        <div class="flex items-center gap-3 pl-5 text-xs text-slate-400">
          <span>${o.date}</span>
          <span>·</span>
          <span>${o.description || '-'}</span>
          <span>·</span>
          ${statusTxt}
        </div>
      </div>`;
  }).join('') : '<p class="text-sm text-slate-400 text-center py-4">Tidak ada order ditemukan</p>';

  document.getElementById('m-total').textContent = 'Rp ' + total.toLocaleString('id-ID');
  updateMsgPreview();
}

function updateModalTotal() {
  const c = allData.find(x => x.id === currentCustId);
  if (!c) return;
  const checked = [...document.querySelectorAll('.m-chk:checked')].map(x => Number(x.value));
  const total   = c.orders.filter(o => checked.includes(o.id)).reduce((s, o) => s + Number(o.total_fee), 0);
  document.getElementById('m-total').textContent = 'Rp ' + total.toLocaleString('id-ID');
  updateMsgPreview();
}

function updateMsgPreview() {
  const c = allData.find(x => x.id === currentCustId);
  if (!c) return;
  const checked = [...document.querySelectorAll('.m-chk:checked')].map(x => Number(x.value));
  document.getElementById('m-preview').value = buildMsg(c, checked);
}

function copyMsg() {
  const ta = document.getElementById('m-preview');
  ta.select();
  try {
    document.execCommand('copy');
    showToast('Pesan berhasil di-copy!');
  } catch (_) {
    navigator.clipboard.writeText(ta.value).then(() => showToast('Pesan berhasil di-copy!'));
  }
}

// ============================================================
//  LOG
// ============================================================
function addLog(type, msg) {
  const ts  = new Date().toLocaleTimeString('id-ID');
  const entry = { type, msg, ts };
  logEntries.push(entry);

  const el  = document.getElementById('log-list');
  const div = document.createElement('div');
  div.className = 'log-enter flex items-start justify-between gap-2 text-xs rounded-lg px-3 py-2 ' + {
    success: 'bg-green-50 text-green-800',
    error:   'bg-red-50 text-red-700',
    info:    'bg-blue-50 text-blue-700',
  }[type] || 'bg-gray-50 text-gray-700';

  div.innerHTML = `<span class="flex-1 font-mono leading-relaxed">${msg}</span><span class="text-xs opacity-50 shrink-0">${ts}</span>`;
  el.appendChild(div);
  el.scrollTop = el.scrollHeight;
  document.getElementById('log-section').classList.remove('hidden');
}

function clearLog() {
  document.getElementById('log-list').innerHTML = '';
  logEntries = [];
}

function exportLog() {
  const lines = logEntries.map(e => `[${e.ts}] [${e.type.toUpperCase()}] ${e.msg}`).join('\n');
  const blob  = new Blob([lines], { type: 'text/plain' });
  const a     = document.createElement('a');
  a.href      = URL.createObjectURL(blob);
  a.download  = `log-tagihan-${new Date().toISOString().split('T')[0]}.txt`;
  a.click();
}

// ============================================================
//  UTILS
// ============================================================
function setLoading(v) {
  const icon = document.getElementById('load-icon');
  icon.className = v ? 'w-4 h-4 spin' : 'w-4 h-4';
  document.getElementById('btn-load').disabled = v;
}

function sleep(ms) { return new Promise(r => setTimeout(r, ms)); }

let toastTimer;
function showToast(msg) {
  const el = document.getElementById('toast');
  document.getElementById('toast-msg').textContent = msg;
  el.classList.remove('hidden');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.classList.add('hidden'), 3000);
}

// Tutup modal jika klik backdrop
document.getElementById('modal-overlay').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});
</script>
</body>
</html>