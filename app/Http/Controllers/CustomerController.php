<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\User;
use App\Models\Order;
use App\Models\ProofPayment;

use SweetAlert;
use DataTables;
use DB;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     public function allCustomers(){
         $customer = Customer::orderBy('name', 'asc')->get();
        //  foreach ($customer as $cust) {
        //         $cust->point = 100; 
        //     }
         return response()->json($customer);
     }
    public function index()
    {
        //
        // $customers = Customer::all();
        // return view('pages/customer/index', ["customers" => $customers]);

        return view('pages/customer/index');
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
        //
        // check +62
        $phone = $request->input('phone');
        if(!preg_match('/^(\+62)+/', $request->input('phone'))) {
            
            $phone = '+62'.substr($phone, 1);
        }

        $check = Customer::where('phone', $phone)->get();

        if($check->count() == 0) {
            
            $data = $request->all();
            $data['phone'] = $phone;

            Customer::create($data);

            alert()->success('Data berhasil di tambah', 'Selamat');
        } else {

            alert()->error('no hp sudah ada!', 'Oops!');
        }

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {


        $customer = Customer::find($id);
        $point = ProofPayment::where('customer_id',$customer->id)->where('is_verified',1)->sum('point');
        return view(
            'pages/customer/show',
            [
                'customer' => $customer,
                'point'=>$point,
            ]
        );
    }
    public function showDatatable($customer, $status_sampai, $status_ambil)
    {
        $orders = Order::with('subdivision')
            ->with('customer')
            ->with('orderCartons')
            ->with('statuses');
        // ->with('orderFees');



        if ($status_ambil == '1') {

            // belum di ambil

            $orders = $orders->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            });
        } elseif ($status_ambil == '2') {

            // sudah di ambil

            $orders = $orders->whereIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            });
        }
        if ($status_sampai == '1') {

            // belum di sampai

            $orders = $orders->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [4]);
            });
        } elseif ($status_sampai == '2') {

            // sudah di sampai

            $orders = $orders->whereIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [4]);
            });
        }


        $orders = $orders->where('customer_id', $customer)->where('date', '>', '2022-05-31')->orderBy('date', 'DESC')
            ->get();

        return Datatables::of($orders)->make(true);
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
        $customer = Customer::find($id);

        return view('pages/customer/edit', ["customer" => $customer]);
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
        Customer::find($id)->update($request->all());

        alert()->success('Data berhasil di update', 'Selamat');

        // return back();
        return redirect('/customer');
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
        $model = Customer::find($id);
        $model->delete();
        
        alert()->success('Data berhasil di hapus', 'Selamat');

        return back();
    }




    /**
     * 
     */
       public function datatable()
        {
            $customers = Customer::all();
        
            foreach ($customers as $cust) {
                $point = ProofPayment::where('customer_id',$cust->id)->where('is_verified',1)->sum('point');
                $cust->point =   $point; 
            }
        
            // Menggunakan DataTables untuk memformat data
            return DataTables::of($customers)->make(true);
        }

    // public function getBill($transfortasi_type, $status_done, $order_done)
    // {
    //     // $customers = Customer::join('orders as b', 'b.customer_id', '=', 'customers.id')
    //     //     ->with(['orders' => function($filter) use($transfortasi_type, $order_done) {
    //     //         $filter->where('orders.transportation_type', $transfortasi_type);
                
    //     //         if($order_done == 1) {
    //     //             $filter = $filter->whereNotIn('orders.id', function($query) use($transfortasi_type) {
    //     //                 $query->select('order_id')->from('order_status')->whereIn('status_id', [5, 6, 7]);
    //     //             });
    //     //         }
    //     //     }])
    //     //     // ->with('orders.orderFees')
    //     //     ->select('customers.*')
    //     //     ->where('b.transportation_type', $transfortasi_type);

    //     //     if($order_done == 1) {
    //     //         $customers = $customers->whereNotIn('b.id', function($query) {
    //     //             $query->select('order_id')->from('order_status')->whereIn('status_id', [5, 6, 7]);
    //     //         });
    //     //     }

    //     //     if($status_done == 1) {
    //     //         $customers = $customers->where('b.is_send_bill', 0);
    //     //     }

    //     //     $customers = $customers->distinct()
    //     //     ->get();
        
    //     $status_done = (int) $status_done;
    //     $order_done = (int) $order_done;
    //   $customers = Customer::whereHas('orders', function ($q) use ($transfortasi_type, $order_done, $status_done) {

    //         $q->where('transportation_type', $transfortasi_type);
        
    //         if ($order_done == 1) {
    //             $q->whereDoesntHave('statuses', function ($s) {
    //                 $s->whereIn('status_id', [6,7]);
    //             });
    //         }
        
    //         if ($status_done == 1) {
    //             $q->where('is_send_bill', 0);
    //         }
        
    //     })
        
    //     ->with(['orders' => function ($q) use ($transfortasi_type, $order_done, $status_done) {
        
    //         $q->where('transportation_type', $transfortasi_type);
        
    //         if ($order_done == 1) {
    //             $q->whereDoesntHave('statuses', function ($s) {
    //                 $s->whereIn('status_id', [6,7]);
    //             });
    //         }
        
    //         if ($status_done == 1) {
    //             $q->where('is_send_bill', 0);
    //         }
        
    //     }])
        
    //     ->select('id','name','phone')
    //     ->get();

    //         /*
    //         ->map(function($item, $key) use($status_done) {

    //             if($status_done == 1) {



    //             } else {

    //                 return $item;
    //             }
                
    //         })->reject(function ($value) {
    //             return $value === null;
    //         });
    //         */

    //     return Datatables::of($customers)->make(true);
    // }
    public function getBill($transfortasi_type, $status_done, $order_done)
    {
        $status_done = (int) $status_done;
        $order_done  = (int) $order_done;
        $date_start = now()->subMonths(6)->format('Y-m-d');
        $date_end   = now()->format('Y-m-d');
    
        $customers = Customer::whereHas('orders', function ($q) use ($transfortasi_type, $order_done, $status_done, $date_start, $date_end) {
    
            $q->where('transportation_type', $transfortasi_type)
            ->whereBetween('date', [$date_start, $date_end]);
    
            if ($order_done == 1) {
                $q->whereDoesntHave('statuses', function ($s) {
                    $s->whereIn('status_id', [6, 7]);
                });
            }
    
            if ($status_done == 1) {
                $q->where('is_send_bill', 0);
            }
    
            // ✅ Tambahan: pastikan customer punya minimal 1 order yang belum lunas
            // Exclude order yang statusnya sudah paid (status_id = 5)
            $q->whereDoesntHave('statuses', function ($s) {
                $s->whereIn('status_id', [7]);
            });
    
        })
        ->with(['orders' => function ($q) use ($transfortasi_type, $order_done, $status_done, $date_start, $date_end) {
    
            $q->where('transportation_type', $transfortasi_type)
              ->whereBetween('date', [$date_start, $date_end]);
    
            if ($order_done == 1) {
                $q->whereDoesntHave('statuses', function ($s) {
                    $s->whereIn('status_id', [6, 7]);
                });
            }
    
            if ($status_done == 1) {
                $q->where('is_send_bill', 0);
            }
    
            // ✅ Samakan filter dengan whereHas di atas
            $q->whereDoesntHave('statuses', function ($s) {
                $s->whereIn('status_id', [7]);
            });
    
        }])
        ->select('id', 'name', 'phone')
        ->get()
        // ✅ Filter customer yang orders-nya kosong setelah eager load
        ->filter(function ($customer) {
            return $customer->orders->isNotEmpty();
        })
        ->values(); // reset index
    
        return Datatables::of($customers)->make(true);
    }

    public function storeApi(Request $request)
    {
        //
        $customer = null;
        $success = false;

        $phone = $request->input('phone');
        if(!preg_match('/^(\+62)+/', $request->input('phone'))) {
            
            $phone = '+62'.substr($phone, 1);
        }

        // check phonenumber
        $check = Customer::where('phone', $phone)->get();

        if($check->count() == 0) {
            
            $data = $request->all();
            $data['phone'] = $phone;

            $customer = Customer::create($data);

            $success = true;
            $message = 'data berhasil ditambah';
        } else {

            $message = 'no hp sudah ada!';
        }

        return response()->json(['success' => $success, 'data' => $customer, 'message' => $message]);
    }



    /**
     * 
     */

    public function bill()
    {
        return view('pages/customer/bill');
    }

    public function getOrderActive($id, $transfortasi_type, $date_start, $date_end, $status)
    {
        // DB::enableQueryLog(); // Enable query log

        $customer = Customer::join('orders as b', 'b.customer_id', '=', 'customers.id')
            // ->with(['orders' => function($filter) use($transfortasi_type, $date_start, $date_end) {
            //     $filter->whereNotIn('orders.id', function($query) use($transfortasi_type) {
            //         $query->select('order_id')->from('order_status')->whereIn('status_id', [5, 6, 7]);
            //     })
            //     ->where('orders.transportation_type', $transfortasi_type)
            //     ->whereBetween('orders.date', [$date_start, $date_end]);
            // }])
            // ->with('orders.orderFees')
            ->select('customers.*')
            ->where('customers.id', $id)
            ->where('b.transportation_type', $transfortasi_type)
            //->whereBetween('b.date', [$date_start, $date_end])
            ->first();


            $orders = Order::where('customer_id', $id)
                ->with('orderFees')
                ->with('statuses');
                
                if($status == 1) {
                    $orders = $orders->whereNotIn('orders.id', function($query) use($transfortasi_type) {
                        $query->select('order_id')->from('order_status')->whereIn('status_id', [5, 6, 7]);
                    });
                }

                $orders = $orders->where('orders.transportation_type', $transfortasi_type)
                ->whereBetween('orders.date', [$date_start, $date_end])
                ->get();

            
            $customer->orders = $orders;

        // dd(DB::getQueryLog()); // Show results of log
        
        return response()->json(['success' => true, 'data' => $customer]);
    }
}
