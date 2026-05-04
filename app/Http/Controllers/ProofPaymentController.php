<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\ProofPayment;
use DataTables;
use App\Jobs\UploadImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProofPaymentController extends Controller
{
      public function __construct()
    {
        // Ambil user yang sedang login
        $user = Auth::user();
    
        // Periksa jika user ada dan role tidak termasuk dalam 1, 2, 3, 4, atau 5
        if ($user && !in_array($user->role, [1, 2, 3])) {
            Auth::logout(); // Logout user
            redirect('/login')->with('error', 'Anda tidak memiliki akses.'); // Redirect ke halaman login dengan pesan error
        }
    }
    public function index()
    {
        //lakukan pengecekan yang tidak terupload di google drive
        $gagal_upload = ProofPayment::where('is_verified',0)->whereNull('foto_url')->get();
        $berhasil_upload = ProofPayment::where('is_verified', 1)->whereNotNull('foto_url')->get();
        foreach($berhasil_upload as $item){
            if ($item->foto_url) {
                // Ambil nama file dari foto_url
                $foto = $item->foto;
                $foto_name = basename($foto); // Mendapatkan nama file dari URL
                
                // Tentukan path lokal file yang akan dihapus
                $foto_path = public_path('img/fotos/' . $foto_name);
                
                // Hapus file jika ada
                if (file_exists($foto_path)) {
                    unlink($foto_path); // Hapus file dari path lokal
                    
                }
            }
        }
       foreach ($gagal_upload as $item) {
            try {
                // Misalkan foto_name diambil dari kolom 'foto' pada model ProofPayment
                $foto_name = $item->foto; // Sesuaikan dengan nama kolom yang tepat
                
                // Buat path lengkap ke file yang sudah dipindahkan
                $foto_path = public_path('img/fotos/' . $foto_name);
                
                // Periksa apakah file ada di path yang telah ditentukan
                if (file_exists($foto_path)) {
                    // Ambil data gambar sebagai konten biner menggunakan file_get_contents
                    $img_data = file_get_contents($foto_path);
        
                    // Lakukan upload ke Google Drive
                    Storage::disk('google')->put($foto_name, $img_data, 'public');
        
                    // Ambil URL dari file yang diupload
                    $url = Storage::disk('google')->url($foto_name);
        
                    // Update foto_url pada ProofPayment
                    $item->foto_url = $url;
                    $item->save();
        
                    // echo "Foto dengan ID " . $item->id . " berhasil diupload ke Google Drive.\n";
                } else {
                    // dd("File gambar tidak ditemukan: " . $foto_path . "\n");
                }
            } catch (\Exception $e) {
                // Tangani error jika terjadi
                // echo "Gagal mengupload foto dengan ID " . $item->id . " ke Google Drive: " . $e->getMessage() . "\n";
                // Log::error("Gagal mengupload foto dengan ID {$item->id} ke Google Drive: " . $e->getMessage());
            }
        }

        
        $data = [
            'proof_payment' => ProofPayment::with(['customer', 'order'])->where('is_verified', 0)->get(),
        ];
        return view('pages/proof_payment/index', $data);
    }
    public function points(){
        $results = ProofPayment::select(
            'customers.id AS customer_id',
            'customers.name AS customer_name',
            DB::raw('SUM(proof_payments.point) AS total_points')
        )
        ->with('customer') // Menggunakan eager loading untuk model Customer
        ->join('customers', 'proof_payments.customer_id', '=', 'customers.id')
        ->groupBy('customers.id', 'customers.name')
        ->orderByDesc('total_points')
        ->get();
        
         $data = [
            'points' =>  $results,
        ];
        return view('pages/proof_payment/point', $data);
    }
    public function resetPoint(Request $request, $customer_id)
    {
        // Ambil semua data proof payment untuk customer_id dan yang sudah diverifikasi
        $data = ProofPayment::where('customer_id', $customer_id)
                            ->where('is_verified', 1)
                            ->where('point','!=',0)
                            ->get();
    
        // Hitung total point dari semua proof payment yang sudah diverifikasi
        $total_point = ProofPayment::where('customer_id', $customer_id)
                                   ->where('is_verified', 1)
                                   ->sum('point');
    
        // Ambil data pertama proof payment untuk customer_id dan yang sudah diverifikasi
        $first_data = ProofPayment::where('customer_id', $customer_id)
                                  ->where('is_verified', 1)
                                  ->first();
    
        // Periksa input jumlah_point dari request
        $point = $request->input('jumlah_point', 0);
    
        // Habiskan semua point pada setiap data proof payment
        foreach ($data as $item) {
            $item->point = 0;
            $item->save();
        }
    
        // Tambahkan sisa point ke data pertama proof payment
        if ($first_data) {
            $first_data->point = $total_point - $point;
            $first_data->save();
        }
    
        // Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Point customer  berhasil direset.');
    }

    public function customerOrder($customer_id)
    {
        $lima_bulan_terakhir = Carbon::now()->subMonths(4)->format('Y-m-d');
        $orders =  Order::where('customer_id', $customer_id ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {

                $query->select('order_id')->from('order_status')->whereIn('status_id', [5]);
            })->get();

        return Datatables::of($orders)->make(true);
    }
    public function simpanFoto($img, $milliseconds, $urutan)
    {
        $namaFile =  $milliseconds . '_' . $urutan . '.' . $img->getClientOriginalExtension();
        // $img->storeAs('img/fotos/', $namaFile, 'public');
        $img->move(public_path('img/fotos'), $namaFile);
        return $namaFile;
    }
   public function simpanFoto2($img, $milliseconds, $urutan)
        {
            // Mendapatkan ekstensi file
            $ext = $img->getClientOriginalExtension();
        
            // Membaca data file gambar sebagai base64
            $imgData = base64_encode(file_get_contents($img));
        
            // Menyimpan file gambar ke direktori lokal
            $namaFile =  $milliseconds . '_' . $urutan . '.' . $ext;
            $img->move(public_path('img/fotos'), $namaFile);
        
            // Mengirimkan tugas ke antrian dengan data yang sudah di-decode
            UploadImage::dispatch($namaFile, $imgData, 'proof_payments')->delay(now()->addSeconds(2));
            
            return $namaFile;
        }
    public function storeProofPayment(Request $request)
    {
        $milliseconds = round(microtime(true) * 1000);
        $message = 'Gagal menyimpan data';
        $alert  = 'alert-danger';
        // $foto_bukti  = $request->file('foto_bukti');
        $customer_id = $request->input('customer_id');
        $bank = $request->input('bank');
        $order_id = $request->input('order_id');
        // $foto = null;
        if ($request->hasFile('foto_bukti') == null || $request->hasFile('foto_bukti') == '') {
            $message = 'foto wajib diupload';
            $alert  = 'alert-danger';
            return response()->json(['alert' => $alert, 'message' => $message]);
        }
        // $foto = $this->simpanFoto($request->file('foto_bukti'), $milliseconds, 2);
        $foto = $foto_pembayaran = $this->simpanFoto2($request->file('foto_bukti'), $milliseconds, 2);
        if ($request->hasFile('foto_bukti') && $foto != null) {
            foreach ($request->order_id as $order_id) {
                
                $cek_pembayaran_sebelumnya = ProofPayment::where('order_id',$order_id);
                
                if($cek_pembayaran_sebelumnya->where('is_verified',0)->count() != 0){
                    $alert  = 'alert-warning';
                    $message = 'Pembayaran pada paket sedang menunggu verifikasi';
                }elseif($cek_pembayaran_sebelumnya->where('is_verified',1)->count() != 0){
                     $alert  = 'alert-warning';
                    $message = 'Paket ini telah dibayar';
                }else{
                    
                $proof_payment = new ProofPayment();
                $proof_payment->customer_id = $customer_id;
                $proof_payment->order_id = $order_id;
                $proof_payment->foto =  $foto;
                $proof_payment->bank =  $bank;

                    if ($proof_payment->save()) {
                        $alert  = 'alert-success';
                        $message = 'berhasil menyimpan data';
                    }
                }
            }
        }
        return response()->json(['alert' => $alert, 'message' => $message]);
    }
    public function verifikasi($id)
    {
        $proof = ProofPayment::find($id);
        $proof->is_verified = 1;
        $proof->user_id = Auth::user()->id;
        $proof->save();
        
        $order = DB::table('orders')->where('id',$proof->order_id)->first();
        // $check_proof =  DB::table('order_status')->where('order_id',$proof->order_id)->where('status_id',5)->count();
        // if($check_proof==0){
            DB::table('order_status')->insert([
                'user_id' => Auth::user()->id,
                'order_id' => $proof->order_id,
                'status_id' => 5,
                'date' => date('Y-m-d'),
                'foto' => $proof->foto,
                'method_id' => 2,
                'bank' => $proof->bank,
                'foto_url' => $proof->foto_url,
                'description' => 'Pembayaran dikonfirmasi',
            ]);
            return redirect()->back()->with('success', 'Verifikasi pembayaran berhasil, silahkan cek kembali ');
        // } else {
        //     return redirect()->back()->with('error', 'Verifikasi pembayaran gagal. Pembayaran sudah dikonfirmasi sebelumnya.');
        // }
    }
    public function reject($id)
    {
        $proof = ProofPayment::find($id);
        $proof->is_verified = 2;
        $proof->user_id = Auth::user()->id;
        $proof->save();
        return redirect()->back();
    }
}
