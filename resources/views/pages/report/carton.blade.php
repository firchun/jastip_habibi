<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>

        .wrapper {
            /* width: 800px; */
        }

        .column {
            width: 30%;
            padding: 0 10px 10px 0;
            float: left;
        }

        .table {
            width: 100%;
            font-family: sans-serif;
            color: #232323;
        }

            .table, .table th, .table td {
                border: 1px solid #efefef;
                padding: 0px;
            }

            .table tr {
                background-color: #efefef;
            }

            .table td {
                padding: 5px 3px;
            }

            .table thead tr {
                background-color: #ffa800;
                color: black;
            }

            .table tbody {
                font-size: 12px;
            }

            .table tr.done {
                background-color: #3699ff;
                color: white;
            }


        .table-dec {
            font-family: sans-serif;
            color: #232323;
            margin-bottom: 20px;
            border: none !important;
        }

            .table-dec td, .table-dec th {
                padding: 5px;
            }




        .page_break { page-break-before: always; }
        
    </style>

</head>
<body>


    <div>
        <table class="table-dec" cellspacing="0" cellpadding="0">
            <tr><th colspan="2">{{ $type_carton_name }} {{ $subdivision->name }}</th></tr>
            <tr><td>Tanggal</td><td> : <i>{{ $date }}</i></td></tr>
            <tr><td>Transportasi</td><td> : Via {{ $type_name }}</td></tr>
        </table>
    </div>


    <div class="wrapper">   
    
    
        @foreach ($cartons as $idx => $carton)

            <div class="column"> <!-- style="{{ ($idx % 3) != 0? 'float: left;': '' }}" -->

                <table class="table">
                    <thead>
                        <tr><th colspan="2">{{ $carton->name }}</th></tr>
                        <tr><th colspan="2">{{ $carton->transportation->name }}, Via {{ $carton->transportation->type == 1? 'Udara': 'Laut' }}</th></tr>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($carton->orderCartons as $index => $order)  

                            <tr class="{{ $order->done == true? 'done': '' }}">
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $order->customer->name }}</td>
                            </tr>

                        @endforeach

                    </tbody>
                </table>

            </div>

            @if($idx % 3 == 2)
            <div class="page_break"></div>
            @endif

        @endforeach

    </div>

</body>
</html>