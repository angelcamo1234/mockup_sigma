@extends('layouts.app')
@section('title', '- Comparador PYP')

@section('content')

<style>

    .altura {
        max-height: 80vh;
    }

    thead {
    position: sticky;
    top: 0; /* fija el encabezado en la parte superior del contenedor */    /* cambia el fondo del encabezado para distinguirlo del resto de la tabla */
    }
    
    th, td {
    padding: 8px;    
    }
    
    th {
    position: sticky;
    top: 0;
    left: 0;
    }
    
    td {
    position: sticky;
    left: 0;
    }
</style>

<div class="form-group px-4">
    <small><strong>Actualizado al día {{ date('d/m/Y', strtotime('-1 day')) }}</strong></small>
    <h1 class="mb-3">COMPARADOR PYP</h1>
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
    <!-- <div class="mb-3 row col-12 col-md-6">
        <label for="jefe" class="col-sm-2 col-form-label">MONEDA</label>
        <div class="col-sm-10">
            <select name="jefe" id="jefe" class="form-select">
                <option value="DOLARES">DOLARES</option>
                <option value="SOLES">SOLES</option>                
            </select>
        </div>
    </div> -->
    <div class="mb-3 row col-6 col-md-6">
        <label for="mes" class="col-sm-2 col-form-label">MES</label>
        <div class="col-sm-10">
            <select name="mes" id="mes" class="form-select">
                <option value="OCTUBRE" selected>OCTUBRE</option>
            </select>
        </div>
    </div>
    <div class="mb-3 row col-6 col-md-6">
        <div class="col-sm-6">
            <button type="button" class="btn btn-primary" onclick="actualizarMeses()">Buscar</button>
        </div>
    </div>
</div>

<div class="row m-3 overflow-auto altura">
    <table class="table" style="font-size: 12px">
        <thead style="z-index: 9999">
            <tr>
                @foreach ($dealers as $d)
                    @if($loop->first)
                    <th style="background-color: #EFEFEF; z-index: 999;"></th>
                    @endif
                    @if($loop->iteration > 1)
                    <th class="text-center" colspan="2" style="{{ $d ? (substr($d, 0, 1) != 'D' ? 'background-color: #595959; color: white' : (substr($d, 0, 1) == 'T' ? 'background-color: #C00000; color: white' : 'background-color: #002060; color: white')) : '' }}">{{ $d }}</th>
                    @endif
                    @if (!$loop->first && !$loop->last)
                        <th></th>
                    @endif
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $d)
                <tr>
                    @if ($d->negrita)
                        <td style="min-width: 200px"><b><u>{{ $d->title }}</u></b></td>
                        <td colspan="32"></td>
                    @else
                        <td style="background-color: #EFEFEF; z-index: 999;" class="row-title" data-row-index="{{ $loop->index }}">{!! $d->title !!}</td>
                        <td class="data-cell {{ $d->apply_classes }}" data-row="{{ $loop->index }}" data-col="d1">{{ $d->s ? 'S/' : '' }}{{ number_format($d->d1 * ($d->x100 ? 100 : 1), 0, '', ',') }} {{ $d->porc ? '%' : '' }}</td>
                        <td class="data-cell-porc {{ $d->d1p ? $d->apply_classes : '' }} {{ $loop->iteration > 9 ? 'txt-rep-blue' : 'txt-rep-green' }} f-bold" data-row="{{ $loop->index }}" data-col="d1p">{{ $d->d1p ? round($d->d1p, 0) . '%' : null }}</td>
                        <td></td>
                        <td class="data-cell {{ $d->apply_classes }}" data-row="{{ $loop->index }}" data-col="d2">{{ $d->s ? 'S/' : '' }}{{ number_format($d->d2 * ($d->x100 ? 100 : 1), 0, '', ',') }} {{ $d->porc ? '%' : '' }}</td>
                        <td class="data-cell-porc {{ $d->d2p ? $d->apply_classes : '' }} {{ $loop->iteration > 9 ? 'txt-rep-blue' : 'txt-rep-green' }} f-bold" data-row="{{ $loop->index }}" data-col="d2p">{{ $d->d2p ? round($d->d2p, 0) . '%' : null }}</td>
                        <td></td>
                        <td class="data-cell {{ $d->apply_classes }}" data-row="{{ $loop->index }}" data-col="d3">{{ $d->s ? 'S/' : '' }}{{ number_format($d->d3 * ($d->x100 ? 100 : 1), 0, '', ',') }} {{ $d->porc ? '%' : '' }}</td>
                        <td class="data-cell-porc {{ $d->d3p ? $d->apply_classes : '' }} {{ $loop->iteration > 9 ? 'txt-rep-blue' : 'txt-rep-green' }} f-bold" data-row="{{ $loop->index }}" data-col="d3p">{{ $d->d3p ? round($d->d3p, 0) . '%' : null }}</td>
                        <td></td>
                        <td class="data-cell {{ $d->apply_classes }}" data-row="{{ $loop->index }}" data-col="d4">{{ $d->s ? 'S/' : '' }}{{ number_format($d->d4 * ($d->x100 ? 100 : 1), 0, '', ',') }} {{ $d->porc ? '%' : '' }}</td>
                        <td class="data-cell-porc {{ $d->d4p ? $d->apply_classes : '' }} {{ $loop->iteration > 9 ? 'txt-rep-blue' : 'txt-rep-green' }} f-bold" data-row="{{ $loop->index }}" data-col="d4p">{{ $d->d4p ? round($d->d4p, 0) . '%' : null }}</td>
                        <!-- <td class="data-cell bg-rep-top {{ $d->apply_classes }}" data-row="{{ $loop->index }}" data-col="d4">{{ $d->s ? 'S/' : '' }}{{ number_format($d->d4 * ($d->x100 ? 100 : 1), 0, '', ',') }} {{ $d->porc ? '%' : '' }}</td>
                        <td class="data-cell-porc {{ $d->d4p ? 'bg-rep-top ' . $d->apply_classes : '' }} {{ $loop->iteration > 9 ? 'txt-rep-blue' : 'txt-rep-green' }} f-bold" data-row="{{ $loop->index }}" data-col="d4p">{{ $d->d4p ? round($d->d4p, 0) . '%' : null }}</td> -->
                        <td></td>
                        <td class="data-cell {{ $d->apply_classes }}" data-row="{{ $loop->index }}" data-col="d5">{{ $d->s ? 'S/' : '' }}{{ number_format($d->d5 * ($d->x100 ? 100 : 1), 0, '', ',') }} {{ $d->porc ? '%' : '' }}</td>
                        <td class="data-cell-porc {{ $d->d5p ? $d->apply_classes : '' }} {{ $loop->iteration > 9 ? 'txt-rep-blue' : 'txt-rep-green' }} f-bold" data-row="{{ $loop->index }}" data-col="d5p">{{ $d->d5p ? round($d->d5p, 0) . '%' : null }}</td>
                        <td></td>
                        <td class="data-cell {{ $d->apply_classes }}" data-row="{{ $loop->index }}" data-col="d6">{{ $d->s ? 'S/' : '' }}{{ number_format($d->d6 * ($d->x100 ? 100 : 1), 0, '', ',') }} {{ $d->porc ? '%' : '' }}</td>
                        <td class="data-cell-porc {{ $d->d6p ? $d->apply_classes : '' }} {{ $loop->iteration > 9 ? 'txt-rep-blue' : 'txt-rep-green' }} f-bold" data-row="{{ $loop->index }}" data-col="d6p">{{ $d->d6p ? round($d->d6p, 0) . '%' : null }}</td>
                        <!-- <td class="data-cell bg-rep-prom {{ $d->apply_classes }}" data-row="{{ $loop->index }}" data-col="d6">{{ $d->s ? 'S/' : '' }}{{ number_format($d->d6 * ($d->x100 ? 100 : 1), 0, '', ',') }} {{ $d->porc ? '%' : '' }}</td>
                        <td class="data-cell-porc {{ $d->d6p ? 'bg-rep-prom ' . $d->apply_classes : '' }} {{ $loop->iteration > 9 ? 'txt-rep-blue' : 'txt-rep-green' }} f-bold" data-row="{{ $loop->index }}" data-col="d6p">{{ $d->d6p ? round($d->d6p, 0) . '%' : null }}</td> -->
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
    {{-- <div class="d-flex justify-content-end mt-3">
        <button class="btn btn-primary" id="guardar">Guardar</button>
    </div> --}}
</div>

@endsection

@section('scripts')
<script>
    $('#guardar').on('click', function() {
        window.location.reload();
    })

    // Función para actualizar los datos según marca y mes seleccionado
    function actualizarMeses() {
        const marca = document.getElementById('marca').value;
        const mes = document.getElementById('mes').value;
        
        // Obtener los datos desde la estructura completa pasada desde PHP
        const datosCompletos = {!! json_encode($datosCompletos) !!};
        
        // Intentar obtener los datos según los filtros seleccionados
        let datos = null;
        
        try {
            // Acceso a los datos: datosCompletos[MARCA][MES]
            if (datosCompletos[marca] && datosCompletos[marca][mes]) {
                datos = datosCompletos[marca][mes];
            }
        } catch (e) {
            console.error('Error al acceder a los datos:', e);
            datos = null;
        }
        
        // Si no hay datos, crear un array vacío para completar con 0
        if (!datos || datos.length === 0) {
            console.warn('No hay datos para la combinación:', marca, mes, '- Completando con 0');
            datos = [];
        }
        
        // Obtener el número máximo de filas esperadas basado en los datos iniciales
        const datosIniciales = {!! json_encode($data) !!};
        const numFilasEsperadas = datosIniciales ? datosIniciales.length : 0;
        
        // Asegurar que tenemos datos para todas las filas (completar con objetos vacíos si es necesario)
        for (let i = datos.length; i < numFilasEsperadas; i++) {
            if (datosIniciales && datosIniciales[i]) {
                // Crear una fila con valores por defecto basada en la estructura inicial
                const filaInicial = datosIniciales[i];
                const nuevaFila = {
                    negrita: filaInicial.negrita || false,
                    apply_classes: filaInicial.apply_classes || '',
                    porc: filaInicial.porc || false,
                    x100: filaInicial.x100 || false,
                    s: filaInicial.s || false,
                    title: filaInicial.title || '',
                    d1: 0, d1p: null,
                    d2: 0, d2p: null,
                    d3: 0, d3p: null,
                    d4: 0, d4p: null,
                    d5: 0, d5p: null,
                    d6: 0, d6p: null
                };
                datos.push(nuevaFila);
            }
        }
        
        // Actualizar todas las filas de la tabla
        for (let index = 0; index < numFilasEsperadas; index++) {
            const filaDatos = datos[index];
            
            // Si no hay datos para esta fila, crear una estructura por defecto
            if (!filaDatos) {
                const filaInicial = datosIniciales && datosIniciales[index] ? datosIniciales[index] : null;
                if (filaInicial && !filaInicial.negrita) {
                    // Omitir filas de encabezado (negrita = true)
                    ['d1', 'd2', 'd3', 'd4', 'd5', 'd6'].forEach((col) => {
                        const celda = document.querySelector(`.data-cell[data-row="${index}"][data-col="${col}"]`);
                        if (celda) {
                            celda.textContent = filaInicial.s ? 'S/ 0' : '0';
                        }
                    });
                    ['d1p', 'd2p', 'd3p', 'd4p', 'd5p', 'd6p'].forEach((col) => {
                        const celda = document.querySelector(`.data-cell-porc[data-row="${index}"][data-col="${col}"]`);
                        if (celda) {
                            celda.textContent = '';
                        }
                    });
                }
                continue;
            }
            
            // Omitir filas de encabezado (negrita = true)
            if (filaDatos.negrita) {
                continue;
            }
            
            // Determinar si es una fila de seguros (iteration > 9) para aplicar el color correcto
            const esFilaSeguros = index > 9;
            
            // Actualizar celdas de datos principales (d1, d2, d3, d4, d5, d6)
            ['d1', 'd2', 'd3', 'd4', 'd5', 'd6'].forEach((col) => {
                const celda = document.querySelector(`.data-cell[data-row="${index}"][data-col="${col}"]`);
                if (celda) {
                    // Si el valor no existe o es null, usar 0
                    let valor = (filaDatos[col] !== undefined && filaDatos[col] !== null) ? filaDatos[col] : 0;
                    
                    if (filaDatos.x100) {
                        valor = valor * 100;
                    }
                    
                    let texto = '';
                    if (filaDatos.s) {
                        texto += 'S/ ';
                    }
                    texto += Math.round(valor).toLocaleString();
                    if (filaDatos.porc) {
                        texto += ' %';
                    }
                    
                    celda.textContent = texto;
                }
            });
            
            // Actualizar celdas de porcentajes (d1p, d2p, d3p, d4p, d5p, d6p)
            ['d1p', 'd2p', 'd3p', 'd4p', 'd5p', 'd6p'].forEach((col) => {
                const celda = document.querySelector(`.data-cell-porc[data-row="${index}"][data-col="${col}"]`);
                if (celda) {
                    // Si el valor no existe, es null o es 0, dejar vacío
                    if (filaDatos[col] !== undefined && filaDatos[col] !== null && filaDatos[col] !== 0) {
                        celda.textContent = Math.round(filaDatos[col]) + '%';
                    } else {
                        celda.textContent = '';
                    }
                }
            });
        }
    }
</script>
@endsection