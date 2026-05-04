<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Fee;

use SweetAlert;
use DataTables;

class FeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $fees = Fee::all();

        return view('pages/fee/index', ["fees" => $fees]);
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
        Fee::create($data);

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
        $fee = Fee::find($id);

        return view('pages/fee/edit', ["fee" => $fee]);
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
        Fee::find($id)->update($request->all());

        alert()->success('Data berhasil di update', 'Selamat');

        // return back();
        return redirect('/fee');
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
        $model = Fee::find($id);
        $model->delete();
        
        alert()->success('Data berhasil di hapus', 'Selamat');

        return back();
    }

    /**
     * 
     */
    public function getAll()
    {
        $fees = Fee::all();

        return response()->json(['success' => true, 'data' => $fees]);
    }
}
