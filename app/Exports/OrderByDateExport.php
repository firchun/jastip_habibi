<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use DB;

class OrderByDateExport implements FromCollection, WithHeadings
{
    private $date = null;
    private $type = null;
    private $transportation_type = null;
    private $subdivision_id = null;

    public function __construct($date, $type, $transportation_type, $subdivision_id)
    {
        $this->date = $date;
        $this->type = $type;
        $this->transportation_type = $transportation_type;
        $this->subdivision_id = $subdivision_id;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $orders = null;

        /**
         * By date created
         */
        if($this->type == 1) {
            
            $orders = Order::join('customers as c', 'c.id', '=', 'orders.customer_id')
            ->join('subdivisions as d', 'd.id', '=', 'orders.subdivision_id')
            ->select(
                'orders.no_resi',
                'orders.date',
                'c.name as customer_name',
                'c.phone',
                'd.name',
                'orders.weight_item',
                'orders.weight_volume',
                'orders.postal_fee',
                'orders.total_fee',
                DB::raw("(CASE WHEN orders.transportation_type = 1 THEN 'Udara' ELSE 'Laut' END) as via"),
                'orders.description'
            )
            ->where('date', $this->date)
            ->where('subdivision_id', $this->subdivision_id);

            if($this->transportation_type > 0)
            $orders = $orders->where('transportation_type', $this->transportation_type);

            $orders = $orders->get();
        }

        /**
         * By date takked
         */
        if($this->type == 2) {
            
            $orders = Order::join('customers as c', 'c.id', '=', 'orders.customer_id')
            ->join('subdivisions as d', 'd.id', '=', 'orders.subdivision_id')
            ->join('order_status as e', function($q) {
                $q->on('e.order_id', '=', 'orders.id')
                    ->where('e.status_id', '=', 7)
                    ->where('e.date', $this->date);
            })
            ->select(
                'orders.no_resi',
                'orders.date',
                'c.name as customer_name',
                'c.phone',
                'd.name',
                'orders.weight_item',
                'orders.weight_volume',
                'orders.postal_fee',
                'orders.total_fee',
                DB::raw("(CASE WHEN orders.transportation_type = 1 THEN 'Udara' ELSE 'Laut' END) as via"),
                'orders.description'
            )
            ->where('subdivision_id', $this->subdivision_id);

            if($this->transportation_type > 0)
            $orders = $orders->where('transportation_type', $this->transportation_type);

            $orders = $orders->get();
        }


        /**
         * By date paid
         */
        if($this->type == 3) {
            
            $orders = Order::join('customers as c', 'c.id', '=', 'orders.customer_id')
            ->join('subdivisions as d', 'd.id', '=', 'orders.subdivision_id')
            ->join('order_status as e', function($q) {
                $q->on('e.order_id', '=', 'orders.id')
                    ->where('e.status_id', '=', 5)
                    ->where('e.date', $this->date);
            })
            ->select(
                'orders.no_resi',
                'orders.date',
                'c.name as customer_name',
                'c.phone',
                'd.name',
                'orders.weight_item',
                'orders.weight_volume',
                'orders.postal_fee',
                'orders.total_fee',
                DB::raw("(CASE WHEN orders.transportation_type = 1 THEN 'Udara' ELSE 'Laut' END) as via"),
                'orders.description'
            )
            ->where('subdivision_id', $this->subdivision_id);

            if($this->transportation_type > 0)
            $orders = $orders->where('transportation_type', $this->transportation_type);

            $orders = $orders->get();
        }

        return $orders;
    }

    public function headings(): array
    {
        return [
            'RESI',
            'TANGGAL',
            'PELANGGAN',
            'HP',
            'TUJUAN',
            'BERAT ITEM',
            'BERAT VOLUME',
            'ONGKOS KIRIM',
            'TOTAL',
            'VIA',
            'KETERANGAN'
        ];
    }
}
