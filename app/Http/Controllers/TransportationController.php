<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Transportation;
use Illuminate\Support\Facades\Auth;
use SweetAlert;

class TransportationController extends Controller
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
        $transportations = Transportation::all();

        return view('pages/transportation/index', ["transportations" => $transportations]);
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
        Transportation::create($data);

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
        $transportation = Transportation::find($id);

        return view('pages/transportation/edit', ["transportation" => $transportation]);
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
        Transportation::find($id)->update($request->all());

        alert()->success('Data berhasil di update', 'Selamat');

        // return back();
        return redirect('/transportation');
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
        $model = Transportation::find($id);
        $model->delete();
        
        alert()->success('Data berhasil di hapus', 'Selamat');

        return back();
    }


    /**
     * 
     */
    public function getAll()
    {
        $transportations = Transportation::all();

        return response()->json(['success' => true, 'data' => $transportations]);
    }
}
