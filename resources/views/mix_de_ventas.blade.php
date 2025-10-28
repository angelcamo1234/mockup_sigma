@extends('layouts.app')
@section('title', '- Mix de ventas')

@section('content')

<div class="form-group px-4">
    <small><strong>Actualizado al día {{ date('d/m/Y', strtotime('-1 day')) }}</strong></small>
    <h1 class="mb-3">MIX DE VENTAS</h1>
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
                <option value="SURMOTORS" selected>SUR MOTORS</option>
                @for ($i = 2; $i <= 10; $i++)
                    <option value="DEALER {{ $i }}">DEALER {{ $i }}</option>
                @endfor
            </select>
        </div>
    </div>
    <div class="mb-3 row col-12 col-md-6">
        <label for="periodo" class="col-sm-2 col-form-label">PERIODO</label>
        <div class="col-sm-10">
            <select name="periodo" id="periodo" class="form-select">
                <option value="">SELECCIONE</option>
                @foreach ($periodo as $idx => $p)
                    <option value="{{ $idx }}" {{ $p }}>{{ $idx }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="row m-3">
    <div class="col-12 col-md-12">
        <table class="table">
            <tr>
                <td colspan="4" style="font-weight: bold">RESUMEN POR GESTIÓN (En dólares y con IGV)</td>
                <td colspan="6" style="font-weight: bold">Comparador Vs Mes anterior</td>
            </tr>
            <tr class="text-center">
                <td style="font-weight: bold; color: white; background-color: #4472C4;">Modelo</td>
                <td style="font-weight: bold; color: white; background-color: #4472C4;">Ventas</td>
                <td style="font-weight: bold; color: white; background-color: #4472C4;">Ticket</td>
                <td style="font-weight: bold; color: white; background-color: #4472C4;">Fact</td>
                <td style="font-weight: bold; color: white; background-color: #FFC000;">Ventas</td>
                <td style="font-weight: bold; color: white; background-color: #808080;">Var%</td>
                <td style="font-weight: bold; color: white; background-color: #FFC000;">Ticket</td>
                <td style="font-weight: bold; color: white; background-color: #808080;">Var%</td>
                <td style="font-weight: bold; color: white; background-color: #FFC000;">Fact</td>
                <td style="font-weight: bold; color: white; background-color: #808080;">Var%</td>
            </tr>
            <tr class="text-center">
                <td style="text-align: left!important">CITY 4D EXL CVT 24 ST</td>
                <td>1</td>
                <td>$ 19,490</td>
                <td>$ 19,490</td>
                <td>0</td>
                <td style="font-weight: bold; color: red">0.0%</td>
                <td>-</td>
                <td style="font-weight: bold; color: red">0.0%</td>
                <td>-</td>
                <td style="font-weight: bold; color: red">0.0%</td>
            </tr>
            <tr class="text-center">
                <td style="text-align: left!important">CITY 5D TOU CVT 24</td>
                <td>1</td>
                <td>$ 22,390</td>
                <td>$ 22,390</td>
                <td>0</td>
                <td style="font-weight: bold; color: red">0.0%</td>
                <td>-</td>
                <td style="font-weight: bold; color: red">0.0%</td>
                <td>-</td>
                <td style="font-weight: bold; color: red">0.0%</td>
            </tr>
            <tr class="text-center">
                <td style="text-align: left!important">CR-V 4X2 EX 24B ST</td>
                <td>1</td>
                <td>$ 37,890</td>
                <td>$ 37,890</td>
                <td>0</td>
                <td style="font-weight: bold; color: red">0.0%</td>
                <td>-</td>
                <td style="font-weight: bold; color: red">0.0%</td>
                <td>-</td>
                <td style="font-weight: bold; color: red">0.0%</td>
            </tr>
            <tr class="text-center">
                <td style="text-align: left!important">CR-V AWD EXL CVT 26 ST</td>
                <td>4</td>
                <td>$ 45,490</td>
                <td>$ 181,960</td>
                <td>2</td>
                <td style="font-weight: bold; color: #009392; background-color: #C6EFCE">100.0%</td>
                <td>$ 44,995</td>
                <td style="font-weight: bold; color: #009392; background-color: #C6EFCE">1.1%</td>
                <td>$ 89,990</td>
                <td style="font-weight: bold; color: #009392; background-color: #C6EFCE">102.2%</td>
            </tr>
            <!-- <tr class="text-center">
                <td style="text-align: left!important">XTRAIL</td>
                <td>16</td>
                <td>$ 40,444</td>
                <td>$ 647,104</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr> -->
            <tr class="text-center">
                <td style="text-align: left!important">CR-V EX CVT 26 ST</td>
                <td>1</td>
                <td>$ 40,990</td>
                <td>$ 40,990</td>
                <td>2</td>
                <td style="font-weight: bold; color: red">-50.0%</td>
                <td>$ 41,145</td>
                <td style="font-weight: bold; color: red">-0.4%</td>
                <td>$ 82,290</td>
                <td style="font-weight: bold; color: red">-50.2%</td>
            </tr>
            <tr class="text-center">
                <td style="font-weight: bold; color: black; background-color: #D9E1F2;">HONDA</td>
                <td style="font-weight: bold; color: black; background-color: #D9E1F2;">8</td>
                <td style="font-weight: bold; color: black; background-color: #D9E1F2;">$ 37,840</td>
                <td style="font-weight: bold; color: black; background-color: #D9E1F2;">$ 302,720</td>
                <td style="font-weight: bold; color: black; background-color: #D9E1F2;">4</td>
                <td style="font-weight: bold; color: #009392; background-color: #C6EFCE">4.5%</td>
                <td style="font-weight: bold; color: black; background-color: #D9E1F2;">$ 43,070</td>
                <td style="font-weight: bold; color: #009392; background-color: #C6EFCE">38.2%</td>
                <td style="font-weight: bold; color: black; background-color: #D9E1F2;">$ 172,280</td>
                <td style="font-weight: bold; color: #009392; background-color: #C6EFCE">44.4%</td>
            </tr>
        </table>
    </div>
    <div class="col-12 col-md-6">
        <table class="table">
            <tr>
                <td colspan="4" style="font-weight: bold">RESUMEN POR VENDEDOR (En dólares y con IGV)</td>
            </tr>
            <tr class="text-center">
                <td style="font-weight: bold; color: white; background-color: #4472C4;">ASESOR</td>
                <td style="font-weight: bold; color: white; background-color: #4472C4;">Ventas</td>
                <td style="font-weight: bold; color: white; background-color: #4472C4;">Ticket</td>
                <td style="font-weight: bold; color: white; background-color: #4472C4;">Fact</td>
            </tr>
            <tr class="text-center">
                <td style="font-weight: bold; color: black; background-color: #FCE4D6;">GENY CAROLINA ARIAS</td>
                <td style="font-weight: bold; color: black; background-color: #FCE4D6;">5</td>
                <td style="font-weight: bold; color: black; background-color: #FCE4D6;">$ 33,250</td>
                <td style="font-weight: bold; color: black; background-color: #FCE4D6;">$ 166,250</td>
            </tr>
            <tr>
                <td>CITY 4D EXL CVT 24 ST</td>
                <td class="text-center">1</td>
                <td class="text-center">$ 19,490</td>
                <td class="text-center">$ 19,490</td>
            </tr>
            <tr>
                <td>CITY 5D TOU CVT 24</td>
                <td class="text-center">1</td>
                <td class="text-center">$ 22,390</td>
                <td class="text-center">$ 22,390</td>
            </tr>
            <tr>
                <td>CR-V 4X2 EX 24B ST</td>
                <td class="text-center">1</td>
                <td class="text-center">$ 37,890</td>
                <td class="text-center">$ 37,890</td>
            </tr>
            <tr>
                <td>CR-V AWD EXL CVT 26 ST</td>
                <td class="text-center">1</td>
                <td class="text-center">$ 45,490</td>
                <td class="text-center">$ 45,490</td>
            </tr>
            <tr>
                <td>CR-V EX CVT 26 ST</td>
                <td class="text-center">1</td>
                <td class="text-center">$ 40,990</td>
                <td class="text-center">$ 40,990</td>
            </tr>
            <tr class="text-center">
                <td style="font-weight: bold; color: black; background-color: #FCE4D6;">LAURA MILAGROS ALIAGA</td>
                <td style="font-weight: bold; color: black; background-color: #FCE4D6;">3</td>
                <td style="font-weight: bold; color: black; background-color: #FCE4D6;">$ 45,490</td>
                <td style="font-weight: bold; color: black; background-color: #FCE4D6;">$ 136,470</td>
            </tr>
            <tr>
                <td>CR-V AWD EXL CVT 26 ST</td>
                <td class="text-center">3</td>
                <td class="text-center">$ 45,490</td>
                <td class="text-center">$ 136,470</td>
            </tr>
            <tr class="text-center">
                <td style="font-weight: bold; color: black; background-color: #D9E1F2;">HONDA</td>
                <td style="font-weight: bold; color: black; background-color: #D9E1F2;">8</td>
                <td style="font-weight: bold; color: black; background-color: #D9E1F2;">$ 10,092</td>
                <td style="font-weight: bold; color: black; background-color: #D9E1F2;">$ 2,109,232</td>
            </tr>
        </table>
    </div>
    <div class="col-12 col-md-6">
        <div id="pizza">

        </div>
        
        <!-- Leyenda del gráfico -->
        <div class="mt-0 mb-3" style="background-color: #ffffff; padding: 10px 10px 10px 10px; border-radius: 5px;>
            <div class="row justify-content-center">
                <div class="col-auto">
                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-3">
                        <div class="d-flex align-items-center">
                            <div style="width: 15px; height: 15px; background-color: #4472C4; margin-right: 8px;"></div>
                            <span style="font-size: 12px;">CITY 4D EXL CVT 24 ST</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div style="width: 15px; height: 15px; background-color: #ED7D31; margin-right: 8px;"></div>
                            <span style="font-size: 12px;">CITY 5D TOU CVT 24</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div style="width: 15px; height: 15px; background-color: #A5A5A5; margin-right: 8px;"></div>
                            <span style="font-size: 12px;">CR-V 4X2 EX 24B ST</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div style="width: 15px; height: 15px; background-color: #FFC000; margin-right: 8px;"></div>
                            <span style="font-size: 12px;">CR-V AWD EXL CVT 26 ST</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div style="width: 15px; height: 15px; background-color: #5B9BD5; margin-right: 8px;"></div>
                            <span style="font-size: 12px;">CR-V EX CVT 26 ST</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-2 col-md-6 col-sm-6 col-12">
        </div>
        
        <div class="mt-2 col-md-6 col-sm-6 col-12">
            <table class="table">
                <tr class="text-center">
                    <td style="font-weight: bold; color: black; background-color: #D9E1F2;">HONDA</td>
                    <td style="font-weight: bold; color: black; background-color: #D9E1F2;">Und.</td>
                    <td style="font-weight: bold; color: black; background-color: #D9E1F2;">Mix</td>
                </tr>
                <tr>
                    <td>CITY 4D EXL CVT 24 ST</td>
                    <td class="text-center">1</td>
                    <td class="text-center">13%</td>
                </tr>
                <tr>
                    <td>CITY 5D TOU CVT 24</td>
                    <td class="text-center">1</td>
                    <td class="text-center">13%</td>
                </tr>
                <tr>
                    <td>CR-V 4X2 EX 24B ST</td>
                    <td class="text-center">1</td>
                    <td class="text-center">13%</td>
                </tr>
                <tr>
                    <td>CR-V AWD EXL CVT 26 ST</td>
                    <td class="text-center">4</td>
                    <td class="text-center">50%</td>
                </tr>
                <tr>
                    <td>CR-V EX CVT 26 ST</td>
                    <td class="text-center">1</td>
                    <td class="text-center">13%</td>
                </tr>
                <tr>
                    <td style="font-weight: bold">Total</td>
                    <td class="text-center" style="font-weight: bold">8</td>
                    <td class="text-center"></td>
                </tr>
                
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
    <script>
        // Data retrieved from https://netmarketshare.com/
// Make monochrome colors
const colors = Highcharts.getOptions().colors.map((c, i) =>
    // Start out with a darkened base color (negative brighten), and end
    // up with a much brighter color
    Highcharts.color(Highcharts.getOptions().colors[0])
        .brighten((i - 3) / 7)
        .get()
);

// Build the chart
Highcharts.chart('pizza', {
    chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'Gráfico',
        align: 'left'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            colors,
            borderRadius: 5,
            dataLabels: {
                enabled: true,
                format: '<b>{point.percentage:.1f} %</b>', // <b>{point.name}</b><br>
                distance: -50,
                filter: {
                    property: 'percentage',
                    operator: '>',
                    value: 4
                }
            }
        }
    },
    legend: {
        enabled: true
    },
    series: [{
        name: 'p',
        data: [            
            { name: 'CITY 4D EXL CVT 24 ST', y: 12, color: '#4472C4'}, //azul
            { name: 'CITY 5D TOU CVT 24', y: 12, color: '#ED7D31'}, //naranja
            { name: 'CR-V 4X2 EX 24B ST', y: 13, color: '#A5A5A5'}, // gris
            { name: 'CR-V AWD EXL CVT 26 ST', y: 50, color: '#FFC000'}, // amarillo
            { name: 'CR-V EX CVT 26 ST', y: 13, color: '#5B9BD5'}, // celeste
            // { name: 'QASHQAI', y: 20, color: '#70AD47'},
        ]
    }]
});

    </script>
@endsection