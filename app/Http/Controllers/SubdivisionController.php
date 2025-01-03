<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Subdivision;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use SweetAlert;
use DataTables;
use DB;

class SubdivisionController extends Controller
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
        $subdivisions = Subdivision::all();

        return view('pages/subdivision/index', ["subdivisions" => $subdivisions]);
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
        $data = $request->all();
        Subdivision::create($data);

        alert()->success('Data berhasil di tambah', 'Selamat');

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
        //
        $subdivision = Subdivision::find($id);
        $prices = DB::table('subdivision_prices')
            ->join('subdivisions as b', 'b.id', '=', 'subdivision_prices.subdivision_id_to')
            ->select(
                'subdivision_prices.id',
                'subdivision_prices.price',
                'subdivision_prices.type',
                'b.name'
            )
            ->where('subdivision_id', $id)->orderBy('subdivision_id_to')->orderBy('type')->get();

        $subdivisions = Subdivision::where('id', '!=', $id)->pluck('name', 'id');

        return view('pages/subdivision/show', ['subdivision' => $subdivision, 'prices' => $prices, 'subdivisions' => $subdivisions]);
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
        $subdivision = Subdivision::find($id);

        return view('pages/subdivision/edit', ["subdivision" => $subdivision]);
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
        Subdivision::find($id)->update($request->all());

        alert()->success('Data berhasil di update', 'Selamat');

        // return back();
        return redirect('/subdivision');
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
        $model = Subdivision::find($id);
        $model->delete();
        
        alert()->success('Data berhasil di hapus', 'Selamat');

        return back();
    }

    /**
     * 
     */
    public function getAll()
    {
        $subdivisions = Subdivision::all();

        return response()->json(['success' => true, 'data' => $subdivisions]);
    }

    public function getByUser()
    {
        $subdivisions = Subdivision::where('id', \Auth::user()->subdivision->id)->get();

        return response()->json(['success' => true, 'data' => $subdivisions]);
    }

    public function getFrom()
    {
        // if(User::isAdministrator()) {
        //     $subdivisions = Subdivision::all();
        // } else {
        //     $subdivisions = Subdivision::where('id', \Auth::user()->subdivision->id)->get();
        // }
        
        // bersdasarkan role dan karton tujuan
          if(Auth::user()->role==1) {
            $subdivisions = Subdivision::all();
        } else {
            if(Auth::user()->subdivision_id!=1){
                $subdivisions = Subdivision::all();
            }else{
            $subdivisions = Subdivision::where('id', \Auth::user()->subdivision->id)->get();
                
            }
        }

        return response()->json(['success' => true, 'data' => $subdivisions]);
    }

    public function getPrice($from, $to, $type)
    {
        if($from != null && $to != null && $type != null) {
            $prices = DB::table('subdivision_prices')
                ->where('subdivision_id', $from)
                ->where('subdivision_id_to', $to)
                ->where('type', $type)
                ->orderBy('price', 'ASC')
                ->get();
        } else {
            $price = collect();
        }

        return response()->json(['success' => true, 'data' => $prices]);
    }


    /**
     * Price
     */
    public function storePrice(Request $request)
    {
        //
        
        $subdivision_id = $request->input('subdivision_id');
        $subdivision_id_to = $request->input('subdivision_id_to');
        $price = $request->input('price');
        $type = $request->input('type');

        $data = [
            [
                'subdivision_id' => $subdivision_id,
                'subdivision_id_to' => $subdivision_id_to,
                'type' => $type,
                'price' => $price,
            ]
        ];

        DB::table('subdivision_prices')->insert($data);

        alert()->success('Data berhasil di tambah', 'Selamat');

        return back();
    }

    public function destroyPrice($id)
    {
        //
        $model = DB::table('subdivision_prices')->where('id', $id);
        $model->delete();
        
        alert()->success('Data berhasil di hapus', 'Selamat');

        return back();
    }
}
