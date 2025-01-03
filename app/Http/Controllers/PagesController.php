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
        // grafik harian

        $data_udara_sudah = DB::table('orders')
            ->select(DB::raw('date as tanggal,count(*) as count'))
            ->whereIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->where('status_id', [7]);
            })
            ->where('date', '>=', '2022-06-13')
            ->whereIn('transportation_type', [1])
            ->groupBy('date')
            ->get();

        $data_udara_belum = DB::table('orders')
            ->select(DB::raw('date as tanggal,count(*) as count'))
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->where('status_id', [7]);
            })
            ->where('date', '>=', '2022-06-13')
            ->whereIn('transportation_type', [1])
            ->groupBy('date')
            ->get();
        $data_laut_sudah = DB::table('orders')
            ->select(DB::raw('date as tanggal,count(*) as count'))
            ->whereIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->where('status_id', [7]);
            })
            ->where('date', '>=', '2022-06-13')
            ->whereIn('transportation_type', [2])
            ->groupBy('date')
            ->get();

        $data_laut_belum = DB::table('orders')
            ->select(DB::raw('date as tanggal,count(*) as count'))
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->where('status_id', [7]);
            })
            ->where('date', '>=', '2022-06-13')
            ->whereIn('transportation_type', [2])
            ->groupBy('date')
            ->get();
        // end grafik harian
        $month = now()->format('m');
        $year = date('Y');
        $not_carton_udara = Order::whereNotIn('id', function ($query) {
            $query->select('order_id')->from('carton_order');
        })->whereIn('transportation_type', [1])
            ->where('date', '>=', '2023-04-01')
            ->count();

        $not_taken_udara = Order::whereNotIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', 7);
        })->whereIn('transportation_type', [1])
            ->where('date', '>=', '2023-04-01')
            ->count();

        $not_paid_udara = Order::whereNotIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', 5);
        })->whereIn('transportation_type', [1])
            ->where('date', '>=', '2023-04-01')
            ->count();
        $not_carton_laut = Order::whereNotIn('id', function ($query) {
            $query->select('order_id')->from('carton_order');
        })->whereIn('transportation_type', [2])
            ->where('date', '>=', '2023-04-01')
            ->count();

        $not_taken_laut = Order::whereNotIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', 7);
        })->whereIn('transportation_type', [2])
            ->where('date', '>=', '2023-04-01')
            ->count();

        $not_paid_laut = Order::whereNotIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', 5);
        })->whereIn('transportation_type', [2])
            ->where('date', '>=', '2023-04-01')
            ->count();
        $page_title = 'Dashboard';
        $page_description = '';
        $customers = Customer::all()->count();
        $subdivision = Subdivision::all()->count();
        $division = Subdivision::all();
        $users = User::all()->where('role', '<', '4')->count();
        $transportation = Transportation::all()->count();
        $orders_udara = Order::where('transportation_type', [1])->count();
        $orders_laut = Order::where('transportation_type', [2])->count();
        // udara
        $udara_diterima = Order::whereIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', [7]);
        })->where('transportation_type', [1])->where('date', '>', '2022-05-31')->count();
        $udara_sampai = Order::whereIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', [4]);
        })->where('transportation_type', [1])->where('date', '>', '2022-05-31')->count();
        $udara_pengiriman = Order::whereIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', [3]);
        })->where('transportation_type', [1])->where('date', '>', '2022-05-31')->count();
        $udara_belum_terima = Order::whereIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', [6]);
        })->where('transportation_type', [1])->where('date', '>', '2022-05-31')->count();

        // laut
        $laut_diterima = Order::whereIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', [7]);
        })->where('transportation_type', [2])->where('date', '>', '2022-05-31')->count();
        $laut_sampai = Order::whereIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', [4]);
        })->where('transportation_type', [2])->where('date', '>', '2022-05-31')->count();
        $laut_pengiriman = Order::whereIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', [3]);
        })->where('transportation_type', [2])->where('date', '>', '2022-05-31')->count();
        $laut_belum_terima = Order::whereIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', [6]);
        })->where('transportation_type', [2])->where('date', '>', '2022-05-31')->count();

        return view(
            'pages.dashboard',
            compact(
                'page_title',
                'page_description',
                'customers',
                'subdivision',
                'users',
                'transportation',
                'udara_diterima',
                'udara_sampai',
                'udara_pengiriman',
                'udara_belum_terima',
                'orders_udara',
                'orders_laut',
                'laut_diterima',
                'laut_sampai',
                'laut_pengiriman',
                'laut_belum_terima',
                'division',
                'not_carton_udara',
                'not_paid_udara',
                'not_taken_udara',
                'not_carton_laut',
                'not_paid_laut',
                'not_taken_laut',
                'month',
                'data_udara_sudah',
                'data_udara_belum',
                'data_laut_sudah',
                'data_laut_belum',
            )
        );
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

            array_push($datas, $data);
        }

        return response()->json(['success' => true, 'data' => $datas]);
    }


    /**
     * 
     */
    public function getChartOperatorDetail($date, $user)
    {
        $data_total = [];
        $data_done = [];
        $data_notdone = [];
        $dates = [];

        for ($day = 0; $day < 7; $day++) {

            $date_loop = date('Y-m-d', strtotime('+' . $day . ' day', strtotime($date)));

            // total
            $order_total_count = Order::where('date', $date_loop)
                ->where('user_id', $user->id);

            array_push($data_total, $order_total_count->count());

              if (Auth::user()->role == 3 && Auth::user()->role == 5) :
                if (Auth::user()->subdivision_id > 1) :
                    // done
                    $order_done_count = Orderstatus::where('date', $date_loop)
                        ->whereIn('status_id', [7])->where('user_id', $user->id);

                    array_push($data_done, $order_done_count->count());

                else :
                    //  done
                    $order_done_count = Order::where('date', $date_loop)
                        ->whereIn('id', function ($query) {
                            $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                        })->where('user_id', $user->id);

                    array_push($data_done, $order_done_count->count());
                    // not done
                    $order_notdone_count = Order::where('date', $date_loop)
                        ->whereNotIn('id', function ($query) {
                            $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                        })->where('user_id', $user->id);

                    array_push($data_notdone, $order_notdone_count->count());
                endif;
            else :
                //done
                $order_done_count = Orderstatus::where('date', $date_loop)
                    ->whereIn('status_id', [7])->where('user_id', $user->id);

                array_push($data_done, $order_done_count->count());

                // not done
                $order_notdone_count = Order::where('date', $date_loop)
                    ->whereNotIn('id', function ($query) {
                        $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
                    })->where('user_id', $user->id);

                array_push($data_notdone, $order_notdone_count->count());

            endif;


            // dates
            array_push($dates, substr($date_loop, 5, 5));
        }

        $data = [
            'data_total'    => $data_total,
            'data_done'     => $data_done,
            'data_notdone'  => $data_notdone,
            'dates'         => $dates,
            'id'            => $user->id,
            'name'          => $user->name
        ];


        return $data;
    }
    public function deleted()
    {
        $data = OrderDeleted::with(['user','customer'])->get();
        return view('pages.deleted.index',['data'=>$data]);
    }
}
