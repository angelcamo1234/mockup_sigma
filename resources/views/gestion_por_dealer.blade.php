@extends('layouts.app')
@section('title', '- Gestión por dealer')

@section('content')

<div class="form-group px-4">
    <small><strong>Actualizado al día {{ date('d/m/Y', strtotime('-1 day')) }}</strong></small>
    <h1 class="mb-3">GESTIÓN POR DEALER</h1>
    <div class="mb-3 row col-12 col-md-6">
        <label for="marca" class="col-sm-2 col-form-label">MARCA</label>
        <div class="col-sm-10">
            <select name="marca" id="marca" class="form-select">
                <option value="CUPRA">Cupra</option>
                <option value="DONGFENG">Dongfeng</option>
                <option value="FOTON">Fotón</option>
                <option value="GEELY">Geely</option>
                <option value="HONDA" selected>Honda</option>
                <option value="HYUNDAI">Hyundai</option>
                <option value="HYUNDAI_CAMION">Hyundai Camión</option>
                <option value="JETOUR">Jetour</option>
                <option value="KAIYI">Kaiyi</option>
                <option value="KARRY">Karry</option>
                <option value="KYC">KYC</option>
                <option value="OTROS">Otras marcas</option>
                <option value="SEAT">Seat</option>
                <option value="SSANGYONG">Ssangyong</option>
                <option value="VOLKSWAGEN">Volkswagen</option>
                <option value="VOLKSWAGEN_CAMION">Volkswagen Camión</option>
                <option value="ZX_AUTOS">ZX Autos</option>
            </select>
        </div>
    </div>
    <div class="mb-3 row col-12 col-md-6">
        <label for="dealer" class="col-sm-2 col-form-label">SEDE</label>
        <div class="col-sm-10">
            <select name="dealer" id="dealer" class="form-select">
                <option value="venezuela" selected>Aqp Venezuela</option>
                <option value="aviacion">Aqp Aviacion</option>
                <option value="moquegua">Moquegua</option>
                <option value="ilo">Ilo</option>
                <option value="juliaca">Juliaca</option>
                <option value="camana">Aqp Camaná</option>
                <!-- @for ($i = 2; $i <= 10; $i++)
                    <option value="DEALER {{ $i }}">DEALER {{ $i }}</option>
                @endfor -->
            </select>
        </div>
    </div>
    <div class="mb-3 row col-12 col-md-6">
        <label for="servicio" class="col-sm-2 col-form-label">SERVICIO</label>
        <div class="col-sm-10">
            <select name="servicio" id="servicio" class="form-select">
                <option value="MECANICA">MECÁNICA</option>
                <option value="PYP">PYP</option>
                <!-- <option value="MESÓN">MESÓN</option> -->
            </select>
        </div>
    </div>
    <div class="mb-3 row col-6 col-md-6">
        <label for="anio" class="col-sm-2 col-form-label">AÑO</label>
        <div class="col-sm-10">
            <select name="anio" id="anio" class="form-select">
                <!-- <option value="2021">2021</option>
                <option value="2022" selected>2022</option>
                <option value="2023">2023</option> -->
                <option value="2024" selected>2024</option>
                <option value="2025">2025</option>
            </select>
        </div>
    </div>
    <div class="mb-3 row col-6 col-md-6">
        <div class="col-sm-6">
            <button type="button" class="btn btn-primary" onclick="actualizarMeses()">Buscar</button>
        </div>
    </div>
</div>

<div class="row m-3">
    <!-- <div class="grid-container text-center">
        <div>
            <table class="col-12 tb-border">
                <tr>
                    <th width="100" class="text-center" rowspan="2" style="background-color: #5c7290; color: white; height: 81px;">INVENTARIO</th>
                    <td width="100">Valor</td>
                    <td>S/ 300,000</td>
                </tr>
                <tr>
                    <td>MOS</td>
                    <td>1.50</td>
                </tr>
            </table>
        </div>
        <div>
            <table class="col-12 tb-border">
                <tr>
                    <th width="100" class="text-center" rowspan="3" style="background-color: #266e1a; color: white; height: 81px;">REPUESTOS</th>
                    <td width="100">META</td>
                    <td>S/ 40,000</td>
                </tr>
                <tr>
                    <td rowspan="2">AVANCE</td>
                    <td>S/ 35,000</td>
                </tr>
                <tr>
                    <td class="bg-yellow text-yellow">88%</td>
                </tr>
            </table>
        </div>
        <div>
            <table class="col-12 tb-border">
                <tr>
                    <th width="100" class="text-center" rowspan="3" style="background-color: #7d1417; color: white; height: 81px;">MEC</th>
                    <td width="100">META</td>
                    <td>400</td>
                </tr>
                <tr>
                    <td rowspan="2">AVANCE</td>
                    <td>350</td>
                </tr>
                <tr>
                    <td class="bg-yellow text-yellow">88%</td>
                </tr>
            </table>
        </div>
        
        <div>
            <table class="col-12 tb-border">
                <tr>
                    <th width="100" class="text-center" rowspan="3" style="background-color: #854615; color: white; height: 81px;">PYP</th>
                    <td width="100">META</td>
                    <td>65</td>
                </tr>
                <tr>
                    <td rowspan="2">AVANCE</td>
                    <td>60</td>
                </tr>
                <tr>
                    <td class="bg-yellow text-yellow">92%</td>
                </tr>
            </table>
        </div>
        
    </div> -->
    <div class="mt-3 overflow-auto">
        <table class="table">
            <tr>
                <td class="bg-yellow text-red" style="background-color: rgba(255, 192, 0, .2)!important">MEC</td>
                @foreach ($meses as $mes)
                    <td class="text-center bg-primary text-white mes-header">{{ $mes }}</td>
                @endforeach
                <td class="text-center bg-secondary text-white">Promedio</td>
            </tr>
            <tr>
                <td style="background-color: #ddebf7">Facturación</td>
                @foreach ($facturacion as $f)
                    <td class="text-center facturacion-data" style="font-size: 14px">S/ {{ number_format($f, 0, '.', ',') }}</td>
                @endforeach
            </tr>
            <tr>
                <td colspan="14"></td>
            </tr>
            <tr>
                <td style="background-color: #ddebf7">Ots</td>
                @foreach ($ots as $o)
                    <td class="text-center ots-data" style="font-size: 14px">{{ $o }}</td>
                @endforeach
            </tr>
            <tr>
                <td colspan="14"></td>
            </tr>
            <tr>
                <td style="background-color: #ddebf7">Ticket</td>
                @foreach ($ticket as $t)
                    <td class="text-center ticket-data" style="font-size: 14px">S/ {{ number_format($t, 0, '.', ',') }}</td>
                @endforeach
            </tr>
        </table>
    </div>
    <div class="row">
        <div class="col-12 col-md-6" id="primer_cuadro"></div>
        <div class="col-12 col-md-6" id="segundo_cuadro"></div>
    </div>
</div>

@endsection

@section('scripts')
@php
    array_pop($ots);
@endphp
<script>

let chart1, chart2;

chart1 = Highcharts.chart('primer_cuadro', {
    chart: {
        type: 'spline'
    },
    title: {
        text: 'Tickets por mes'
    },
    /* subtitle: {
        text: 'Source: ' +
            '<a href="https://en.wikipedia.org/wiki/List_of_cities_by_average_temperature" ' +
            'target="_blank">Wikipedia.com</a>'
    }, */
    xAxis: {
        categories: {!! json_encode($meses) !!},
        accessibility: {
            description: 'Months of the year'
        }
    },
    yAxis: {
        title: {
            text: 'Ticket'
        },
        labels: {
            formatter: function () {
                console.log(this)
                return this.value;
            }
        }
    },
    tooltip: {
        crosshairs: true,
        shared: true
    },
    plotOptions: {
        spline: {
            marker: {
                radius: 4,
                lineColor: '#666666',
                lineWidth: 1
            }
        }
    },
    series: [{
        name: 'Ticket',
        marker: {
            symbol: 'circle'
        },
        data: {!! json_encode($ticket_grafico) !!},

    }]
});



chart2 = Highcharts.chart('segundo_cuadro', {
    chart: {
        zoomType: 'xy'
    },
    title: {
        text: 'Ots objetivo',
        align: 'left'
    },
    /* subtitle: {
        text: 'Source: WorldClimate.com',
        align: 'left'
    }, */
    xAxis: [{
        categories: {!! json_encode($meses) !!},
        crosshair: true
    }],
    yAxis: [{ // Primary yAxis
        labels: {
            format: '{value}%',
            style: {
                color: Highcharts.getOptions().colors[2]
            }
        },
        title: {
            text: 'Cumplimiento',
            style: {
                color: Highcharts.getOptions().colors[2]
            }
        },
        opposite: true

    }, { // Secondary yAxis
        gridLineWidth: 0,
        title: {
            text: 'OTs',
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
        name: 'OTs MEC',
        type: 'column',
        yAxis: 1,
        data: {!! json_encode($ots) !!},
        tooltip: {
            valueSuffix: ''
        }

    },{
        name: 'Objetivo',
        type: 'column',
        color: '#000000',
        yAxis: 1,
        data: {!! json_encode($ots) !!},
        tooltip: {
            valueSuffix: ''
        }

    }, {
        name: 'Cumplimiento',
        type: 'spline',
        data: [7.0, 6.9, 9.5, 14.5, 18.2, 21.5, 25.2, 26.5, 23.3, 18.3, 13.9, 9.6],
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

// Función para actualizar los meses, datos y gráficos según marca, sede, servicio y año seleccionado
function actualizarMeses() {
    const marca = document.getElementById('marca').value;
    const sede = document.getElementById('dealer').value;
    const servicio = document.getElementById('servicio').value;
    const anio = document.getElementById('anio').value;
    
    const mesesHeaders = document.querySelectorAll('.mes-header');
    const facturacionData = document.querySelectorAll('.facturacion-data');
    const otsData = document.querySelectorAll('.ots-data');
    const ticketData = document.querySelectorAll('.ticket-data');
    
    // Definir los meses para cada año
    const mesesPorAnio = {
        '2024': ['Ene-24', 'Feb-24', 'Mar-24', 'Abr-24', 'May-24', 'Jun-24', 'Jul-24', 'Ago-24', 'Sep-24', 'Oct-24', 'Nov-24', 'Dic-24'],
        '2025': ['Ene-25', 'Feb-25', 'Mar-25', 'Abr-25', 'May-25', 'Jun-25', 'Jul-25', 'Ago-25', 'Sep-25', 'Oct-25', 'Nov-25', 'Dic-25']
    };
    
    // Obtener los datos desde la estructura completa pasada desde PHP
    const datosCompletos = {!! json_encode($datosCompletos) !!};
    
    // Intentar obtener los datos según los filtros seleccionados
    let datos = null;
    
    try {
        // Acceso a los datos: datosCompletos[MARCA][SEDE][SERVICIO][AÑO]
        if (datosCompletos[marca] && 
            datosCompletos[marca][sede] && 
            datosCompletos[marca][sede][servicio] && 
            datosCompletos[marca][sede][servicio][anio]) {
            datos = datosCompletos[marca][sede][servicio][anio];
        }
    } catch (e) {
        console.error('Error al acceder a los datos:', e);
    }
    
    // Si no hay datos, usar valores por defecto (ceros)
    if (!datos) {
        datos = {
            facturacion: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
            ots: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
            ticket: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
            ticket_grafico: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
            ots_grafico: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
        };
    }
    
    // Obtener los meses según el año
    const meses = mesesPorAnio[anio] || mesesPorAnio['2024'];
    
    // Actualizar cada celda de mes
    mesesHeaders.forEach((celda, index) => {
        if (meses[index]) {
            celda.textContent = meses[index];
        }
    });
    
    // Actualizar datos de facturación
    facturacionData.forEach((celda, index) => {
        // if (datos.facturacion[index] !== '' && datos.facturacion[index] !== 0) {
            celda.textContent = 'S/ ' + datos.facturacion[index].toLocaleString();
        // } else {
        //     celda.textContent = '';
        // }
    });
    
    // Actualizar datos de OTs
    otsData.forEach((celda, index) => {
        // if (datos.ots[index] !== '' && datos.ots[index] !== 0) {
            celda.textContent = datos.ots[index];
        // } else {
        //     celda.textContent = '';
        // }
    });
    
    // Actualizar datos de Ticket
    ticketData.forEach((celda, index) => {
        // if (datos.ticket[index] !== '' && datos.ticket[index] !== 0) {
            celda.textContent = 'S/ ' + datos.ticket[index].toLocaleString();
        // } else {
        //     celda.textContent = '';
        // }
    });
    
    // Actualizar gráficos si ya existen
    if (chart1 && chart2) {
        // Actualizar gráfico 1 (Tickets por mes)
        chart1.xAxis[0].setCategories(meses);
        chart1.series[0].setData(datos.ticket_grafico);
        
        // Actualizar gráfico 2 (Ots objetivo)
        chart2.xAxis[0].setCategories(meses);
        chart2.series[0].setName("OTs PYP");
        chart2.series[0].setData(datos.ots_grafico);
        chart2.series[1].setData(datos.ots_grafico);
    }
}
</script>

@endsection