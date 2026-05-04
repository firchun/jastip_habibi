<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use DB;

class OrdersExport implements FromCollection, WithHeadings
{
    private $carton_id = null;

    public function __construct($carton_id)
    {
        $this->carton_id = $carton_id;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
         $statusCount = DB::table('orders')
                    ->select(DB::raw('count(*) as count'))
                    ->whereIn('id', function ($query) {
                        $query
                            ->select('order_id')
                            ->from('order_status')
                            ->whereIn('status_id', [5]);
                    })
                    ->count();

        $orders = Order::join('carton_order as b', 'b.order_id', '=', 'orders.id')
            ->join('customers as c', 'c.id', '=', 'orders.customer_id')
            ->join('subdivisions as d', 'd.id', '=', 'orders.subdivision_id')
            ->join('order_status as os', 'orders.id', '=', 'os.order_id')
            ->select(
                'orders.date',
                'orders.no_resi',
                'c.name as customer_name',
                'orders.total_fee',
                'c.phone',
                'd.name',
                'orders.weight_item',
                'orders.weight_volume',
                'orders.postal_fee',
                DB::raw("(CASE WHEN orders.transportation_type = 1 THEN 'Udara' ELSE 'Laut' END) as via"),
                DB::raw("(CASE WHEN $statusCount = 0 THEN 'Lunas' ELSE 'Belum' END) as bayar"),
                'orders.description'
            )
            ->where('b.carton_id', $this->carton_id)
            ->orderBy('b.id', 'ASC')
            ->groupBy('os.order_id')
            ->get();
        
        return $orders;
    }

    public function headings(): array
    {
        return [
            'TANGGAL',
            'RESI',
            'PELANGGAN',
            'TOTAL',
            'HP',
            'TUJUAN',
            'BERAT ITEM',
            'BERAT VOLUME',
            'ONGKOS KIRIM',
            'VIA',
            'BAYAR',
            'KETERANGAN'
            
        ];
    }
}
