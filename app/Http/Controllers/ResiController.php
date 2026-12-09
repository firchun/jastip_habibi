<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\ProofPayment;
use DB;
use App\Models\OrderFoto;

class ResiController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('resi');
    }
    // public function paket($resi)
    // {
    //     return view('paket', ['resi' => $resi]);
    // }
   public function getStatusIconsByResi($no_resi)
        {
            $statusIds = DB::table('orders')
                ->join('order_status', 'order_status.order_id', '=', 'orders.id')
                ->where('orders.no_resi', $no_resi)
                ->select('order_status.status_id')
                ->distinct()
                ->pluck('status_id')
                ->toArray();
            
            if (in_array(2, $statusIds) && !in_array(3, $statusIds)) {
                $statusIds[] = 3;
            }
        
            $statusList = [
                1 => 'Input',
                2 => 'Pengemasan',
                3 => 'Pengiriman',
                4 => 'Sampai',
                5 => 'Pembayaran',
                6 => 'Siap Diambil',
                7 => 'Sudah Diambil',
            ];
        
            $maxStatus = !empty($statusIds) ? max($statusIds) : 0;
            $statusMap = [];
            foreach ($statusList as $id => $name) {
                $statusMap[] = [
                    'id' => $id,
                    'name' => $name,
                    'done' => in_array($id, $statusIds),
                ];
            }
        
            return response()->json([
                'success' => true,
                'data' => $statusMap,
            ]);
        }
    public function paket($resi)
    {
        $order = Order::where('no_resi', $resi)->first();
            if (!$order) {
            return redirect()->back()->with('error', 'Nomor resi tidak ditemukan.');
        }
       
        $point = ProofPayment::where('customer_id',$order->customer_id)->sum('point');
        // dd($resi, $order);
        $lima_bulan_terakhir = Carbon::now()->subMonths(2)->format('Y-m-d');
        // dd($lima_bulan_terakhir);
        $sampai = Order::where('customer_id', $order->customer_id ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {

                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            })->whereIn('id', function ($query) {

                $query->select('order_id')->from('order_status')->whereIn('status_id', [4]);
            })->get();

        $pengiriman = Order::where('customer_id', $order->customer_id ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {

                $query->select('order_id')->from('order_status')->whereIn('status_id', [4]);
            })->get();
            $belum_bayar = Order::where('customer_id', $order->customer_id ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [5]);
            })
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('proof_payments')->whereIn('is_verified', [1]);
            })
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('proof_payments')->whereIn('is_verified', [0]);
            })
            ->get();
            
            //status
             $statuses = DB::table('orders')
                    ->join('order_status', 'order_status.order_id', '=', 'orders.id')
                    ->join('statuses', 'statuses.id', '=', 'order_status.status_id')
                    ->join('users', 'users.id', '=', 'order_status.user_id')
                    ->select('order_status.*', 'users.name', 'statuses.name as status_name')
                    ->where('orders.no_resi', $resi)
                    ->orderBy('order_status.status_id')
                    ->get();
            
               
                foreach ($statuses as $status) {
                    $status->fotos = OrderFoto::where('order_id', $status->order_id)
                     ->whereDate('updated_at', '=', date('Y-m-d', strtotime($status->updated_at)))
                    ->get();
                }
                
                
        $data = [
            'order' => $order,
            'resi' => $resi,
            'sampai' => $sampai,
            'pengiriman' => $pengiriman,
             'belum_bayar' => $belum_bayar,
             'point'=>$point,
             'data'=> $statuses,
        ];
        return view('paket2', $data);
    }

    public function paketNew($resi)
    {
        $order = Order::where('no_resi', $resi)->first();
        if (!$order) {
            return redirect()->back()->with('error', 'Nomor resi tidak ditemukan.');
        }

        $point = ProofPayment::where('customer_id', $order->customer_id)->sum('point');
        $lima_bulan_terakhir = Carbon::now()->subMonths(2)->format('Y-m-d');

        $sampai = Order::where('customer_id', $order->customer_id ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            })->whereIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [4]);
            })->get();

        $pengiriman = Order::where('customer_id', $order->customer_id ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [4]);
            })->get();

        $belum_bayar = Order::where('customer_id', $order->customer_id ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [5]);
            })
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('proof_payments')->whereIn('is_verified', [1]);
            })
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('proof_payments')->whereIn('is_verified', [0]);
            })
            ->get();

        $statuses = DB::table('orders')
            ->join('order_status', 'order_status.order_id', '=', 'orders.id')
            ->join('statuses', 'statuses.id', '=', 'order_status.status_id')
            ->join('users', 'users.id', '=', 'order_status.user_id')
            ->select('order_status.*', 'users.name', 'statuses.name as status_name')
            ->where('orders.no_resi', $resi)
            ->orderBy('order_status.status_id')
            ->get();

        foreach ($statuses as $status) {
            $status->fotos = OrderFoto::where('order_id', $status->order_id)
                ->whereDate('updated_at', '=', date('Y-m-d', strtotime($status->updated_at)))
                ->get();
        }

        $data = [
            'order' => $order,
            'resi' => $resi,
            'sampai' => $sampai,
            'pengiriman' => $pengiriman,
            'belum_bayar' => $belum_bayar,
            'point' => $point,
            'data' => $statuses,
        ];

        return view('paket-new', $data);
    }
     public function paketLama($resi)
    {
        $order = Order::where('no_resi', $resi)->first();
            if (!$order) {
            return redirect()->back()->with('error', 'Nomor resi tidak ditemukan.');
        }
       
        $point = ProofPayment::where('customer_id',$order->customer_id)->sum('point');
        // dd($resi, $order);
        $lima_bulan_terakhir = Carbon::now()->subMonths(2)->format('Y-m-d');
        // dd($lima_bulan_terakhir);
        $sampai = Order::where('customer_id', $order->customer_id ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {

                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            })->whereIn('id', function ($query) {

                $query->select('order_id')->from('order_status')->whereIn('status_id', [4]);
            })->get();

        $pengiriman = Order::where('customer_id', $order->customer_id ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {

                $query->select('order_id')->from('order_status')->whereIn('status_id', [4]);
            })->get();
            $belum_bayar = Order::where('customer_id', $order->customer_id ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [5]);
            })
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('proof_payments')->whereIn('is_verified', [1]);
            })
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('proof_payments')->whereIn('is_verified', [0]);
            })
            ->get();
            
            //status
             $statuses = DB::table('orders')
                    ->join('order_status', 'order_status.order_id', '=', 'orders.id')
                    ->join('statuses', 'statuses.id', '=', 'order_status.status_id')
                    ->join('users', 'users.id', '=', 'order_status.user_id')
                    ->select('order_status.*', 'users.name', 'statuses.name as status_name')
                    ->where('orders.no_resi', $resi)
                    ->orderBy('order_status.status_id')
                    ->get();
            
               
                foreach ($statuses as $status) {
                    $status->fotos = OrderFoto::where('order_id', $status->order_id)
                     ->whereDate('updated_at', '=', date('Y-m-d', strtotime($status->updated_at)))
                    ->get();
                }
                
                
        $data = [
            'order' => $order,
            'resi' => $resi,
            'sampai' => $sampai,
            'pengiriman' => $pengiriman,
             'belum_bayar' => $belum_bayar,
             'point'=>$point,
             'data'=> $statuses,
        ];
        return view('paket', $data);
    }
    public function tutor()
    {
        return view('tutor');
    }
    public function getCustomerOrder($id_customer){
        $lima_bulan_terakhir = Carbon::now()->subMonths(2)->format('Y-m-d');
        // dd($lima_bulan_terakhir);
        $sampai = Order::where('customer_id', $id_customer ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {

                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            })->whereIn('id', function ($query) {

                $query->select('order_id')->from('order_status')->whereIn('status_id', [4]);
            })->get();

        $pengiriman = Order::where('customer_id', $id_customer ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {

                $query->select('order_id')->from('order_status')->whereIn('status_id', [4]);
            })->get();
        $belum_bayar = Order::where('customer_id',$id_customer ?? 0)
            ->where('date', '>=', $lima_bulan_terakhir)
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [5]);
            })
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('proof_payments')->whereIn('is_verified', [1]);
            })
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('proof_payments')->whereIn('is_verified', [0]);
            })
            ->get();
        $data = [
            'telah sampai' => $sampai,
            'dalam pengiriman' => $pengiriman,
            'menunggu pembayaran'=>$belum_bayar,
        ];
        return response()->json($data);
    }
}
