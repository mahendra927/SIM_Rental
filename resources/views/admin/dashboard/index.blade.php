@extends('templates.master')

@section('pwd', 'Dashboard')

@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')

<div class="card data-rendered">
    <div class="row">
        <div class="col-6">
            <div class="d-flex card-body">
                <h4>Selamat datang, {{auth()->user()->nama}} di admin panel</h4>
            </div>
        </div>
        <div class="col-6">
            <div class="d-flex card-body justify-content-end">
                <div class="form-group">
                    <select name="tahun" id="tahun" class="form-control-lg mr-2">
                        <option value="">Pilih tahun...</option>
                        @for($i = 2022; $i < 2030; $i++)
                            <option value="{{$i}}">{{$i}}</option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="canvas">
            <canvas id="myChart"></canvas>
        </div>

    </div>
</div>
@endsection

@section('script')
<script src="{{asset('assets/functions/admin/dashboard/main.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.1/chart.min.js"></script>
<script type="text/javascript">
    function assets(url) {
        var url = '{{ url("") }}/' + url;
        return "<a href='" +  url + "' target='_blank'><i class='fa fa-download fa-1x' aria-hidden='true'></i></a>";
    }

    // const labels = [
    //     "Januari",
    //     "Februari",
    //     "Maret",
    //     "April",
    //     "Mei",
    //     "Juni",
    //     "Juli",
    //     "Agustus",
    //     "September",
    //     "Oktober",
    //     "November",
    //     "Desember"
    // ];

    function renderChart(dataChart = [])
    {
        $("canvas#myChart").remove();
        $('.canvas').append("<canvas id=myChart style='min-height: 285px;'></canvas>")
        const color = [
            'rgba(36, 193, 159, 0.8)',
            'rgba(205, 122, 209, 0.8)',
            'rgba(122, 209, 152, 0.8)',
            'rgba(193, 179, 36, 0.8)',
            'rgba(203, 40, 40, 0.8)',
        ];
        const labels = [
            "Januari",
            "Februari",
            "Maret",
            "April",
            "Mei",
            "Juni",
            "Juli",
            "Agustus",
            "September",
            "Oktober",
            "November",
            "Desember"
        ];
        const data = {
            labels: labels,
            datasets: [{
                label: 'Grafik Transaksi',
                backgroundColor: color,
                borderColor: color,
                data: dataChart,
            }]
        };
        const config = {
            type: 'line',
            // type: 'bar',
            data: data,
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                },
                legend: {
                    display: false
                },
                tooltips: {
                    callbacks: {
                        label: function(tooltipItem, data) {
                            return data.datasets[tooltipItem.datasetIndex].data[tooltipItem.index] + ' Transaksi';
                        }
                    }
                }
            }
        };

        myChart = new Chart(
            document.getElementById('myChart'),
            config
        );
    }

    let dataChart = [];

    function getDataChart(tahun = 2022)
    {
        dataChart = [];
        var url = '{{ url("admin/chart") }}/' + tahun;
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(results) {
                $.each(results, function (i, v) { 
                    dataChart.push(v);
                });
                renderChart(dataChart);
            }
        });
    }

    // var tahun = 2022;
    $('#tahun').change(function() {
        let tahun = $(this).val();
        getDataChart(tahun);
        // dataChart = [];
        // var tahun = $(this).val();
        // var url = '{{ url("admin/chart") }}/' + tahun;
        // $.ajax({
        //     url: url,
        //     type: 'GET',
        //     dataType: 'json',
        //     success: function(results) {
        //         $.each(results, function (i, v) { 
        //             dataChart.push(v);
        //         });
        //         renderChart(dataChart);
                // $("canvas#myChart").remove();
                // $('.canvas').append("<canvas id=myChart style='min-height: 285px;'></canvas>")
                // $.each(results, function (i, v) { 
                //     dataChart.push(v);
                // });
                // const color = [
                //     'rgba(36, 193, 159, 0.8)',
                //     'rgba(205, 122, 209, 0.8)',
                //     'rgba(122, 209, 152, 0.8)',
                //     'rgba(193, 179, 36, 0.8)',
                //     'rgba(203, 40, 40, 0.8)',
                // ];
                // const labels = [
                //     "Januari",
                //     "Februari",
                //     "Maret",
                //     "April",
                //     "Mei",
                //     "Juni",
                //     "Juli",
                //     "Agustus",
                //     "September",
                //     "Oktober",
                //     "November",
                //     "Desember"
                // ];
                // const data = {
                //     labels: labels,
                //     datasets: [{
                //         label: 'Grafik Transaksi',
                //         backgroundColor: color,
                //         borderColor: color,
                //         data: dataChart,
                //     }]
                // };
                // const config = {
                //     type: 'line',
                //     // type: 'bar',
                //     data: data,
                //     options: {
                //         scales: {
                //             yAxes: [{
                //                 ticks: {
                //                     beginAtZero: true
                //                 }
                //             }]
                //         },
                //         legend: {
                //             display: false
                //         },
                //         tooltips: {
                //             callbacks: {
                //                 label: function(tooltipItem, data) {
                //                     return data.datasets[tooltipItem.datasetIndex].data[tooltipItem.index] + ' Transaksi';
                //                 }
                //             }
                //         }
                //     }
                // };

                // myChart = new Chart(
                //     document.getElementById('myChart'),
                //     config
                // );
        //     }
        // });
    });
    getDataChart();
</script>
@endsection
