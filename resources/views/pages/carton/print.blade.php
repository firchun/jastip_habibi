<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karton</title>

    <style>
        table {
            width: 100%;
            font-size: 10px;
        }

        table {
            font-family: sans-serif;
            color: #232323;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid #999;
            padding: 4px 10px;
        }
    </style>
</head>

<body>

    <h3>{{ $carton->name }}</h3>
    <table class="table table-bordered table-hover" id="table">
        <tbody>
            <tr>
                <td width="20%">Tanggal</td>
                <td>{{ $carton->date }}</td>
                <td rowspan="5" width="10%"><img src="data:image/png;base64, {!! $qr !!}"></td>
            </tr>
            <tr>
                <td>Estimasi</td>
                <td>{{ $carton->date_estimation }}</td>
            </tr>
            <tr>
                <td>Transfortasi</td>
                <td>{{ $carton->transportation->name }}</td>
            </tr>
            <tr>
                <td>Asal</td>
                <td>{{ $carton->subdivisi->name }}</td>
            </tr>
            <tr>
                <td>Tujuan</td>
                <td>{{ $carton->subdivision->name }}</td>
            </tr>
        </tbody>
    </table>

    <h3>Jastip:</h3>
    <table class="table table-bordered table-hover" id="table-order">
        <thead>
            <tr>
                <th>No</th>
                <th>Resi</th>
                <th width="60">Date</th>
                <th>Pelanggan</th>
                <th>Cabang</th>
                <th>Berat</th>
                <th>Total Harga</th>
                <th>Bayar</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                $berat = 0;
                $no = 1;
            @endphp
            @foreach ($carton->orderCartons as $order)
                @php
                
                    $status = DB::table('orders')
                        ->where('id', $order->id)
                        ->select(DB::raw('count(*) as count'))
                        ->whereIn('id', function ($query) {
                            $query
                                ->select('order_id')
                                ->from('order_status')
                                ->whereIn('status_id', [5]);
                        })
                        ->count();
                @endphp
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $order->no_resi }}</td>
                    <td>{{ $order->date }}</td>
                    <td><strong>{{ $order->customer->name }}</strong><br />{{ $order->customer->phone }}</td>
                    <td>{{ $order->subdivision->name }}</td>
                    <td align="right">{{ $order->weight_item }}</td>
                    <td align="right">{{ $order->total_fee }}</td>
                    <td align="right">{{ $status != 0 ? 'Lunas' : 'Belum' }} </td>
                </tr>
                @php
                    $total = $total + $order->total_fee;
                    $berat = $berat + $order->weight_item;
                    
                @endphp
            @endforeach
            <tr>
                <td colspan=5>Total</td>
                <td align="right">{{ $berat }}</td>
                <td align="right"><strong> Rp {{ number_format($total,0) }}</strong></td>
                <td align="right"></td>

            </tr>
        </tbody>
    </table>

</body>

</html>
