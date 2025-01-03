<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Orderstatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Subdivision;

use SweetAlert;
use DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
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

        return view('pages/user/index', [
            "subdivisions"         => $subdivisions
        ]);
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
        $user = Auth::user();
    
        // Periksa jika user ada dan role tidak termasuk dalam 1, 2, 3, 4, atau 5
        if ($user && !in_array($user->role, [1, 2, 3])) {
            Auth::logout(); // Logout user
            redirect('/login')->with('error', 'Anda tidak memiliki akses.'); // Redirect ke halaman login dengan pesan error
        }else{
            
        $data = $request->all();
        $data['password'] =  Hash::make('password');

        $imageName = 'default.jpg';
        if ($request->has('avatar')) {

            $file = $request->file('avatar');
            $imageName = Str::random(10) . '.' . 'png';
            $file->move('img/user', $imageName);

            $data['avatar'] = $imageName;
        }

        User::create($data);

        alert()->success('Data berhasil di tambah', 'Selamat');

        return back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $subdivisions = Subdivision::pluck('name', 'id');
        $user = User::find($id);
        $orders_status = Orderstatus::where('user_id', $id);
        if ($user->subdivision_id == 1) {
            $orders_status =  $orders_status->whereIn('status_id', [1]);
        } else {
            $orders_status =  $orders_status->whereIn('status_id', [7]);
        }
        $orders_status = $orders_status->orderBy('date', 'DESC')
            ->get();
        return view('pages/user/show', [
            "subdivisions" => $subdivisions,
            'user' => $user,
            'orders_status' => $orders_status,
        ]);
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
        $subdivisions = Subdivision::pluck('name', 'id');

        $user = User::find($id);

        return view('pages/user/edit', ["subdivisions" => $subdivisions, 'user' => $user]);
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
        $data = $request->all();

        if ($request->has('password')) {
            $data['password'] =  Hash::make($request->input('password'));
        }

        $imageName = 'default.jpg';
        if ($request->has('avatar')) {

            $file = $request->file('avatar');
            $imageName = Str::random(10) . '.' . 'png';
            $file->move('img/user', $imageName);

            $data['avatar'] = $imageName;
        }

        User::find($id)->update($data);

        alert()->success('Data berhasil di update', 'Selamat');

        if ($request->has('password')) {

            return redirect('/');
        } else {

            return redirect('/user');
        }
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
        $model = User::find($id);
        $model->delete();

        alert()->success('Data berhasil di hapus', 'Selamat');

        return back();
    }



    /**
     * 
     */
    public function datatable()
    {
        $user = User::with('subdivision')
            ->get();

        return Datatables::of($user)->make(true);
    }





    public function password()
    {
        //
        $user = User::find(\Auth::id());

        return view('pages/user/password', ["user" => $user]);
    }


    /**
     * 
     */
    public function getChartDay($id)
    {

        $user = User::find($id);
        $date = date('Y-m-d', strtotime('-6 day'));

        $data_total = [];
        //seluruh
        $data_done = [];
        $data_notdone = [];
        $dates = [];

        for ($day = 0; $day < 7; $day++) {

            $date_loop = date('Y-m-d', strtotime('+' . $day . ' day', strtotime($date)));

            // total
            $order_total_count = Order::where('date', $date_loop);

            array_push($data_total, $order_total_count->count());

            if ($user->subdivision_id == 1) :
                // done
                $order_done_count = Orderstatus::where('date', $date_loop)
                    ->whereIn('status_id', [1])->where('user_id', $id);

                array_push($data_done, $order_done_count->count());
            else :
                // done
                $order_done_count = Orderstatus::where('date', $date_loop)
                    ->whereIn('status_id', [7])->where('user_id', $id);

                array_push($data_done, $order_done_count->count());
            endif;


            // dates
            array_push($dates, substr($date_loop, 5, 5));



            /**
             * Revenue
             */
        }

        $data = [
            'data_total'    => $data_total,
            'data_done'     => $data_done,
            'dates'         => $dates,
        ];
        return response()->json(['success' => true, 'data' => $data]);
    }
}
