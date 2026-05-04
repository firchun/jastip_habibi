<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\Orderstatus;
use App\Models\Subdivision;
use App\Models\Transportation;
use App\Models\OrderDeleted;
use App\Models\User;
use App\Models\Status;
use App\Models\Carton;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PagesController extends Controller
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
         $date_start = now()->subMonths(6)->format('Y-m-d');
        $date_end   = now()->format('Y-m-d');
        
        // belum kirim tagihan
        $unBilledOrders = \App\Models\Order::where('is_send_bill', 0)
            ->whereBetween('date', [$date_start, $date_end])
            ->whereDoesntHave('statuses', function($q) {
                $q->whereIn('status_id', [5, 6, 7]);
            })
            ->count();
        
        $unBilledCustomers = \App\Models\Customer::whereHas('orders', function($q)  use ($date_start, $date_end){
            $q->where('is_send_bill', 0)
              ->whereBetween('date', [$date_start, $date_end])
              ->whereDoesntHave('statuses', function($s) {
                  $s->whereIn('status_id', [5, 6, 7]);
              });
        })
        ->count();

       
        // end grafik harian
        $month = now()->format('m');
        $year = date('Y');
       
        $page_title = 'Dashboard';
        $page_description = '';
        $customers = Customer::all()->count();
        $subdivision = Subdivision::all()->count();
        $division = Subdivision::all();
        $users = User::all()->where('role', '<', '4')->count();
        $transportation = Transportation::all()->count();
        $orders_udara = Order::where('transportation_type', [1])->count();
        $orders_laut = Order::where('transportation_type', [2])->count();
       
        return view(
            'pages.dashboard',
            compact(
                'page_title',
                'page_description',
                'customers',
                'subdivision',
                'users',
                'transportation',
                'division',
                'month',
                'unBilledOrders',
                'unBilledCustomers' 
            )
        );
    }
   public function getOpnameSelisih()
    {
        $dateStart     = now()->subMonths(4)->startOfDay()->format('Y-m-d');
        $dateEnd       = now()->endOfDay()->format('Y-m-d');
        $batasLaut     = now()->subDays(70)->format('Y-m-d');
        $batasUdara    = now()->subDays(30)->format('Y-m-d');
        $batasKarton   = now()->subDays(30)->format('Y-m-d H:i:s'); // 1 bulan
    
        // Order belum diterima (belum status_id 7) dalam 4 bulan terakhir
        $ordersBelumDiterima = Order::whereDoesntHave('statuses', function($q) {
                $q->whereIn('status_id', [7]);
            })
            ->whereBetween('date', [$dateStart, $dateEnd])
            ->with(['customer', 'statuses' => function($q) {
                $q->where('status_id', [2,5])->orderBy('created_at', 'desc');
            }])
            ->get(['id', 'date', 'no_resi', 'customer_id', 'total_fee', 'transportation_type']);
    
        // Order yang sudah ada di opname dalam 4 bulan terakhir
        $opnameOrderIds = \App\Models\OrderOpname::whereBetween('created_at', [$dateStart, $dateEnd])
            ->pluck('order_id')
            ->toArray();
    
        // Selisih: order belum diterima yang TIDAK ada di opname
        $selisih = $ordersBelumDiterima->filter(function($order) use ($opnameOrderIds, $batasLaut, $batasUdara, $batasKarton) {
            
            // Jika sudah ada di opname, skip
            if (in_array($order->id, $opnameOrderIds)) {
                return false;
            }
    
            // Jika laut dan tanggal order lebih dari 70 hari lalu, skip
            if ($order->transportation_type == 2 && $order->date < $batasLaut) {
                return false;
            }
    
            // Jika udara dan tanggal order lebih dari 30 hari lalu, skip
            if ($order->transportation_type == 1 && $order->date < $batasUdara) {
                return false;
            }
    
            // Cek status_id 2 (pengemasan karton) terakhir
            // Jika ada dan baru diinsert dalam 1 bulan terakhir, skip
            $lastKarton = $order->statuses->where('status_id', 2)->first(); // sudah di-sort desc
            if ($lastKarton && $lastKarton->pivot->created_at >= $batasKarton) {
                return false;
            }
    
            return true;
    
        })->values();
    
        return response()->json([
            'total' => $selisih->count(),
             'fee'   => $selisih->filter(function($o) {
                    return !$o->statuses->contains('status_id', 5);
                })->sum('total_fee'),
            'data'  => $selisih->map(function($o) {
                return [
                    'id'                  => $o->id,
                    'date'                => $o->date,
                    'no_resi'             => $o->no_resi,
                    'customer_name'       => $o->customer->name ?? '-',
                    'total_fee'           => $o->total_fee,
                    'transportation_type' => $o->transportation_type == 1 ? 'Udara' : 'Laut',
                ];
            }),
        ]);
    }

    /**
     * Demo methods below
     */

    // Datatables
    public function datatables()
    {
        $page_title = 'Datatables';
        $page_description = 'This is datatables test page';

        return view('pages.datatables', compact('page_title', 'page_description'));
    }

    // KTDatatables
    public function ktDatatables()
    {
        $page_title = 'KTDatatables';
        $page_description = 'This is KTdatatables test page';

        return view('pages.ktdatatables', compact('page_title', 'page_description'));
    }

    // Select2
    public function select2()
    {
        $page_title = 'Select 2';
        $page_description = 'This is Select2 test page';

        return view('pages.select2', compact('page_title', 'page_description'));
    }

    // jQuery-mask
    public function jQueryMask()
    {
        $page_title = 'jquery-mask';
        $page_description = 'This is jquery masks test page';

        return view('pages.jquery-mask', compact('page_title', 'page_description'));
    }

    // custom-icons
    public function customIcons()
    {
        $page_title = 'customIcons';
        $page_description = 'This is customIcons test page';

        return view('pages.icons.custom-icons', compact('page_title', 'page_description'));
    }

    // flaticon
    public function flaticon()
    {
        $page_title = 'flaticon';
        $page_description = 'This is flaticon test page';

        return view('pages.icons.flaticon', compact('page_title', 'page_description'));
    }

    // fontawesome
    public function fontawesome()
    {
        $page_title = 'fontawesome';
        $page_description = 'This is fontawesome test page';

        return view('pages.icons.fontawesome', compact('page_title', 'page_description'));
    }

    // lineawesome
    public function lineawesome()
    {
        $page_title = 'lineawesome';
        $page_description = 'This is lineawesome test page';

        return view('pages.icons.lineawesome', compact('page_title', 'page_description'));
    }

    // socicons
    public function socicons()
    {
        $page_title = 'socicons';
        $page_description = 'This is socicons test page';

        return view('pages.icons.socicons', compact('page_title', 'page_description'));
    }

    // svg
    public function svg()
    {
        $page_title = 'svg';
        $page_description = 'This is svg test page';

        return view('pages.icons.svg', compact('page_title', 'page_description'));
    }

    // Quicksearch Result
    public function quickSearch()
    {
        return view('layout.partials.extras._quick_search_result');
    }





    /**
     * Api
     */

    public function getChartYear2021()
    {
        $tahun = 2021;
        // $year = date('Y');
        $data_total = [];
        $data_done = [];
        $data_notdone = [];
        //laut
        $data_done_laut = [];
        $data_notdone_laut = [];
        //udara
        $data_done_udara = [];
        $data_notdone_udara = [];


        $data_rev_total = [];
        $data_rev_done = [];
        $data_rev_notdone = [];
        //laut
        $data_rev_done_laut = [];
        $data_rev_notdone_laut = [];
        //udara
        $data_rev_done_udara = [];
        $data_rev_notdone_udara = [];


        for ($month = 1; $month <= 12; $month++) {


            $order_total_count = Order::whereYear('date', '=', $tahun)
                ->whereMonth('date', '=', $month);

            array_push($data_total, $order_total_count->count());

            // total

            $order_done_count = Order::whereYear('date', '=', $tahun)
                ->whereMonth('date', '=', $month)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_done, $order_done_count->count());

            //laut done

            $order_done_count_laut = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [2])
                ->whereMonth('date', '=', $month)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_done_laut, $order_done_count_laut->count());

            //udara done
            $order_done_count_udara = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [1])
                ->whereMonth('date', '=', $month)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_done_udara, $order_done_count_udara->count());


            // total
            $order_notdone_count = Order::whereYear('date', '=', $tahun)
                ->whereMonth('date', '=', $month)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_notdone, $order_notdone_count->count());

            // laut not done
            $order_notdone_count_laut = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [2])
                ->whereMonth('date', '=', $month)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_notdone_laut, $order_notdone_count_laut->count());

            //udara not done
            $order_notdone_count_udara = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [1])
                ->whereMonth('date', '=', $month)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });


            array_push($data_notdone_udara, $order_notdone_count_udara->count());



            /**
             * Revenue
             */
            array_push($data_rev_total, $order_total_count->sum('postal_fee'));
            array_push($data_rev_done, $order_done_count->sum('postal_fee'));
            array_push($data_rev_done_laut, $order_done_count_laut->sum('postal_fee'));
            array_push($data_rev_done_udara, $order_done_count_udara->sum('postal_fee'));
            array_push($data_rev_notdone, $order_notdone_count->sum('postal_fee'));
            array_push($data_rev_notdone_laut, $order_notdone_count_laut->sum('postal_fee'));
            array_push($data_rev_notdone_udara, $order_notdone_count_udara->sum('postal_fee'));
        }

        $data = [
            'data_total'    => $data_total,
            'data_done'     => $data_done,
            'data_notdone'  => $data_notdone,
            'data_done_laut'     => $data_done_laut,
            'data_notdone_laut'  => $data_notdone_laut,
            'data_done_udara'     => $data_done_udara,
            'data_notdone_udara'  => $data_notdone_udara,
            'data_rev_total'    => $data_rev_total,
            'data_rev_done' => $data_rev_done,
            'data_rev_notdone'  => $data_rev_notdone,
            'data_rev_done_laut' => $data_rev_done_laut,
            'data_rev_notdone_laut'  => $data_rev_notdone_laut,
            'data_rev_done_udara' => $data_rev_done_udara,
            'data_rev_notdone_udara'  => $data_rev_notdone_udara,
        ];
        return response()->json(['success' => true, 'data' => $data]);
    }
    public function getChartYear2022()
    {
        $tahun = 2022;
        // $year = date('Y');
        $data_total = [];
        $data_done = [];
        $data_notdone = [];
        //laut
        $data_done_laut = [];
        $data_notdone_laut = [];
        //udara
        $data_done_udara = [];
        $data_notdone_udara = [];


        $data_rev_total = [];
        $data_rev_done = [];
        $data_rev_notdone = [];
        //laut
        $data_rev_done_laut = [];
        $data_rev_notdone_laut = [];
        //udara
        $data_rev_done_udara = [];
        $data_rev_notdone_udara = [];


        for ($month = 1; $month <= 12; $month++) {


            $order_total_count = Order::whereYear('date', '=', $tahun)
                ->whereMonth('date', '=', $month);

            array_push($data_total, $order_total_count->count());

            // total

            $order_done_count = Order::whereYear('date', '=', $tahun)
                ->whereMonth('date', '=', $month)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_done, $order_done_count->count());

            //laut done

            $order_done_count_laut = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [2])
                ->whereMonth('date', '=', $month)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_done_laut, $order_done_count_laut->count());

            //udara done
            $order_done_count_udara = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [1])
                ->whereMonth('date', '=', $month)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_done_udara, $order_done_count_udara->count());


            // total
            $order_notdone_count = Order::whereYear('date', '=', $tahun)
                ->whereMonth('date', '=', $month)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_notdone, $order_notdone_count->count());

            // laut not done
            $order_notdone_count_laut = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [2])
                ->whereMonth('date', '=', $month)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_notdone_laut, $order_notdone_count_laut->count());

            //udara not done
            $order_notdone_count_udara = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [1])
                ->whereMonth('date', '=', $month)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });


            array_push($data_notdone_udara, $order_notdone_count_udara->count());



            /**
             * Revenue
             */
            array_push($data_rev_total, $order_total_count->sum('postal_fee'));
            array_push($data_rev_done, $order_done_count->sum('postal_fee'));
            array_push($data_rev_done_laut, $order_done_count_laut->sum('postal_fee'));
            array_push($data_rev_done_udara, $order_done_count_udara->sum('postal_fee'));
            array_push($data_rev_notdone, $order_notdone_count->sum('postal_fee'));
            array_push($data_rev_notdone_laut, $order_notdone_count_laut->sum('postal_fee'));
            array_push($data_rev_notdone_udara, $order_notdone_count_udara->sum('postal_fee'));
        }

        $data = [
            'data_total'    => $data_total,
            'data_done'     => $data_done,
            'data_notdone'  => $data_notdone,
            'data_done_laut'     => $data_done_laut,
            'data_notdone_laut'  => $data_notdone_laut,
            'data_done_udara'     => $data_done_udara,
            'data_notdone_udara'  => $data_notdone_udara,
            'data_rev_total'    => $data_rev_total,
            'data_rev_done' => $data_rev_done,
            'data_rev_notdone'  => $data_rev_notdone,
            'data_rev_done_laut' => $data_rev_done_laut,
            'data_rev_notdone_laut'  => $data_rev_notdone_laut,
            'data_rev_done_udara' => $data_rev_done_udara,
            'data_rev_notdone_udara'  => $data_rev_notdone_udara,
        ];
        return response()->json(['success' => true, 'data' => $data]);
    }
    public function getChartYear2023()
    {
        $tahun = 2023;
        // $year = date('Y');
        $data_total = [];
        $data_done = [];
        $data_notdone = [];
        //laut
        $data_done_laut = [];
        $data_notdone_laut = [];
        //udara
        $data_done_udara = [];
        $data_notdone_udara = [];


        $data_rev_total = [];
        $data_rev_done = [];
        $data_rev_notdone = [];
        //laut
        $data_rev_done_laut = [];
        $data_rev_notdone_laut = [];
        //udara
        $data_rev_done_udara = [];
        $data_rev_notdone_udara = [];


        for ($month = 1; $month <= 12; $month++) {


            $order_total_count = Order::whereYear('date', '=', $tahun)
                ->whereMonth('date', '=', $month);

            array_push($data_total, $order_total_count->count());

            // total

            $order_done_count = Order::whereYear('date', '=', $tahun)
                ->whereMonth('date', '=', $month)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_done, $order_done_count->count());

            //laut done

            $order_done_count_laut = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [2])
                ->whereMonth('date', '=', $month)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_done_laut, $order_done_count_laut->count());

            //udara done
            $order_done_count_udara = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [1])
                ->whereMonth('date', '=', $month)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_done_udara, $order_done_count_udara->count());


            // total
            $order_notdone_count = Order::whereYear('date', '=', $tahun)
                ->whereMonth('date', '=', $month)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_notdone, $order_notdone_count->count());

            // laut not done
            $order_notdone_count_laut = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [2])
                ->whereMonth('date', '=', $month)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_notdone_laut, $order_notdone_count_laut->count());

            //udara not done
            $order_notdone_count_udara = Order::whereYear('date', '=', $tahun)
                ->whereIn('transportation_type', [1])
                ->whereMonth('date', '=', $month)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });


            array_push($data_notdone_udara, $order_notdone_count_udara->count());



            /**
             * Revenue
             */
            array_push($data_rev_total, $order_total_count->sum('postal_fee'));
            array_push($data_rev_done, $order_done_count->sum('postal_fee'));
            array_push($data_rev_done_laut, $order_done_count_laut->sum('postal_fee'));
            array_push($data_rev_done_udara, $order_done_count_udara->sum('postal_fee'));
            array_push($data_rev_notdone, $order_notdone_count->sum('postal_fee'));
            array_push($data_rev_notdone_laut, $order_notdone_count_laut->sum('postal_fee'));
            array_push($data_rev_notdone_udara, $order_notdone_count_udara->sum('postal_fee'));
        }

        $data = [
            'data_total'    => $data_total,
            'data_done'     => $data_done,
            'data_notdone'  => $data_notdone,
            'data_done_laut'     => $data_done_laut,
            'data_notdone_laut'  => $data_notdone_laut,
            'data_done_udara'     => $data_done_udara,
            'data_notdone_udara'  => $data_notdone_udara,
            'data_rev_total'    => $data_rev_total,
            'data_rev_done' => $data_rev_done,
            'data_rev_notdone'  => $data_rev_notdone,
            'data_rev_done_laut' => $data_rev_done_laut,
            'data_rev_notdone_laut'  => $data_rev_notdone_laut,
            'data_rev_done_udara' => $data_rev_done_udara,
            'data_rev_notdone_udara'  => $data_rev_notdone_udara,
        ];
        return response()->json(['success' => true, 'data' => $data]);
    }


    public function getChartDay()
    {
        $date = date('Y-m-d', strtotime('-6 day'));

        $data_total = [];
        $data_total_udara = [];
        $data_total_laut = [];

        //seluruh
        $data_done = [];
        $data_notdone = [];
        //udara
        $data_done_udara = [];
        $data_notdone_udara = [];
        //laut
        $data_done_laut = [];
        $data_notdone_laut = [];


        $data_rev_total = [];
        //rev seluruh
        $data_rev_done = [];
        $data_rev_notdone = [];
        //rev udara
        $data_rev_done_udara = [];
        $data_rev_notdone_udara = [];
        //rev laut
        $data_rev_done_laut = [];
        $data_rev_notdone_laut = [];
        $dates = [];

        for ($day = 0; $day < 7; $day++) {

            $date_loop = date('Y-m-d', strtotime('+' . $day . ' day', strtotime($date)));

            // total
            $order_total_count = Order::where('date', $date_loop);

            array_push($data_total, $order_total_count->count());

            // total_udara
            $order_total_count_udara = Order::where('date', $date_loop)->where('transportation_type', [1]);

            array_push($data_total_udara, $order_total_count_udara->count());

            // total laut
            $order_total_count_laut = Order::where('date', $date_loop)->where('transportation_type', [2]);

            array_push($data_total_laut, $order_total_count_laut->count());


            // done
            $order_done_count = Order::where('date', $date_loop)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_done, $order_done_count->count());

            // done udara
            $order_done_count_udara = Order::where('date', $date_loop)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                })->where('transportation_type', [1]);

            array_push($data_done_udara, $order_done_count_udara->count());

            // done laut
            $order_done_count_laut = Order::where('date', $date_loop)
                ->whereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                })->where('transportation_type', [2]);

            array_push($data_done_laut, $order_done_count_laut->count());


            // not done
            $order_notdone_count = Order::where('date', $date_loop)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                });

            array_push($data_notdone, $order_total_count->count());

            // not done udara
            $order_notdone_count_udara = Order::where('date', $date_loop)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                })->where('transportation_type', [1]);

            array_push($data_notdone_udara, $order_total_count_udara->count());

            // not done laut
            $order_notdone_count_laut = Order::where('date', $date_loop)
                ->whereNotIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                })->where('transportation_type', [2]);

            array_push($data_notdone_laut, $order_total_count_laut->count());


            // dates
            array_push($dates, substr($date_loop, 5, 5));



            /**
             * Revenue
             */
            array_push($data_rev_total, $order_total_count->sum('postal_fee'));
            array_push($data_rev_done, $order_done_count->sum('postal_fee'));
            array_push($data_rev_notdone, $order_notdone_count->sum('postal_fee'));
            array_push($data_rev_done_udara, $order_done_count_udara->sum('postal_fee'));
            array_push($data_rev_notdone_udara, $order_notdone_count_udara->sum('postal_fee'));
            array_push($data_rev_done_laut, $order_done_count_laut->sum('postal_fee'));
            array_push($data_rev_notdone_laut, $order_notdone_count_laut->sum('postal_fee'));
        }

        $data = [
            'data_total'    => $data_total,
            'data_total_udara'    => $data_total_udara,
            'data_total_laut'    => $data_total_laut,
            'data_done'     => $data_done,
            'data_notdone'  => $data_notdone,
            'data_done_udara'     => $data_done_udara,
            'data_notdone_udara'  => $data_notdone_udara,
            'data_done_laut'     => $data_done_laut,
            'data_notdone_laut'  => $data_notdone_laut,
            'dates'         => $dates,
            'data_rev_total'    => $data_rev_total,
            'data_rev_done' => $data_rev_done,
            'data_rev_notdone'  => $data_rev_notdone,
            'data_rev_done_udara' => $data_rev_done_udara,
            'data_rev_notdone_udara'  => $data_rev_notdone_udara,
            'data_rev_done_laut' => $data_rev_done_laut,
            'data_rev_notdone_laut'  => $data_rev_notdone_laut,

        ];
        return response()->json(['success' => true, 'data' => $data]);
    }


    /**
     * 
     */
    public function getChartDayOperator()
    {
        $date = date('Y-m-d', strtotime('-6 day'));

        $data = $this->getChartOperatorDetail($date, \Auth::user());

        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * 
     */
    public function getChartAllOperator()
    {
        $date = date('Y-m-d', strtotime('-6 day'));

        $operators = User::where('role', 2)->orderBy('name')->get();

        $datas = [];

       
         foreach ($operators as $operator) {
                $data = $this->getChartOperatorDetail($date, $operator);
        
                if (!is_null($data)) {
                    $datas[] = $data;
                }
            }

        return response()->json(['success' => true, 'data' => $datas]);
    }


    
    public function getChartOperatorDetail($startDate, $user)
{
    $data_total = [];
    $data_done = [];
    $data_notdone = [];
    $dates = [];

    $hasData = false;

    // Ambil data selama 7 hari sekali query
    $orders = Order::whereBetween('date', [
        $startDate,
        date('Y-m-d', strtotime($startDate . ' +6 days'))
    ])
    ->where('user_id', $user->id)
    ->get()
    ->groupBy('date');

    $orderStatuses = Orderstatus::whereBetween('date', [
        $startDate,
        date('Y-m-d', strtotime($startDate . ' +6 days'))
    ])
    ->where('user_id', $user->id)
    ->whereIn('status_id', [7])
    ->get()
    ->groupBy('date');

    for ($day = 0; $day < 7; $day++) {
    $date_loop = date('Y-m-d', strtotime("+{$day} days", strtotime($startDate)));

    $total = isset($orders[$date_loop]) ? $orders[$date_loop]->count() : 0;
    $done = isset($orderStatuses[$date_loop]) ? $orderStatuses[$date_loop]->count() : 0;
    $notdone = $total - $done;

    if ($total > 0) {
        $hasData = true;
    }

    $data_total[] = $total;
    $data_done[] = $done;
    $data_notdone[] = max($notdone, 0);
    $dates[] = substr($date_loop, 5, 5);
}
    return $hasData ? [
        'data_total' => $data_total,
        'data_done' => $data_done,
        'data_notdone' => $data_notdone,
        'dates' => $dates,
        'id' => $user->id,
        'name' => $user->name,
    ] : null;
}
    public function deleted()
    {
        $data = OrderDeleted::with(['user','customer'])->get();
        return view('pages.deleted.index',['data'=>$data]);
    }
    public function getSaldo(Request $request){
        $year = $request->input('year');
        $month = $request->input('month');
        $data = [
            'saldo_udara_pending'=>0,
            'saldo_udara_success'=>0,
            'saldo_laut_pending'=>0,
            'saldo_laut_success'=>0,
            ];
        return response()->json(['success'=> true , 'data'=>$data]);
    }
}
