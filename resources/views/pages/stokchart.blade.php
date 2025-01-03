<div id="stokchartudara" style="height: 450px; width: 100%;"></div>
 <script type="text/javascript" src="https://canvasjs.com/assets/script/jquery-1.11.1.min.js"></script>
    <script type="text/javascript" src="https://canvasjs.com/assets/script/canvasjs.stock.min.js"></script>
    <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script type="text/javascript">
        window.onload = function() {
            var dataPoints1 = [],
                dataPoints2 = [];
            var stockChart = new CanvasJS.StockChart("stokchartudara", {
                theme: "light1",
                animationEnabled: true,
                title: {
                    text: "Grafik Input Paket Udara Jastip Habibi",
                    fontColor: "#10aded",
                    fontFamily: "Poppins",
                    fontSize: 20,
                    padding: 10
                },
                // subtitles: [{
                //     text: "No of Trades: BTC/USD vs BTC/EUR"
                // }],
                charts: [{
                    axisY: {
                        title: "Jumlah Paket",
                        includeZero: true
                    },
                    toolTip: {
                        shared: false
                    },
                    legend: {
                        cursor: "pointer",
                        itemclick: function(e) {
                            if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries
                                .visible)
                                e.dataSeries.visible = false;
                            else
                                e.dataSeries.visible = true;
                            e.chart.render();
                        }
                    },
                    data: [{
                            showInLegend: true,
                            name: "Total Sudah diambil",
                            yValueFormatString: "#,##0",
                            xValueType: "dateTime",
                            color: "#008FEB",
                            indexLabel: "{y}",
                            dataPoints: dataPoints1
                        },
                        {
                            showInLegend: true,
                            name: "Total Belum diambil",
                            yValueFormatString: "#,##0",
                            xValueType: "dateTime",
                            color: "#00E396",
                            indexLabel: "{y}",
                            dataPoints: dataPoints2
                        }
                    ]
                }],
                rangeSelector: {
                    enabled: false
                },
                navigator: {
                    data: [{
                        dataPoints: dataPoints2
                    }],
                    slider: {
                        minimum: new Date(2022, 06, 01),
                        maximum: Date.now()
                    }
                }
            });

            $.getJSON("{{ url('/') }}/order/grafik-udara-api", function(data) {
                for (var i = 0; i < data.length; i++) {
                    for (var j = 0; j < data[i].length; j++) {
                        dataPoints1.push({
                            x: new Date(data[i][j].date),
                            y: data[i][j].jumlah_sudah
                        });
                        dataPoints2.push({
                            x: new Date(data[i][j].date),
                            y: data[i][j].jumlah_belum
                        });

                        console.log(data[i][j].date);
                    }

                }

                stockChart.render();
            });

        }
    </script>