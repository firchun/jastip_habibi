<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class QueryController extends Controller
{
    public function index()
    {
        return view('pages/query');
    }

    public function fetchData(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $type = $request->input('type');

        try {
            $query = "
                SELECT o.*, c.name AS customer_name
                FROM orders o
                JOIN customers c ON o.customer_id = c.id
                WHERE o.date BETWEEN ? AND ?
                AND o.transportation_type = ?
                AND EXISTS (
                    SELECT 1 FROM order_status os
                    WHERE os.order_id = o.id
                    AND os.status_id IN (1, 2)
                )
                AND NOT EXISTS (
                    SELECT 1 FROM order_status os
                    WHERE os.order_id = o.id
                    AND os.status_id IN (5, 7)
                )
                AND NOT EXISTS (
                    SELECT 1 FROM order_opname oo
                    WHERE oo.order_id = o.id
                )
                
            ";

            $results = DB::select($query, [$startDate, $endDate, $type]);

            return response()->json(['data' => $results]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }


    public function exportCsv(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'type' => 'required|integer',
        ]);
    
        // Ambil data menggunakan Query Builder
        $orders = DB::table('orders as o')
            ->join('customers as c', 'o.customer_id', '=', 'c.id')
            ->whereBetween('o.date', [$request->input('start_date'), $request->input('end_date')])
            ->where('o.transportation_type', $request->input('type'))
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('order_status as os')
                    ->whereRaw('os.order_id = o.id')
                    ->whereIn('os.status_id', [1, 2]);
            })
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('order_status as os')
                    ->whereRaw('os.order_id = o.id')
                    ->whereIn('os.status_id', [5, 7]);
            })
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('order_opname as oo')
                    ->whereRaw('oo.order_id = o.id');
            })
            ->select('o.*', 'c.name as customer_name')
            ->get();
    
        if ($orders->isEmpty()) {
            return response()->json(['error' => 'No data found'], 404);
        }
    
        // Konversi data menjadi CSV
        $csvData = [];
        $csvData[] = array_keys((array)$orders->first()); // Header CSV
    
        foreach ($orders as $order) {
            $csvData[] = (array)$order;
        }
    
        // Buat string CSV
        $csvContent = "";
        foreach ($csvData as $row) {
            $csvContent .= implode(",", $row) . "\n";
        }
    
        // Buat nama file
        $filename = "export_" . now()->format('Y-m-d_H-i-s') . ".csv";
    
        // Response CSV tanpa StreamedResponse
        return Response::make($csvContent, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}