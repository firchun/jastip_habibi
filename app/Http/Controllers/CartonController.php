<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Carton;
use App\Models\Order;
use App\Models\User;
use App\Models\CartonOrder;
use App\Models\OrderStatus;
use App\Models\Subdivision;
use SweetAlert;
use DataTables;
use DB;
use PDF;
use QrCode;
use Illuminate\Support\Facades\Auth;

class CartonController extends Controller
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
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $subdivisions = Subdivision::pluck('name', 'id');
        return view('pages/carton/index', [
            'subdivisions' => $subdivisions,
        ]);
    }

    public function list()
    {
        return view('pages/carton/list');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $idorder = $request->idorder;
        $status = $request->status;
        $lokasi = $request->lokasi;
        $state='';
        $userid = auth()->user()->id;
        if($status==3){
            $state = 'Dalam perjalanan pengiriman ke '.$lokasi;
        }   
        if($status==4){
            $state = 'Barang Telah Diterima di '.$lokasi;
        }
        $cartonorder = CartonOrder::where('carton_id',$idorder)->get();
        foreach($cartonorder as $co){
            $co->order_id;
            $os = new OrderStatus();
            $os->user_id = $userid;
            $os->order_id = $co->order_id;
            $os->status_id = 3;
            $os->date = date('Y-m-d');
            $os->description = $state;
            $os->save();
        }
        return json_encode('Data telah disimpan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $model = Carton::find($id);
        $model->delete();
        
        alert()->success('Data berhasil di hapus', 'Selamat');

        return back();
    }





    /**
     * 
     */
 public function datatable2(Request $request)
    {


        $start = isset($request->started) ? $request->started : null;
        $end = isset($request->end) ? $request->end : null;
        // $origin = isset($request->ruteawal) ? $request->ruteawal : null;
        // $destination = isset($request->ruteakhir) ? $request->ruteakhir : null;
        $origin = null;
        $destination = null;
        $type = isset($request->type) ? $request->type : null;
        $type_carton = isset($request->type_carton) ? $request->type_carton : null;

        $cartons = Carton::with('transportation')
            ->with('subdivision')
            ->with('orderCartons.customer')
            ->with('orderCartons.statuses')
            ->with('subdivisi');

        if ($start != null && $end != null) {
            $cartons = $cartons->whereBetween('cartons.date', [$start, $end]);
        }

        if ($origin != 0 && $origin != null) {
            $cartons = $cartons->where('cartons.subdivision_id_from', $origin);
        }

        if ($destination != 0 && $destination != null) {
            $cartons = $cartons->where('cartons.subdivision_id', $destination);
        }

        if ($type != null) {

            $cartons = $cartons->whereHas('transportation', function ($q) use ($type) {

                $q->where('type', '=', $type);
            });
        }

        if ($type_carton != null) {
            $cartons = $cartons->where('type', $type_carton);
        }

        return Datatables::of($cartons)->make(true);
    }
    public function datatable(Request $request)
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
        $origin = isset($request->ruteawal) ? $request->ruteawal : null;
        $destination = isset($request->ruteakhir) ? $request->ruteakhir : null;
        $type = isset($request->type) ? $request->type : null;

        //static
        // $start = '2023-01-01';
        // $end = '2023-01-30';
        // $origin = '1';
        // $destination = '2';
        $cartons = $this->getCarton($start, $end, $type, null, null, $origin, $destination);


        return Datatables::of($cartons)->make(true);
    }

    public function getCartonByDate($date_start, $date_end, $type, $status) {
        
        $cartons_pengirim   = $this->getCarton($date_start, $date_end, $type, 1, $status, null, null);
        $cartons_tujuan     = $this->getCarton($date_start, $date_end, $type, 2, $status, null, null);

        $cartons = (object) array(
            'cartons_pengirim'  => $cartons_pengirim,
            'cartons_tujuan'  => $cartons_tujuan
        );
        
        return response()->json(['success' => true, 'data' => $cartons]);
    }

    public function getCarton($date_start, $date_end, $type, $type_carton, $status, $origin, $destination)
    {
        $cartons = Carton::with('transportation')
            ->with('subdivision')
            ->with('orderCartons.customer')
            ->with('orderCartons.statuses')
            ->with('subdivisi');

            if(User::isAdministrator()) {

                // superadmin

            } elseif(User::isAdmin()) {

                $cartons = $cartons->where(function($q) {
                    $q->where('subdivision_id_from', \Auth::user()->subdivision->id) // carton dibuat di cabang
                        ->orWhere('subdivision_id', \Auth::user()->subdivision->id); // carton pengirim untuk cabang
                });
            }



            /**
             * Filter
             */
            if($date_start != null && $date_end != null) {
                $cartons = $cartons->whereBetween('cartons.date', [$date_start, $date_end]);
            }
            
            if($origin != 0 && $origin != null){
                $cartons = $cartons->where('cartons.subdivision_id_from',$origin);
            }
            
            if($destination != 0 && $destination != null){
                $cartons = $cartons->where('cartons.subdivision_id',$destination);
            }

            if($type != null) {

                $cartons = $cartons->whereHas('transportation', function($q) use($type) {

                    $q->where('type', '=', $type);
                });
            }

            if($type_carton != null) {
                $cartons = $cartons->where('type', $type_carton);
            }

            /** End filter */


            $cartons = $cartons->orderBy('date', 'ASC')
            ->orderBy('cartons.id', 'ASC')
            ->get()
            ->map(function($item, $key) use ($status) {

                $item->empty = false;
                $semua_order_sudah_diambil = true;

                if($item->type == 1 && $item->subdivision_id_from != \Auth::user()->subdivision->id) { // check only carton pengirim

                    $item->empty = true;
                }

                // cek order | if all order alredy on carton cabang make emprty true

                $orders = DB::table('carton_order')
                    ->join('orders', 'orders.id', '=', 'carton_order.order_id')
                    ->select('orders.*')
                    ->where('carton_id', $item->id)
                    ->get(); // $item->order_cartons;

                foreach($orders as $order) {

                        
                    /**
                     * check only carton pengirim
                     */

                        

                    if($item->type == 1 && $item->subdivision_id_from != \Auth::user()->subdivision->id) {

                            /*
                            $cek_carton_cabang = Carton::with(['orderCartons' => function($filter) use($order) {
                                $filter->where('orders.id', $order->id);
                            }])
                            ->where('cartons.type', 2) // carton cabang
                            // ->where(function($q) {
                            //     $q->whereNull('subdivision_id_from')
                            //         ->orWhere('subdivision_id_from', \Auth::user()->subdivision->id);
                            // })
                            // ->orWhere('subdivision_id_from', \Auth::user()->subdivision->id)
                            ->first();
                            */
                            
                        $cek_carton_cabang = DB::table('carton_order')
                            ->join('cartons as b', 'b.id', '=', 'carton_order.carton_id')
                            ->where('order_id', $order->id)
                            ->where('b.type', 2) // carton cabang
                            ->first();

                        if(!$cek_carton_cabang) {
                            $item->empty = false;
                        }
                    }



                    /**
                     * Check order sudah di ambil
                     */
                    $cek_status = DB::table('order_status')->where('order_id', $order->id)->where('status_id', 7)->first();
                    if(!$cek_status) {
                        $semua_order_sudah_diambil = false;
                    }

                }
                



                /**
                 * Filter
                 */
                if($status != null && $status != 'null') {

                    if($status == '1' && $semua_order_sudah_diambil == false) {
                        // belum di ambil semua
                        return $item;
                    } elseif($status == '2' && $semua_order_sudah_diambil == true) {
                        return $item;
                    } 

                } else {

                    return $item;
                }


                
            })->reject(function ($value) {
                return $value === null;
            });

        foreach($cartons as $key => $carton) {

            // check carton pengirim
            if($carton->type == 1) {

                foreach($carton->orderCartons as $key_order => $order_carton) {

                    $cek_carton_cabang = DB::table('carton_order')
                        ->join('cartons as b', 'b.id', '=', 'carton_order.carton_id')
                        ->where('order_id', $order_carton->id)
                        ->where('b.type', 2) // carton cabang
                        ->first();

                    if($cek_carton_cabang) {
                        $cartons[$key]->orderCartons[$key_order]->moved = true;
                    }
                }
            }
        }

        return $cartons;
    }



    public function storeApi(Request $request)
    {
        //
        $message = '';
        $success = false;

        if(!$request->has('transportation_id') || $request->input('transportation_id') == '') {
            $message = 'Transportation tidak boleh kosong';
            return response()->json(['success' => $success, 'message' => $message]);
        }

        if(!$request->has('subdivision_id_from') || $request->input('subdivision_id_from') == '') {
            $message = 'Lokasi pengirim tidak boleh kosong';
            return response()->json(['success' => $success, 'message' => $message]);
        }

        if(!$request->has('subdivision_id') || $request->input('subdivision_id') == '') {
            $message = 'Lokasi Tujuan tidak boleh kosong';
            return response()->json(['success' => $success, 'message' => $message]);
        }

        if(!$request->has('name') || $request->input('name') == '') {
            $message = 'Nama tidak boleh kosong';
            return response()->json(['success' => $success, 'message' => $message]);
        }

        if(!$request->has('type') || $request->input('type') == '') {
            $message = 'Type karton tidak boleh kosong';
            return response()->json(['success' => $success, 'message' => $message]);
        }
        if(!$request->has('weight') || $request->input('weight') == '') {
            $message = 'Weight karton tidak boleh kosong';
            return response()->json(['success' => $success, 'message' => $message]);
        }

        if($request->has('date') && $request->input('date') != null) {

            $data = $request->all();

            // default pusat
            if(!$request->input('subdivision_id')) {
                $data['subdivision_id'] = 1;
            }





            // foto
            if($request->has('input_foto1') && $request->input('input_foto1') != '') {                

                // $foto_name = $this->uploadImage2($request->input('input_foto1'), $milliseconds, 1);
                
                $milliseconds = round(microtime(true) * 1000);

                $foto_name = app('App\Http\Controllers\OrderController')->uploadImage2($request->input('input_foto1'), 'carton-'.$milliseconds, 1, 'cartons');

                $data['foto'] = $foto_name;
            }



            // ignore this when create
            unset($data["date_delivery"]);
            unset($data["date_reached"]);
            unset($data["date_ready"]);


            $carton = Carton::create($data);

            $carton->orderCartons()->attach($data['orders']);

            // add status
            $this->addStatus($carton, 2, $request->input('date'));

            $message = '';
            $success = true;

        } else {
                    
            $message = 'Tanggal masih kosong!';
            $success = false;
        }

        return response()->json(['success' => $success, 'message' => $message]);
    }

    public function updateApi(Request $request, $id)
    {
        //
        $message = '';
        $success = true;
        $data = $request->all();
        $carton = Carton::find($id);

        // delivery created
        if($request->input('date_delivery') != '' && $carton->date_delivery == null) {

            $this->addStatus($carton, 3, $request->input('date_delivery'));

            // $data["date_delivery"] = date("Y-m-d");

        } else {
            unset($data["date_delivery"]);
        }

        // reached created
        if($request->input('date_reached') != '' && $carton->date_reached == null) {

            $this->addStatus($carton, 4, $request->input('date_reached'));

            // $data["date_reached"] = date("Y-m-d");
        } else {
            unset($data["date_reached"]);
        }

        // ready created
        if($request->input('date_ready') == true && $carton->date_ready == null) {

            $this->addStatus($carton, 6);

            $data["date_ready"] = date("Y-m-d");
        } else {
            unset($data["date_ready"]);
        }
        
        // update foto
        // $milliseconds = round(microtime(true) * 1000);

        // if (isset($data['foto'])) {

        //     $foto_name = app('App\Http\Controllers\OrderController')->uploadImage2($request->input('input_foto1'), 'carton_' . date('Y-m-d') . '_' . $milliseconds, 1, 'cartons);
        //     $data['foto'] = $foto_name;
        // } else {
        //   unset($data['foto']);
            
        // }

        


        // update
        // $data->forget('subdivision_id_from');
        unset($data["subdivision_id_from"]); // cannot update from
        
        $carton->update($data);

        /**
         * Check if this order is new, or old
         */
        if (isset($data['orders'])) {

            foreach ($data['orders'] as $order_id) {

                $carton_order = DB::table('carton_order')
                    ->where('carton_id', $carton->id)
                    ->where('order_id', $order_id)
                    ->first();

                if (!$carton_order) {

                    // add status
                    $order = Order::find($order_id);

                    $this->addStatusByOrder($order, $carton, 2);
                }
            }

            $carton->orderCartons()->sync($data['orders']);
        } else {
            $message = 'Karton kosong!';
            $success = false;
        }



        // delete first all orders
        // $carton->orderCartons()->delete(); // ->detach();
        // $carton->orderCartons()->attach($data['orders']);

        

        return response()->json(['success' => $success, 'message' => $message]);
    }









    public function getByIdApi($id)
    {
        $carton = Carton::with('orderCartons.customer')
            ->with('orderCartons.subdivision')
            ->where('id', $id)
            ->first();

        return response()->json(['success' => true, 'data' => $carton]);
    }

    public function getByResiApi($resi)
    {
        $order = Order::with('subdivision')
            ->with('customer')
            ->with('orderCartons')
            ->with('statuses')
            ->with('orderFees')
            ->where('no_resi',$resi);

            $order = $order->whereNotIn('id', function($query) {

                // order not in carton cabang

                $query->select('carton_order.order_id')
                    ->from('carton_order')
                    ->join('cartons', 'cartons.id', '=', 'carton_order.carton_id')
                    ->whereIn('cartons.subdivision_id_from', [\Auth::user()->subdivision->id]);

            });

            $order = $order->orderBy('id', 'DESC')
            ->first();

        return response()->json(['success' => true, 'data' => $order]);
    }


    /**
     * 
     */
    public function addStatus($carton, $status_id, $date = null)
    {

        $carton_orders = DB::table('carton_order')
            ->where('carton_id', $carton->id)
            ->get();


        foreach($carton_orders as $carton_order) {

            $order = Order::find($carton_order->order_id);

            $this->addStatusByOrder($order, $carton, $status_id, $date);
        }
    }

    public function addStatusByOrder($order, $carton, $status_id, $date = null)
    {

        $message = '';
        
        if($status_id == 2) {
            $message = 'dimasukan ke karton, ID: '.$carton->id.' ('.$carton->name.') Estimasi: '.$carton->date_estimation;
        } elseif($status_id == 3) {
            $message = 'Dalam perjalanan pengiriman'; // ('.date("Y-m-d H:i:s").')
        } elseif($status_id == 4) {
            $message = 'Telah sampai cabang tujuan'; //  ('.date("Y-m-d H:i:s").')
        } elseif($status_id == 6) {
            $message = 'Barang siap di ambil'; //  ('.date("Y-m-d H:i:s").')
        }



        $date_now = date("Y-m-d");
        if($date) $date_now = $date;

        $status = array(
            array(
                'user_id' => \Auth::user()->id,
                'status_id' => $status_id,
                'date' => $date_now,
                'description' => $message,
                'foto' => ''
            )
        );

        $order->statuses()->attach($status);
    }





    public function print($id)
    {
        //
        $carton = Carton::with('transportation')
            ->with('transportation')
            ->with('orderCartons.customer')
            ->with('orderCartons.subdivision')
            ->with('subdivisi')
            ->where('cartons.id', $id)
            ->first();

        // return view('pages/carton/print', ["carton" => $carton]);
        $url = url('/').'/carton/print/'.$carton->id;
        $qr = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate($url));
        $pdf = PDF::loadview('pages/carton/print', ['carton' => $carton, 'qr' => $qr]);
    	// return $pdf->download('carton_'.$id);
        return $pdf->stream('carton_'.$id.'.pdf');
    }





    public function getSummary()
    {

        $not_send = Carton::where('type', 1)->whereNull('date_delivery')->count();

        $not_reched = Carton::where('type', 1)->whereNull('date_reached')->count();


        $not_done = Carton::all()
            ->map(function($item, $key) {

                $semua_order_sudah_diambil = true;

                // cek order | if all order alredy on carton cabang make emprty true

                $orders = DB::table('carton_order')
                    ->join('orders', 'orders.id', '=', 'carton_order.order_id')
                    ->select('orders.*')
                    ->where('carton_id', $item->id)
                    ->get(); // $item->order_cartons;

                foreach($orders as $order) {

                    /**
                     * Check order sudah di ambil
                     */
                    $cek_status = DB::table('order_status')->where('order_id', $order->id)->where('status_id', 7)->first();
                    if(!$cek_status) {
                        $semua_order_sudah_diambil = false;
                    }

                }

                if($semua_order_sudah_diambil == false) {
                    return $item;
                }
                
            })->reject(function ($value) {
                return $value === null;
            })->count();

        $data = [
            'not_send'      => $not_send,
            'not_reched'    => $not_reched,
            'not_done'      => $not_done
        ];
        return response()->json(['success' => true, 'data' => $data]);
    }
     public function storeMultiCarton(Request $request)
    {
        $message = 'Gagal menyimpan data';
        $alert  = 'alert-danger';
        $tanggal_sampai = $request->input('tanggal_sampai') ?? null;
        $tanggal_kirim = $request->input('tanggal_kirim') ?? null;
        $siap_ambil =  $request->input('siap_diambil');
        $cartons =  $request->input('carton_id');
        if (isset($cartons)) {
            if ($tanggal_sampai != null) {
                foreach ($cartons as $carton_id) {
                    $carton = Carton::find($carton_id);
                    $carton->date_reached = $tanggal_sampai;
                    $carton->save();

                    $carton_order = CartonOrder::where('carton_id', $carton_id)->get();
                    foreach ($carton_order as $item) {
                        $cek_sampai = DB::table('order_status')->where('order_id', $item->order_id)->whereIn('status_id', [4])->count();
                        if ($cek_sampai == 0) {
                            DB::table('order_status')->insert([
                                'user_id' => Auth::user()->id,
                                'order_id' => $item->order_id,
                                'status_id' => 4,
                                'date' => $tanggal_sampai,
                                'description' => 'Telah sampai di cabang tujuan',
                            ]);
                        }
                    }
                }
            }
            if ($tanggal_kirim != null) {
                foreach ($cartons as $carton_id) {
                    $carton = Carton::find($carton_id);
                    $carton->date_delivery = $tanggal_kirim;
                    $carton->save();

                    $carton_order = CartonOrder::where('carton_id', $carton_id)->get();
                    foreach ($carton_order as $item) {
                        $cek_pengiriman = DB::table('order_status')->where('order_id', $item->order_id)->whereIn('status_id', [3])->count();
                        if ($cek_pengiriman == 0) {
                            DB::table('order_status')->insert([
                                'user_id' => Auth::user()->id,
                                'order_id' => $item->order_id,
                                'status_id' => 3,
                                'date' => $tanggal_kirim,
                                'description' => 'Paket dalam pengiriman',
                            ]);

                        }
                    }
                }
            }
            if ($siap_ambil == 'on') {
                foreach ($cartons as $carton_id) {
                    $carton = Carton::find($carton_id);
                    $carton->date_ready = date('Y-m-d');
                    $carton->save();

                    $carton_order = CartonOrder::where('carton_id', $carton_id)->get();
                    foreach ($carton_order as $item) {
                        $cek_siap_ambil = DB::table('order_status')->where('order_id', $item->order_id)->whereIn('status_id', [6])->count();
                        if ($cek_siap_ambil == 0) {
                            DB::table('order_status')->insert([
                                'user_id' => Auth::user()->id,
                                'order_id' => $item->order_id,
                                'status_id' => 6,
                                'date' => date('Y-m-d'),
                                'description' => 'Barang siap diambil',
                            ]);
                        }
                    }
                }
            }
            $alert  = 'alert-success';
            $message = 'berhasil menyimpan data karton';
        }
        return response()->json(['alert' => $alert, 'message' => $message]);
    }

}
