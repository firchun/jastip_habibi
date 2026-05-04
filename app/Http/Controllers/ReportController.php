<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Carton;
use App\Models\Order;
use App\Models\Orderstatus;
use App\Models\Subdivision;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

use PDF;
use DataTables;
use DB;

class ReportController extends Controller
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
    //
    public function cartonIndex()
    {
        $subdivisions = Subdivision::pluck('name', 'id');

        return view('pages/report/carton_index', [
            "subdivisions"         => $subdivisions
        ]);
    }

    public function carton($date, $type, $type_carton, $subdivision_id) // date, udara / laut, pengirim / tujuan, cabang
    {
        $cartons = Carton::with('transportation')
            ->with('subdivision')
            ->with('orderCartons.customer')
            ->with('orderCartons.statuses');

        if($type_carton == 1) {
            $cartons = $cartons->where('subdivision_id_from', $subdivision_id);  
        } elseif($type_carton == 2) {
            $cartons = $cartons->where('subdivision_id', $subdivision_id);  
        }

        $cartons = $cartons->where('date', $date)
            ->where('type', $type_carton)
            ->whereHas('transportation', function($q) use($type) {
                $q->where('type', '=', $type);
            })
            ->orderBy('date', 'ASC')
            ->orderBy('id', 'ASC')
            ->get();



        foreach($cartons as $key => $carton) {

            foreach($carton->orderCartons as $key_order => $order_carton) {

                $cartons[$key]->orderCartons[$key_order]->done = false;
    
                foreach($order_carton->statuses as $status) {

                    if($status->pivot->status_id == 7) {

                        $cartons[$key]->orderCartons[$key_order]->done = true;
                    }
                }
            }
        }
        



        $type_name = $type == 1? 'Udara': 'Laut';
        $type_carton_name = $type_carton == 1? 'Karton Pengirim': 'Karton Tujuan';
        $subdivision = Subdivision::find($subdivision_id);
     
        $pdf = PDF::loadview('pages/report/carton', 
            [
                'cartons' => $cartons, 
                'date' => $date, 
                'type_name' => $type_name, 
                'type_carton_name' => $type_carton_name, 
                'subdivision' => $subdivision
            ]
        );
        return $pdf->stream('report_carton_'.$date.'.pdf');


        /*
        return view('pages/report/carton', [
            'cartons' => $cartons, 
                'date' => $date, 
                'type_name' => $type_name, 
                'type_carton_name' => $type_carton_name, 
                'subdivision' => $subdivision
        ]);
        */
        
    }



    public function orderByDate()
    {
        $subdivisions = Subdivision::pluck('name', 'id');

        return view('pages/report/order', [
            "subdivisions"         => $subdivisions
        ]);
    }

    public function cartonreport(){
        return view('pages.report.cartons');
    }

    public function jastipreport(){
        return view('pages.report.jastip');
    }
   public function penerimaanreport(Request $request)
    {
        // $date = '2023-02-20';
        // $date = date('Y-m-d');
        
         $date = $request->input('tanggal', date('Y-m-d'));
         
        if (\Auth::user()->role == 2) {
            $order_status = Orderstatus::with(['user'])
                ->where('date', $date)
                ->whereIn('status_id', [7])
                ->where('user_id', \Auth::user()->id)
                ->orderBY('user_id', 'ASC')
                ->get();
            $cash = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('method_id', 1)
                    ->where('date', $date);
            })

                ->sum('total_fee');
            $transfer_jakarta = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('method_id', 2)
                    ->where('date', $date);
            })

                ->sum('total_fee');
            $transfer_merauke = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('method_id', 3)
                    ->where('date', $date);
            })->sum('total_fee');
            
            $bri = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('bank', 1)
                    ->where('date', $date);
            })->sum('total_fee');
            $bni = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('bank', 4)
                    ->where('date', $date);
            })->sum('total_fee');
            $bca = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('bank', 3)
                    ->where('date', $date);
            })->sum('total_fee');
            $mandiri = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('bank', 2)
                    ->where('date', $date);
            })->sum('total_fee');
            $qris = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('bank', 5)
                    ->where('date', $date);
            })->sum('total_fee');
            $tanpa_keterangan = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('method_id', null)
                    ->where('date', $date);
            })

                ->sum('total_fee');
        } else {
            $order_status = Orderstatus::with(['user'])
                ->where('date', $date)
                ->whereIn('status_id', [7])
                ->orderBY('user_id', 'ASC')
                ->get();
            $cash = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('method_id', 1)
                    ->where('date', $date);
            })

                ->sum('total_fee');
            $transfer_jakarta = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('method_id', 2)
                    ->where('date', $date);
            })

                ->sum('total_fee');
            $transfer_merauke = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('method_id', 3)
                    ->where('date', $date);
            })

                ->sum('total_fee');
                 $bri = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('bank', 1)
                    ->where('date', $date);
            })->sum('total_fee');
            $bni = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('bank', 4)
                    ->where('date', $date);
            })->sum('total_fee');
            $bca = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('bank', 3)
                    ->where('date', $date);
            })->sum('total_fee');
            $mandiri = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('bank', 2)
                    ->where('date', $date);
            })->sum('total_fee');
            $qris = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('bank', 5)
                    ->where('date', $date);
            })->sum('total_fee');
            $tanpa_keterangan = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('method_id', null)
                    ->where('date', $date);
            })

                ->sum('total_fee');
        }



        return view('pages.report.penerimaan', [
            'order_status' => $order_status,
            'cash' => $cash,
            'transfer_jakarta' => $transfer_jakarta,
            'transfer_merauke' => $transfer_merauke,
            'tanpa_keterangan' => $tanpa_keterangan,
            'bri'=> $bri,
            'bni'=>$bni,
            'mandiri'=>$mandiri,
            'bca'=>$bca,
            'qris'=>$qris,
        ]);
    }
     public function kurirreport()
    {
        
        // $date = '2023-02-20';
        $date = date('Y-m-d');
        if (\Auth::user()->role == 5) {
            $order_status = Orderstatus::with(['user'])
                ->where('date', $date)
                ->whereIn('status_id', [7])
                ->where('user_id', \Auth::user()->id)
                ->orderBY('user_id', 'ASC')
                ->get();
            $cash = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('method_id', 1)
                    ->where('date', $date);
            })

                ->sum('total_fee');
            $transfer_jakarta = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('method_id', 2)
                    ->where('date', $date);
            })

                ->sum('total_fee');
            $transfer_merauke = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('method_id', 3)
                    ->where('date', $date);
            })

                ->sum('total_fee');
            $tanpa_keterangan = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('user_id', \Auth::user()->id)
                    ->where('method_id', null)
                    ->where('date', $date);
            })

                ->sum('total_fee');
        } else if (\Auth::user()->role == 1 || \Auth::user()->role == 3) {
            $order_status = Orderstatus::with(['user'])
                ->where('date', $date)
                ->whereIn('status_id', [7])
                ->whereIn('id', function ($query) use ($date) {
                    $query->select('user_id')
                        ->from('users')
                        ->where('role', 5);
                })
                ->orderBY('user_id', 'ASC')
                ->get();
            $cash = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('method_id', 1)
                    ->where('date', $date)
                    ->whereIn('id', function ($query) use ($date) {
                        $query->select('user_id')
                            ->from('users')
                            ->where('role', 5);
                    });
            })

                ->sum('total_fee');
            $transfer_jakarta = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('method_id', 2)
                    ->where('date', $date)
                    ->whereIn('id', function ($query) use ($date) {
                        $query->select('user_id')
                            ->from('users')
                            ->where('role', 5);
                    });
            })

                ->sum('total_fee');
            $transfer_merauke = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('method_id', 3)
                    ->where('date', $date)
                    ->whereIn('id', function ($query) use ($date) {
                        $query->select('user_id')
                            ->from('users')
                            ->where('role', 5);
                    });
            })

                ->sum('total_fee');
            $tanpa_keterangan = Order::whereIn('id', function ($query) use ($date) {
                $query->select('order_id')
                    ->from('order_status')
                    ->where('status_id', [5])
                    ->where('method_id', null)
                    ->where('date', $date)
                    ->whereIn('id', function ($query) use ($date) {
                        $query->select('user_id')
                            ->from('users')
                            ->where('role', 5);
                    });
            })

                ->sum('total_fee');
        }

        return view('pages.report.kurir', [
            'order_status' => $order_status,
            'cash' => $cash,
            'transfer_jakarta' => $transfer_jakarta,
            'transfer_merauke' => $transfer_merauke,
            'tanpa_keterangan' => $tanpa_keterangan,
        ]);
    }


   public function jastipdatatable(Request $request)
    {
        /**
         * Superadmin bisa melihat semua carton
         * Admin pusat hanya bisa melihat carton pusat
         * Admin cabang bisa melihat carton cabang dia dan pusat
         * 
         * - opsi 1. munculkan semua karton (pusat cabang) ketika detail untuk karton pusat hanya munculkan list order yang engga ada di karton cabang
         *   jika semua order dalam karton pusat ada di karton cabang, kasih tanda disable (atau mungkin jangan munculkan)
         *
         */

        $start = isset($request->started) ? $request->started : null;
        $end = isset($request->end) ? $request->end : null;
        // $start = '2022-12-01';
        // $end = '2022-12-01';
        $transport = isset($request->transport) ? $request->transport : null;
        $diambil = isset($request->diambil) ? $request->diambil : null;
        // $bayar = '2';
        $bayar = isset($request->bayar) ? $request->bayar : null;
        $ruteawal = isset($request->ruteawal) ? $request->ruteawal : null;
        $ruteakhir = isset($request->ruteakhir) ? $request->ruteakhir : null;
        $tipebayar = isset($request->tipebayar) ? $request->tipebayar : null;
        $orders = Order::with('subdivision')
            ->with('customer')
            ->with('orderCartons')
            ->with('orderFees')
             ->with('orderCartons.Transportation')
            ->with('statuses')
            ->with('order_status')
            ->with('order_status.user');
        if ($start != null && $end != null) {
            $orders = $orders->whereBetween('date', [$start, $end]);
        }
        if ($transport != 0) {
            $orders = $orders->where('transportation_type', $transport);
        }
        if ($ruteawal != 0) {
            $orders = $orders->where('subdivision_id_from', $ruteawal);
        }
        if ($ruteawal != 0) {
            $orders = $orders->where('subdivision_id_from', $ruteawal);
        }
        if ($ruteakhir != 0) {
            $orders = $orders->where('subdivision_id', $ruteakhir);
        }
        if ($tipebayar != 0) {
            $orders = $orders->whereIn('id', function ($query) use ($tipebayar) {
                $query->select('order_id')->from('fee_order')->whereIn('fee_id', [$tipebayar]);
            });
        }

        //pengambilan
        if ($diambil == '1') {

            // belum di ambil

            $orders = $orders->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            });
        } elseif ($diambil == '2') {

            // sudah di ambil

            $orders = $orders->whereIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            });
        }
        //pembayaran
        if ($bayar == '1') {

            // belum di bayar

            $orders = $orders->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [5]);
            });
        } elseif ($bayar == '2') {

            // sudah di bayar

            $orders = $orders->whereIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [5]);
            });
        }
        $orders = $orders->orderBy('date', 'DESC')->get();
        return DataTables::of($orders)->make(true);
    }
    function pembayaranreport(){
        $subdivisions = Subdivision::pluck('name', 'id');

        return view('pages/report/pembayaran', [
            "subdivisions"         => $subdivisions
        ]);
    }

    function pembayarandatatable(request $request){
        $start = isset($request->started)?$request->started:null;
        $end = isset($request->end)?$request->end:null;
        $data = User::selectRaw('users.id, users.name as nama, orders.no_resi, order_status.date, sum(total_fee) as total');
        if($start != null && $end != null) {
            $data->leftJoin('order_status', function($join) use ($start,$end)
                         {
                             $join->on('users.id', '=', 'order_status.user_id');
                             $join->on('order_status.status_id','=',DB::raw("5"));
                             $join->whereBetween('order_status.date', [$start, $end]);
                         });
        } else {
            $data->leftJoin('order_status', function($join) use ($start,$end)
                         {
                             $join->on('users.id', '=', 'order_status.user_id');
                             $join->on('order_status.status_id','=',DB::raw("5"));
                         });
        }
        
        $datas = $data->leftJoin('orders','order_status.order_id','=','orders.id')->groupBy('users.id')->orderBy('order_status.date', 'DESC')->get();
        return DataTables::of($datas)->make(true);
    }
}
