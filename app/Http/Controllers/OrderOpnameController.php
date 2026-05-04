<?php

namespace App\Http\Controllers;

use App\Models\OrderOpname;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderOpnameController extends Controller
{
    public function index()
    {
        return view('pages.opname.index');
    }
    public function store(Request $request)
    {
        // Validasi data
        $validatedData = $request->validate([
            'no_resi' => 'nullable|string',
            'user_id' => 'nullable|integer',
            'order_id' => 'nullable|string',
            'customer_id' => 'nullable|string',
            'price' => 'nullable|numeric',
            'weight_item' => 'nullable|numeric',
            'weight_volume_length' => 'nullable|numeric',
            'month' => 'nullable',
            'year' => 'nullable',
            'transportation_type' => 'numeric',
        ]);
        $validatedData['user_id'] = $request->user_id ?? Auth::id();
        $validatedData['month'] = $request->month ?? date('m');
        $validatedData['year'] = $request->year ?? date('Y');
        
        $check_lunas =  Order::where('id', $request->order_id)
                                ->whereHas('order_status', function ($query) {
                                    $query->where('status_id', 5);
                                })
                                ->exists() ? 1 : 2;
        $validatedData['pembayaran'] = $check_lunas;

        $data = OrderOpname::create($validatedData);

        return response()->json([
            'message' => 'Data berhasil disimpan!',
            'data' => $data
        ], 201);
    }
 public function data(Request $request)
    {
        $mode = $request->get('filter_mode');
        $day = $request->get('day');
        $month = $request->get('month');
        $year = $request->get('year');
        $type = $request->get('type');
        $pembayaran = $request->get('pembayaran');
    
        $query = OrderOpname::with(['order', 'user', 'customer']);
    
       if (!empty($day) && !empty($month) && !empty($year) && $day != 0 ) {
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month)
                  ->whereDay('created_at', $day);
        } else {
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
        }
    
        // Filter Tambahan
        if ($type && $type != 0) {
            $query->where('transportation_type', $type);
        }
        
        if ($pembayaran && $pembayaran != '-') {
            $query->where('pembayaran', $pembayaran);
        }
    
        $data = $query->get();
    
        return response()->json($data);
    }
}