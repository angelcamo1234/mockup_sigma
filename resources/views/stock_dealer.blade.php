@extends('layouts.app')
@section('title', '- Stock dealer')

@section('content')

<div class="form-group px-4">
    <small><strong>Actualizado al día {{ date('d/m/Y', strtotime('-1 day')) }}</strong></small>
    <h1 class="mb-3">STOCK DEALER</h1>
    <div class="mb-3 row col-12 col-md-6">
        <label for="marca" class="col-sm-2 col-form-label">MARCA</label>
        <div class="col-sm-10">
            <select name="marca" id="marca" class="form-select">
                <option value="HONDA">HONDA</option>
            </select>
        </div>
    </div>
    <div class="mb-3 row col-12 col-md-6">
        <label for="dealer" class="col-sm-2 col-form-label">DEALER</label>
        <div class="col-sm-10">
            <select name="dealer" id="dealer" class="form-select">
                <!-- <option value=""></option> -->
                <option value="SURMOTORS" selected>SUR MOTORS</option>
                    @for ($i = 2; $i <= 10; $i++)
                    <option value="DEALER {{ $i }}" {{ $i == 1 ? 'selected' : '' }}>DEALER {{ $i }}</option>
                    @endfor
            </select>
        </div>
    </div>
</div>

<div class="row m-3">
    <div class="col-12 col-md-6">
        <table class="table table-sm table-md">
            <tr>
                <th scope="col">Clasificación</th>
                <th scope="col">Stock</th>
                <th scope="col" class="text-danger">%</th>
            </tr>
            @foreach ($dealer as $d)
            <tr class="">
                <td>{{ $d->CLASIFICACION }}</td>
                <td>S/ {{ number_format($d->STOCK, 0, '.', ',') }}</td>
                <td class="text-danger">{{ $d->PORCENTAJE }}%</td>
            </tr>
            @endforeach
            <tr>
                <td style="background-color: #d9e1f2">TOTAL</td>
                <td style="background-color: #d9e1f2">S/ {{ number_format($dealer->reduce(function($o, $item) { return
                    $o += $item->STOCK; }, 0), 0, '.', ',') }}</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="3"></td>
            </tr>
            <tr>
                <td style="background-color: #ededed">MOS</td>
                <td style="background-color: #ededed">v</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="3"></td>
            </tr>
            <tr>
                <td style="background-color: #ededed">COSTO VENTA</td>
                <td style="background-color: #ededed">S/ 90,452</td>
                <td></td>
            </tr>
        </table>
    </div>
    <div class="col-12 col-md-6">
        <div id="my_chart">

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    Highcharts.chart('my_chart', {
    chart: {
        zoomType: 'xy'
    },
    title: {
        text: '. ', // Ots objetivo
        align: 'left'
    },
    /* subtitle: {
        text: 'Source: WorldClimate.com',
        align: 'left'
    }, */
    xAxis: [{
        categories: {!! json_encode($labels) !!},
        crosshair: true
    }],
    yAxis: [{ // Primary yAxis
        labels: {
            format: '{value}%',
            style: {
                color: '#FF0000'//Highcharts.getOptions().colors[2]
            }
        },
        title: {
            text: 'Participación',
            style: {
                color: '#FF0000'//Highcharts.getOptions().colors[2]
            }
        },
        opposite: true

    }, { // Secondary yAxis
        gridLineWidth: 0,
        title: {
            text: 'Stock',
            style: {
                color: Highcharts.getOptions().colors[0]
            }
        },
        labels: {
            format: '{value}',
            style: {
                color: Highcharts.getOptions().colors[0]
            }
        }

    }, { // Tertiary yAxis
        gridLineWidth: 0,
        title: {
            text: '',
            style: {
                color: Highcharts.getOptions().colors[1]
            }
        },
        labels: {
            format: '{value} mb',
            style: {
                color: Highcharts.getOptions().colors[1]
            }
        },
        opposite: true
    }],
    tooltip: {
        shared: true
    },
    /* legend: {
        layout: 'vertical',
        align: 'left',
        x: 80,
        verticalAlign: 'top',
        y: 55,
        floating: true,
        backgroundColor:
            Highcharts.defaultOptions.legend.backgroundColor || // theme
            'rgba(255,255,255,0.25)'
    }, */
    series: [{
        name: 'Stock',
        type: 'column',
        yAxis: 1,
        data: {!! json_encode($bars) !!},
        tooltip: {
            valueSuffix: ''
        }

    }, {
        name: 'Participación',
        type: 'spline',
        color: 'red',
        data: {!! json_encode($lines) !!},
        tooltip: {
            valueSuffix: ' %'
        }
    }],
    responsive: {
        rules: [{
            condition: {
                maxWidth: 500
            },
            chartOptions: {
                legend: {
                    floating: false,
                    layout: 'horizontal',
                    align: 'center',
                    verticalAlign: 'bottom',
                    x: 0,
                    y: 0
                },
                yAxis: [{
                    labels: {
                        align: 'right',
                        x: 0,
                        y: -6
                    },
                    showLastLabel: false
                }, {
                    labels: {
                        align: 'left',
                        x: 0,
                        y: -6
                    },
                    showLastLabel: false
                }, {
                    visible: false
                }]
            }
        }]
    }
});

</script>
@endsection