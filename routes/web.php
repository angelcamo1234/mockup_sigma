<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::get('/inicio', function () {
    if (!session()->has('usuario')) return redirect()->route('login');
    
    return view('home');
})->name('home');

Route::post('/login', function () {
    $usuario = request()->usuario;
    $password = request()->password;

    $usuarios = collect([
        (object) ['nombre' => 'DICK STEVEN TORREJON' ,'usuario' => 'DTORREJON', 'password' => 'DTORREJON'],
        (object) ['nombre' => 'ADMINISTRADOR' ,'usuario' => 'admin', 'password' => 'admin'],
        (object) ['nombre' => 'ADMINISTRADOR' ,'usuario' => 'admin', 'password' => 'adminsigma123'],
    ]);

    $usuario_logueado = $usuarios->filter(function($u) use($usuario, $password) {
        return $u->usuario === $usuario && $u->password === $password;
    })->first();

    if (!$usuario_logueado) return redirect()->back()->with('error_login', 'Usuario o Contraseña incorrectos');

    session()->put('usuario', $usuario_logueado);

    return redirect()->route('home');
    
})->name('login.post');

Route::get('/seguimiento_general', function () {
    
    if (!session()->has('usuario')) return redirect()->route('login');

    $periodo = [
        'ENE-23' => '',
        'FEB-23' => '',
        'MAR-23' => '',
        'ABR-23' => '',
        'MAY-23' => 'selected',
        'JUN-23' => '',
        'JUL-23' => '',
        'AGO-23' => '',
        'SEP-23' => '',
        'OCT-23' => '',
        'NOV-23' => '',
        'DIC-23' => '',
    ];

    $info_1 = [
        (object) ['DEALER' => 'DEALER 1', 'META' => 90000, 'PREVISION' => 90000, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 42878.88, 'AVANCE' => 47.6, 'INVENTARIO' => 150000, 'MOS' => 2.5, 'NOV' => 46806.49, 'VARIACION' => -8.4, 'PROM' => 74298.8058333333, 'VARIACION_2' => -42.3, 'DIC' => 83460.65, 'VARIACION_3' => -48.6],
        (object) ['DEALER' => 'DEALER 2', 'META' => 15000, 'PREVISION' => 10000, 'GAP' => -5000, 'CUMPLIMIENTO' => 66.6666666666667, 'REAL' => 3418.03, 'AVANCE' => 22.8, 'INVENTARIO' => 3418.03, 'MOS' => 1.6, 'NOV' => 7493.28, 'VARIACION' => -54.4, 'PROM' => 22356.5308333333, 'VARIACION_2' => -84.7, 'DIC' => 21310.47, 'VARIACION_3' => -84],
        (object) ['DEALER' => 'DEALER 3', 'META' => 56000, 'PREVISION' => 56000, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 92055.6100000001, 'AVANCE' => 164.4, 'INVENTARIO' => 45880, 'MOS' => 4.5, 'NOV' => 92086.68, 'VARIACION' => 0, 'PROM' => 69310.5891666667, 'VARIACION_2' => 32.8, 'DIC' => 50132.13, 'VARIACION_3' => 83.6],
        (object) ['DEALER' => 'DEALER 4', 'META' => 120000, 'PREVISION' => 80000, 'GAP' => -40000, 'CUMPLIMIENTO' => 66.6666666666667, 'REAL' => 178415.28, 'AVANCE' => 148.7, 'INVENTARIO' => 178415.28, 'MOS' => 3.8, 'NOV' => 130115.81, 'VARIACION' => 37.1, 'PROM' => 111847.223333333, 'VARIACION_2' => 59.5, 'DIC' => 48057.82, 'VARIACION_3' => 271.3],
        (object) ['DEALER' => 'DEALER 5', 'META' => 88000, 'PREVISION' => 88000, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 54508.11, 'AVANCE' => 61.9, 'INVENTARIO' => 230000, 'MOS' => 4.1, 'NOV' => 94051.69, 'VARIACION' => -42, 'PROM' => 80700.4425, 'VARIACION_2' => -32.5, 'DIC' => 82342.86, 'VARIACION_3' => -33.8],
        (object) ['DEALER' => 'DEALER 6', 'META' => 450000, 'PREVISION' => 450000, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 333284.04, 'AVANCE' => 74.1, 'INVENTARIO' => 150123, 'MOS' => 0.9, 'NOV' => 452303.729999999, 'VARIACION' => -26.3, 'PROM' => 364727.555, 'VARIACION_2' => -8.6, 'DIC' => 409049.58, 'VARIACION_3' => -18.5],
        (object) ['DEALER' => '', 'META' => 819000, 'PREVISION' => 774000, 'GAP' => -45000, 'CUMPLIMIENTO' => 94.5054945054945, 'REAL' => 704559.95, 'AVANCE' => 86, 'INVENTARIO' => 757836.31, 'MOS' => 4.8, 'NOV' => 822857.679999999, 'VARIACION' => -14.4, 'PROM' => 723241.146666667, 'VARIACION_2' => -2.6, 'DIC' => 694353.51, 'VARIACION_3' => 1.5],
    ];

    $info_2 = [
        (object) ['DEALER' => 'DEALER 1', 'META' => 198, 'PREVISION' => 180, 'GAP' => -18, 'CUMPLIMIENTO' => 90.9090909090909, 'REAL' => 130, 'AVANCE' => 65.7, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 98, 'VARIACION' => 32.7, 'PROM' => 155, 'VARIACION_2' => -16.1, 'DIC' => 229, 'VARIACION_3' => -43.2],
        (object) ['DEALER' => 'DEALER 2', 'META' => 63, 'PREVISION' => 63, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 58, 'AVANCE' => 92.1, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 65, 'VARIACION' => -10.8, 'PROM' => 60.5833333333333, 'VARIACION_2' => -4.3, 'DIC' => 53, 'VARIACION_3' => 9.4],
        (object) ['DEALER' => 'DEALER 3', 'META' => 90, 'PREVISION' => 90, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 108, 'AVANCE' => 120, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 108, 'VARIACION' => 0, 'PROM' => 75.3333333333333, 'VARIACION_2' => 43.4, 'DIC' => 48, 'VARIACION_3' => 125],
        (object) ['DEALER' => 'DEALER 4', 'META' => 90, 'PREVISION' => 90, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 135, 'AVANCE' => 150, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 123, 'VARIACION' => 9.8, 'PROM' => 87.75, 'VARIACION_2' => 53.8, 'DIC' => 35, 'VARIACION_3' => 285.7],
        (object) ['DEALER' => 'DEALER 5', 'META' => 198, 'PREVISION' => 198, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 218, 'AVANCE' => 110.1, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 199, 'VARIACION' => 9.5, 'PROM' => 200.583333333333, 'VARIACION_2' => 8.7, 'DIC' => 235, 'VARIACION_3' => -7.2],
        (object) ['DEALER' => 'DEALER 6', 'META' => 329, 'PREVISION' => 329, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 336, 'AVANCE' => 102.1, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 350, 'VARIACION' => -4, 'PROM' => 319, 'VARIACION_2' => 5.3, 'DIC' => 312, 'VARIACION_3' => 7.7],
        (object) ['DEALER' => '', 'META' => 968, 'PREVISION' => 950, 'GAP' => -18, 'CUMPLIMIENTO' => 98.1404958677686, 'REAL' => 985, 'AVANCE' => 101.8, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 943, 'VARIACION' => 4.5, 'PROM' => 898.25, 'VARIACION_2' => 9.7, 'DIC' => 912, 'VARIACION_3' => 8],
    ];

    $info_3 = [
        (object) ['DEALER' => 'DEALER 1', 'META' => 22, 'PREVISION' => 22, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 10, 'AVANCE' => 45.5, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 9, 'VARIACION' => 11.1, 'PROM' => 8.08333333333333, 'VARIACION_2' => 23.7, 'DIC' => 7, 'VARIACION_3' => 42.9],
        (object) ['DEALER' => 'DEALER 2', 'META' => 7, 'PREVISION' => 7, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 1, 'AVANCE' => 14.3, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 0, 'VARIACION' => 0, 'PROM' => 1.83333333333333, 'VARIACION_2' => -45.5, 'DIC' => 3, 'VARIACION_3' => -66.7],
        (object) ['DEALER' => 'DEALER 3', 'META' => 10, 'PREVISION' => 10, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 4, 'AVANCE' => 40, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 3, 'VARIACION' => 33.3, 'PROM' => 5.25, 'VARIACION_2' => -23.8, 'DIC' => 0, 'VARIACION_3' => 0],
        (object) ['DEALER' => 'DEALER 4', 'META' => 2, 'PREVISION' => 2, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 10, 'AVANCE' => 500, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 12, 'VARIACION' => -16.7, 'PROM' => 5.25, 'VARIACION_2' => 90.5, 'DIC' => 0, 'VARIACION_3' => 0],
        (object) ['DEALER' => 'DEALER 5', 'META' => 22, 'PREVISION' => 15, 'GAP' => -7, 'CUMPLIMIENTO' => 68.1818181818182, 'REAL' => 15, 'AVANCE' => 68.2, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 8, 'VARIACION' => 87.5, 'PROM' => 8.5, 'VARIACION_2' => 76.5, 'DIC' => 4, 'VARIACION_3' => 275],
        (object) ['DEALER' => 'DEALER 6', 'META' => 65, 'PREVISION' => 50, 'GAP' => -15, 'CUMPLIMIENTO' => 76.9230769230769, 'REAL' => 64, 'AVANCE' => 98.5, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 61, 'VARIACION' => 4.9, 'PROM' => 57.8333333333333, 'VARIACION_2' => 10.7, 'DIC' => 67, 'VARIACION_3' => -4.5],
        (object) ['DEALER' => '', 'META' => 128, 'PREVISION' => 106, 'GAP' => -22, 'CUMPLIMIENTO' => 82.8125, 'REAL' => 104, 'AVANCE' => 81.3, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 93, 'VARIACION' => 11.8, 'PROM' => 86.75, 'VARIACION_2' => 19.9, 'DIC' => 81, 'VARIACION_3' => 28.4],

    ];

    return view('seguimiento_general', compact('info_1', 'info_2', 'info_3', 'periodo'));
})->name('seguimiento_general');

Route::get('/stock_dealer', function () {

    if (!session()->has('usuario')) return redirect()->route('login');

    $dealer = collect([
        (object) ['CLASIFICACION' => 'A', 'STOCK' => 119917, 'PORCENTAJE' => 33],
        (object) ['CLASIFICACION' => 'B', 'STOCK' => 34324, 'PORCENTAJE' => 9],
        (object) ['CLASIFICACION' => 'C', 'STOCK' => 208798, 'PORCENTAJE' => 58],
        (object) ['CLASIFICACION' => 'D', 'STOCK' => 0, 'PORCENTAJE' => 0],
        (object) ['CLASIFICACION' => 'E', 'STOCK' => 0, 'PORCENTAJE' => 0],
        (object) ['CLASIFICACION' => 'F', 'STOCK' => 0, 'PORCENTAJE' => 0],
    ]);

    $labels = $dealer->reduce(function ($o, $item) {
        $o[] = $item->CLASIFICACION;
        return $o;
    }, []);

    $bars = $dealer->reduce(function ($o, $item) {
        $o[] = $item->STOCK;
        return $o;
    }, []);

    $lines = $dealer->reduce(function ($o, $item) {
        $o[] = $item->PORCENTAJE;
        return $o;
    }, []);

    return view('stock_dealer', compact('dealer', 'labels', 'bars', 'lines'));
})->name('stock_dealer');

Route::get('/gestion_por_dealer', function () {
    
    if (!session()->has('usuario')) return redirect()->route('login');

    // Estructura de datos completa: MARCA -> SEDE -> SERVICIO -> AÑO -> DATOS
    // Esta estructura permite agregar fácilmente nuevas marcas, sedes, servicios y años
    $datosCompletos = [
        'HONDA' => [
            'venezuela' => [
                'MECANICA' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 34229, 123097, 107140, 116791, 140771, 153700, 156798, 118932],
                        'ots' => [0, 0, 0, 0, 0, 44, 133, 131, 136, 148, 159, 169, 132],
                        'ticket' => [0, 0, 0, 0, 0, 778, 926, 818, 859, 951, 967, 928, 901],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 778, 926, 818, 859, 951, 967, 928],
                        'ots_grafico' => [0, 0, 0, 0, 0, 44, 133, 131, 136, 148, 159, 169]
                    ],
                    '2025' => [
                        'facturacion' => [112658, 125310, 137415, 98750, 108920, 95430, 102150, 118750, 105680, 110201, 0, 0, 109202],
                        'ots' => [157, 131, 164, 98, 125, 108, 115, 142, 128, 140, 0, 0, 145],
                        'ticket' => [718, 957, 838, 1008, 872, 884, 888, 836, 826, 787, 0, 0, 753],
                        'ticket_grafico' => [718, 957, 838, 1008, 872, 884, 888, 836, 826, 787, 0, 0],
                        'ots_grafico' => [157, 131, 164, 98, 125, 108, 115, 142, 128, 140, 0, 0]
                    ]
                ],
                'PYP' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 23334, 10334, 53310, 47695, 22655, 12498, 28304],
                        'ots' => [0, 0, 0, 0, 0, 0, 17, 6, 20, 17, 11, 12, 14],
                        'ticket' => [0, 0, 0, 0, 0, 0, 1373, 1722, 2665, 2806, 2060, 1042, 2022],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 1373, 1722, 2665, 2806, 2060, 1042],
                        'ots_grafico' => [0, 0, 0, 0, 0, 0, 17, 6, 20, 17, 11, 12]
                    ],
                    '2025' => [
                        'facturacion' => [26941, 9777, 19258, 34570, 18473, 31971, 23870, 0, 53391, 53017, 0, 0, 27127],
                        'ots' => [9, 12, 12, 17, 14, 11, 18, 0, 13, 12, 0, 0, 12],
                        'ticket' => [2993, 815, 1605, 2034, 1320, 2906, 1326, 0, 4107, 4418, 0, 0, 2261],
                        'ticket_grafico' => [2993, 815, 1605, 2034, 1320, 2906, 1326, 0, 4107, 4418, 0, 0],
                        'ots_grafico' => [9, 12, 12, 17, 14, 11, 18, 0, 13, 12, 0, 0]
                    ]
                ]
            ],
            'aviacion' => [
                'MECANICA' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 0, 0, 1471, 1152, 512, 0, 448],
                        'ots' => [0, 0, 0, 0, 0, 0, 0, 0, 4, 2, 1, 0, 1],
                        'ticket' => [0, 0, 0, 0, 0, 0, 0, 0, 368, 576, 512, 0, 448],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 368, 576, 512, 0],
                        'ots_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 4, 2, 1, 0]
                    ],
                    '2025' => [
                        'facturacion' => [1310, 0, 631, 0, 0, 0, 1460, 0, 0, 1522, 0, 0, 492],
                        'ots' => [2, 0, 1, 0, 0, 0, 3, 0, 0, 2, 0, 0, 1],
                        'ticket' => [655, 0, 631, 0, 0, 0, 487, 0, 0, 761, 0, 0, 492],
                        'ticket_grafico' => [655, 0, 631, 0, 0, 0, 487, 0, 0, 761, 0, 0],
                        'ots_grafico' => [2, 0, 1, 0, 0, 0, 3, 0, 0, 2, 0, 0]
                    ]
                ],
                'PYP' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                    ],
                    '2025' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                    ]
                ]
            ],
            'moquegua' => [
                'MECANICA' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 508, 2239, 4458, 4150, 4993, 381, 3221, 2850],
                        'ots' => [0, 0, 0, 0, 0, 1, 2, 6, 5, 7, 1, 4, 4],
                        'ticket' => [0, 0, 0, 0, 0, 508, 1119, 743, 830, 713, 381, 805, 713],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 508, 1119, 743, 830, 713, 381, 805],
                        'ots_grafico' => [0, 0, 0, 0, 0, 1, 2, 6, 5, 7, 1, 4]
                    ],
                    '2025' => [
                        'facturacion' => [3350, 3899, 1878, 7472, 2820, 5175, 2961, 1185, 4410, 4682, 0, 0, 3783],
                        'ots' => [5, 6, 4, 8, 4, 8, 4, 3, 4, 8, 0, 0, 6],
                        'ticket' => [670, 650, 469, 934, 705, 647, 740, 395, 1103, 585, 0, 0, 631],
                        'ticket_grafico' => [670, 650, 469, 934, 705, 647, 740, 395, 1103, 585, 0, 0],
                        'ots_grafico' => [5, 6, 4, 8, 4, 8, 4, 3, 4, 8, 0, 0]
                    ]
                ],
                'PYP' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                    ],
                    '2025' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                    ]
                ]
            ],
            'ilo' => [
                'MECANICA' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 3482, 8401, 6575, 13044, 6942, 7917, 6923, 7612],
                        'ots' => [0, 0, 0, 0, 0, 4, 13, 7, 10, 7, 11, 8, 9],
                        'ticket' => [0, 0, 0, 0, 0, 870, 646, 939, 1304, 992, 720, 865, 846],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 870, 646, 939, 1304, 992, 720, 865],
                        'ots_grafico' => [0, 0, 0, 0, 0, 4, 13, 7, 10, 7, 11, 8]
                    ],
                    '2025' => [
                        'facturacion' => [7771, 15000, 2703, 7248, 4369, 12874, 12574, 7669, 8498, 8331, 0, 0, 8704],
                        'ots' => [10, 14, 4, 11, 6, 12, 6, 9, 10, 6, 0, 0, 9],
                        'ticket' => [777, 1071, 676, 659, 728, 1073, 2096, 852, 850, 1389, 0, 0, 967],
                        'ticket_grafico' => [777, 1071, 676, 659, 728, 1073, 2096, 852, 850, 1389, 0, 0],
                        'ots_grafico' => [10, 14, 4, 11, 6, 12, 6, 9, 10, 6, 0, 0]
                    ]
                ],
                'PYP' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots' => [0, 0, 0, 0, 0, 0, 0, 0, 2, 0, 0, 1, 1],
                        'ticket' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 2, 0, 0, 1]
                    ],
                    '2025' => [
                        'facturacion' => [0, 0, 0, 0, 0, 511, 0, 0, 0, 1133, 0, 0, 164],
                        'ots' => [0, 0, 1, 1, 2, 1, 2, 0, 0, 2, 0, 0, 1],
                        'ticket' => [0, 0, 0, 0, 0, 511, 0, 0, 0, 566, 0, 0, 164],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 511, 0, 0, 0, 566, 0, 0],
                        'ots_grafico' => [0, 0, 1, 1, 2, 1, 2, 0, 0, 2, 0, 0]
                    ]
                ]
            ],
            'juliaca' => [
                'MECANICA' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 1133, 2177, 1224, 3795, 1652, 7748, 4579, 3187],
                        'ots' => [0, 0, 0, 0, 0, 2, 5, 4, 7, 3, 5, 5, 5],
                        'ticket' => [0, 0, 0, 0, 0, 566, 435, 306, 542, 551, 1550, 916, 637],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 566, 435, 306, 542, 551, 1550, 916],
                        'ots_grafico' => [0, 0, 0, 0, 0, 2, 5, 4, 7, 3, 5, 5]
                    ],
                    '2025' => [
                        'facturacion' => [3665, 1330, 5284, 5882, 4153, 6734, 4112, 3704, 12084, 5892, 0, 0, 5284],
                        'ots' => [7, 3, 8, 9, 8, 7, 8, 6, 10, 8, 0, 0, 8],
                        'ticket' => [524, 443, 661, 654, 519, 962, 514, 617, 1208, 737, 0, 0, 661],
                        'ticket_grafico' => [524, 443, 661, 654, 519, 962, 514, 617, 1208, 737, 0, 0],
                        'ots_grafico' => [7, 3, 8, 9, 8, 7, 8, 6, 10, 8, 0, 0]
                    ]
                ],
                'PYP' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots' => [0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 1],
                        'ticket' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots_grafico' => [0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0]
                    ],
                    '2025' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 0, 0, 3023, 0, 0, 0, 302],
                        'ots' => [0, 2, 0, 0, 0, 0, 2, 0, 1, 0, 0, 0, 1],
                        'ticket' => [0, 0, 0, 0, 0, 0, 0, 0, 3023, 0, 0, 0, 302],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 3023, 0, 0, 0],
                        'ots_grafico' => [0, 2, 0, 0, 0, 0, 2, 0, 1, 0, 0, 0]
                    ]
                ]
            ],
            'camana' => [
                'MECANICA' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 1215, 0, 85, 464, 0, 0, 252],
                        'ots' => [0, 0, 0, 0, 0, 0, 1, 0, 1, 2, 0, 0, 1],
                        'ticket' => [0, 0, 0, 0, 0, 0, 1215, 0, 85, 232, 0, 0, 252],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 1215, 0, 85, 232, 0, 0],
                        'ots_grafico' => [0, 0, 0, 0, 0, 0, 1, 0, 1, 2, 0, 0]
                    ],
                    '2025' => [
                        'facturacion' => [0, 0, 0, 442, 0, 0, 0, 394, 0, 0, 0, 0, 84],
                        'ots' => [0, 0, 0, 1, 0, 0, 0, 1, 0, 0, 0, 0, 1],
                        'ticket' => [0, 0, 0, 442, 0, 0, 0, 394, 0, 0, 0, 0, 84],
                        'ticket_grafico' => [0, 0, 0, 442, 0, 0, 0, 394, 0, 0, 0, 0],
                        'ots_grafico' => [0, 0, 0, 1, 0, 0, 0, 1, 0, 0, 0, 0]
                    ]
                ],
                'PYP' => [
                    '2024' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                    ],
                    '2025' => [
                        'facturacion' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ticket_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        'ots_grafico' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                    ]
                ]
            ],
        ],
        // Aquí puedes agregar más marcas:
        // 'HYUNDAI' => [...],
        // 'VOLKSWAGEN' => [...],
    ];

    // Valores por defecto (HONDA - venezuela - MECANICA - 2024)
    $marca_default = 'HONDA';
    $sede_default = 'venezuela';
    $servicio_default = 'MECANICA';
    $anio_default = '2024';

    $meses = ['Ene-24', 'Feb-24', 'Mar-24', 'Abr-24', 'May-24', 'Jun-24', 'Jul-24', 'Ago-24', 'Sep-24', 'Oct-24', 'Nov-24', 'Dic-24'];
    
    // Obtener datos por defecto
    $datos_default = $datosCompletos[$marca_default][$sede_default][$servicio_default][$anio_default] ?? null;
    
    if ($datos_default) {
        $facturacion = $datos_default['facturacion'];
        $ots = $datos_default['ots'];
        $ticket = $datos_default['ticket'];
        $ticket_grafico = $datos_default['ticket_grafico'];
    } else {
        // Valores por defecto si no hay datos
        $facturacion = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
        $ots = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
        $ticket = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
        $ticket_grafico = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
    }

    return view('gestion_por_dealer', compact('meses', 'facturacion', 'ots', 'ticket', 'ticket_grafico', 'datosCompletos'));
})->name('gestion_por_dealer');

Route::get('/retencion', function () {

    $data = (object) [
        'col_1' => (object) [
            'anhos' => ['AÑO 1', 'AÑO 2', 'AÑO 3', 'AÑO 4', 'AÑO 5'],
            'total_vh' => [350, 300, 315, 250, 240],
            'avance_dealer' => [158, 120, 111, 75, 60],            
            'alcance' => [45, 40, 35, 30, 25],
            'retencion' => [65, 55, 50, 45, 40],
            'alcance_retencion' => [20, 15, 15, 15, 15],
        ],
        'col_2' => (object) [
            'anhos' => ['AÑO 1', 'AÑO 2', 'AÑO 3', 'AÑO 4', 'AÑO 5'],
            'total_vh' => [110, 95, 78, 64, 78],
            'avance_dealer' => [72, 51, 20, 20, 8],
            'alcance' => [65, 53, 25, 30, 10],
            'retencion' => [65, 55, 50, 45, 40],
            'alcance_retencion' => [0, 2, 25, 15, 30],
        ]
    ];

    return view('retencion', compact('data'));
})->name('retencion');

Route::get('/metas', function () {

    $meses = ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SET', 'OCT', 'NOV', 'DIC'];

    return view('metas', compact('meses'));
})->name('metas');

Route::get('/gestion', function () {

    $info_1 = [
        (object) ['DEALER' => 'DEALER 1', 'META' => 90000, 'PREVISION' => 90000, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 42878.88, 'AVANCE' => 47.6, 'INVENTARIO' => 150000, 'MOS' => 2.5, 'NOV' => 46806.49, 'VARIACION' => -8.4, 'PROM' => 74298.8058333333, 'VARIACION_2' => -42.3, 'DIC' => 83460.65, 'VARIACION_3' => -48.6],
        (object) ['DEALER' => 'DEALER 2', 'META' => 15000, 'PREVISION' => 10000, 'GAP' => -5000, 'CUMPLIMIENTO' => 66.6666666666667, 'REAL' => 3418.03, 'AVANCE' => 22.8, 'INVENTARIO' => 3418.03, 'MOS' => 1.6, 'NOV' => 7493.28, 'VARIACION' => -54.4, 'PROM' => 22356.5308333333, 'VARIACION_2' => -84.7, 'DIC' => 21310.47, 'VARIACION_3' => -84],
        (object) ['DEALER' => 'DEALER 3', 'META' => 56000, 'PREVISION' => 56000, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 92055.6100000001, 'AVANCE' => 164.4, 'INVENTARIO' => 45880, 'MOS' => 4.5, 'NOV' => 92086.68, 'VARIACION' => 0, 'PROM' => 69310.5891666667, 'VARIACION_2' => 32.8, 'DIC' => 50132.13, 'VARIACION_3' => 83.6],
        (object) ['DEALER' => 'DEALER 4', 'META' => 120000, 'PREVISION' => 80000, 'GAP' => -40000, 'CUMPLIMIENTO' => 66.6666666666667, 'REAL' => 178415.28, 'AVANCE' => 148.7, 'INVENTARIO' => 178415.28, 'MOS' => 3.8, 'NOV' => 130115.81, 'VARIACION' => 37.1, 'PROM' => 111847.223333333, 'VARIACION_2' => 59.5, 'DIC' => 48057.82, 'VARIACION_3' => 271.3],
        (object) ['DEALER' => 'DEALER 5', 'META' => 88000, 'PREVISION' => 88000, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 54508.11, 'AVANCE' => 61.9, 'INVENTARIO' => 230000, 'MOS' => 4.1, 'NOV' => 94051.69, 'VARIACION' => -42, 'PROM' => 80700.4425, 'VARIACION_2' => -32.5, 'DIC' => 82342.86, 'VARIACION_3' => -33.8],
        (object) ['DEALER' => 'DEALER 6', 'META' => 450000, 'PREVISION' => 450000, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 333284.04, 'AVANCE' => 74.1, 'INVENTARIO' => 150123, 'MOS' => 0.9, 'NOV' => 452303.729999999, 'VARIACION' => -26.3, 'PROM' => 364727.555, 'VARIACION_2' => -8.6, 'DIC' => 409049.58, 'VARIACION_3' => -18.5],
        (object) ['DEALER' => '', 'META' => 819000, 'PREVISION' => 774000, 'GAP' => -45000, 'CUMPLIMIENTO' => 94.5054945054945, 'REAL' => 704559.95, 'AVANCE' => 86, 'INVENTARIO' => 757836.31, 'MOS' => 4.8, 'NOV' => 822857.679999999, 'VARIACION' => -14.4, 'PROM' => 723241.146666667, 'VARIACION_2' => -2.6, 'DIC' => 694353.51, 'VARIACION_3' => 1.5],
    ];

    $info_2 = [
        (object) ['DEALER' => 'DEALER 1', 'META' => 198, 'PREVISION' => 180, 'GAP' => -18, 'CUMPLIMIENTO' => 90.9090909090909, 'REAL' => 130, 'AVANCE' => 65.7, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 98, 'VARIACION' => 32.7, 'PROM' => 155, 'VARIACION_2' => -16.1, 'DIC' => 229, 'VARIACION_3' => -43.2],
        (object) ['DEALER' => 'DEALER 2', 'META' => 63, 'PREVISION' => 63, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 58, 'AVANCE' => 92.1, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 65, 'VARIACION' => -10.8, 'PROM' => 60.5833333333333, 'VARIACION_2' => -4.3, 'DIC' => 53, 'VARIACION_3' => 9.4],
        (object) ['DEALER' => 'DEALER 3', 'META' => 90, 'PREVISION' => 90, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 108, 'AVANCE' => 120, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 108, 'VARIACION' => 0, 'PROM' => 75.3333333333333, 'VARIACION_2' => 43.4, 'DIC' => 48, 'VARIACION_3' => 125],
        (object) ['DEALER' => 'DEALER 4', 'META' => 90, 'PREVISION' => 90, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 135, 'AVANCE' => 150, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 123, 'VARIACION' => 9.8, 'PROM' => 87.75, 'VARIACION_2' => 53.8, 'DIC' => 35, 'VARIACION_3' => 285.7],
        (object) ['DEALER' => 'DEALER 5', 'META' => 198, 'PREVISION' => 198, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 218, 'AVANCE' => 110.1, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 199, 'VARIACION' => 9.5, 'PROM' => 200.583333333333, 'VARIACION_2' => 8.7, 'DIC' => 235, 'VARIACION_3' => -7.2],
        (object) ['DEALER' => 'DEALER 6', 'META' => 329, 'PREVISION' => 329, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 336, 'AVANCE' => 102.1, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 350, 'VARIACION' => -4, 'PROM' => 319, 'VARIACION_2' => 5.3, 'DIC' => 312, 'VARIACION_3' => 7.7],
        (object) ['DEALER' => '', 'META' => 968, 'PREVISION' => 950, 'GAP' => -18, 'CUMPLIMIENTO' => 98.1404958677686, 'REAL' => 985, 'AVANCE' => 101.8, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 943, 'VARIACION' => 4.5, 'PROM' => 898.25, 'VARIACION_2' => 9.7, 'DIC' => 912, 'VARIACION_3' => 8],
    ];

    $info_3 = [
        (object) ['DEALER' => 'DEALER 1', 'META' => 22, 'PREVISION' => 22, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 10, 'AVANCE' => 45.5, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 9, 'VARIACION' => 11.1, 'PROM' => 8.08333333333333, 'VARIACION_2' => 23.7, 'DIC' => 7, 'VARIACION_3' => 42.9],
        (object) ['DEALER' => 'DEALER 2', 'META' => 7, 'PREVISION' => 7, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 1, 'AVANCE' => 14.3, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 0, 'VARIACION' => 0, 'PROM' => 1.83333333333333, 'VARIACION_2' => -45.5, 'DIC' => 3, 'VARIACION_3' => -66.7],
        (object) ['DEALER' => 'DEALER 3', 'META' => 10, 'PREVISION' => 10, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 4, 'AVANCE' => 40, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 3, 'VARIACION' => 33.3, 'PROM' => 5.25, 'VARIACION_2' => -23.8, 'DIC' => 0, 'VARIACION_3' => 0],
        (object) ['DEALER' => 'DEALER 4', 'META' => 2, 'PREVISION' => 2, 'GAP' => 0, 'CUMPLIMIENTO' => 100, 'REAL' => 10, 'AVANCE' => 500, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 12, 'VARIACION' => -16.7, 'PROM' => 5.25, 'VARIACION_2' => 90.5, 'DIC' => 0, 'VARIACION_3' => 0],
        (object) ['DEALER' => 'DEALER 5', 'META' => 22, 'PREVISION' => 15, 'GAP' => -7, 'CUMPLIMIENTO' => 68.1818181818182, 'REAL' => 15, 'AVANCE' => 68.2, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 8, 'VARIACION' => 87.5, 'PROM' => 8.5, 'VARIACION_2' => 76.5, 'DIC' => 4, 'VARIACION_3' => 275],
        (object) ['DEALER' => 'DEALER 6', 'META' => 65, 'PREVISION' => 50, 'GAP' => -15, 'CUMPLIMIENTO' => 76.9230769230769, 'REAL' => 64, 'AVANCE' => 98.5, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 61, 'VARIACION' => 4.9, 'PROM' => 57.8333333333333, 'VARIACION_2' => 10.7, 'DIC' => 67, 'VARIACION_3' => -4.5],
        (object) ['DEALER' => '', 'META' => 128, 'PREVISION' => 106, 'GAP' => -22, 'CUMPLIMIENTO' => 82.8125, 'REAL' => 104, 'AVANCE' => 81.3, 'INVENTARIO' => 0, 'MOS' => 0, 'NOV' => 93, 'VARIACION' => 11.8, 'PROM' => 86.75, 'VARIACION_2' => 19.9, 'DIC' => 81, 'VARIACION_3' => 28.4],

    ];

    return view('gestion', compact('info_1', 'info_2', 'info_3'));
})->name('gestion');

Route::get('/asignar_dealer', function () {

    $locales = ['DEALER 7', 'DEALER 8', 'DEALER 9', 'DEALER 10', 'DEALER 11', 'DEALER 12'];
    $dealers = ['DEALER 1', 'DEALER 2', 'DEALER 3', 'DEALER 4', 'DEALER 5', 'DEALER 6'];

    return view('asignar_dealer', compact('locales', 'dealers'));
})->name('asignar_dealer');

Route::get('/reportes/comparador_mecanica', function() {

    // Estructura de datos completa: MARCA -> MES -> DATOS
    // Esta estructura permite agregar fácilmente nuevas marcas y meses
    $datosCompletos = [
        'HONDA' => [
            'OCTUBRE' => [
                // Facturación
        (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => true, 'title' => 'Facturacion'],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ingreso MO', 'd1' => 47215, 'd1p' => null, 'd2' => 162, 'd2p' => null, 'd3' => 2291, 'd3p' => null, 'd4' => 2823, 'd4p' => null, 'd5' => 2034, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ingreso Serv. T', 'd1' => 5915, 'd1p' => null, 'd2' => 59, 'd2p' => null, 'd3' => 85, 'd3p' => null, 'd4' => 208, 'd4p' => null, 'd5' => 237, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ingreso Repue', 'd1' => 76592, 'd1p' => null, 'd2' => 1301, 'd2p' => null, 'd3' => 2306, 'd3p' => null, 'd4' => 5300, 'd4p' => null, 'd5' => 3621, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => '<b>Ingreso Total</b>', 'd1' => 129722, 'd1p' => null, 'd2' => 1522, 'd2p' => null, 'd3' => 4682, 'd3p' => null, 'd4' => 8331, 'd4p' => null, 'd5' => 5892, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                // Utilidad
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Utilidad MO /', 'd1' => 37772, 'd1p' => 80, 'd2' => 130, 'd2p' => 80, 'd3' => 1833, 'd3p' => 80, 'd4' => 2259, 'd4p' => 80, 'd5' => 1627, 'd5p' => 80, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Utilidad Serv.', 'd1' => 1470, 'd1p' => 25, 'd2' => 17, 'd2p' => 29, 'd3' => 42, 'd3p' => 50, 'd4' => 58, 'd4p' => 28, 'd5' => 212, 'd5p' => 89, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Utilidad Repu', 'd1' => 24778, 'd1p' => 32, 'd2' => 446, 'd2p' => 34, 'd3' => 980, 'd3p' => 43, 'd4' => 1828, 'd4p' => 34, 'd5' => 1277, 'd5p' => 35, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => true, 'apply_classes' => 'bg-rep-total text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => '<b>Utilidad Total</b>', 'd1' => 64019, 'd1p' => 49, 'd2' => 593, 'd2p' => 39, 'd3' => 2856, 'd3p' => 61, 'd4' => 4144, 'd4p' => 50, 'd5' => 3116, 'd5p' => 53, 'd6' => 0, 'd6p' => 0],
                // Ots
        (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => true, 'title' => 'Ots'],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center txt-rep-orange f-bold', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => '<b>Público</b>', 'd1' => 123, 'd1p' => null, 'd2' => 2, 'd2p' => null, 'd3' => 8, 'd3p' => null, 'd4' => 6, 'd4p' => null, 'd5' => 8, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => 'Garantía', 'd1' => 26, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => 'Reclamo', 'd1' => 0, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => 'Interna', 'd1' => 0, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                // Ticket
        (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => true, 'title' => 'Ticket'],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center txt-rep-orange f-bold', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => 'Ots Facturada:', 'd1' => 149, 'd1p' => null, 'd2' => 2, 'd2p' => null, 'd3' => 8, 'd3p' => null, 'd4' => 6, 'd4p' => null, 'd5' => 8, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ticket Promedic', 'd1' => 871, 'd1p' => null, 'd2' => 761, 'd2p' => null, 'd3' => 585, 'd3p' => null, 'd4' => 1389, 'd4p' => null, 'd5' => 737, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ticket MO', 'd1' => 317, 'd1p' => null, 'd2' => 1, 'd2p' => null, 'd3' => 15, 'd3p' => null, 'd4' => 19, 'd4p' => null, 'd5' => 14, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ticket Serv. Te', 'd1' => 40, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 1, 'd3p' => null, 'd4' => 1, 'd4p' => null, 'd5' => 2, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ticket Repues', 'd1' => 514, 'd1p' => null, 'd2' => 9, 'd2p' => null, 'd3' => 15, 'd3p' => null, 'd4' => 36, 'd4p' => null, 'd5' => 24, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                // Participación Facturación
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => true, 'title' => 'Participación Facturación'],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center txt-rep-blue f-bold', 'porc' => true, 'x100' => true, 's' => false, 'negrita' => false, 'title' => 'Mano de Obra', 'd1' => 0.36, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0.02, 'd3p' => null, 'd4' => 0.02, 'd4p' => null, 'd5' => 0.02, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center txt-rep-blue f-bold', 'porc' => true, 'x100' => true, 's' => false, 'negrita' => false, 'title' => 'Serv. Terceros', 'd1' => 0.05, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center txt-rep-blue f-bold', 'porc' => true, 'x100' => true, 's' => false, 'negrita' => false, 'title' => 'Repuestos', 'd1' => 0.59, 'd1p' => null, 'd2' => 0.01, 'd2p' => null, 'd3' => 0.02, 'd3p' => null, 'd4' => 0.04, 'd4p' => null, 'd5' => 0.03, 'd5p' => null, 'd6' => 0, 'd6p' => null],
            ],
            // Aquí puedes agregar más meses:
            // 'NOVIEMBRE' => [...],
            // 'DICIEMBRE' => [...],
        ],
        // Aquí puedes agregar más marcas:
        // 'HYUNDAI' => [...],
        // 'VOLKSWAGEN' => [...],
    ];

    $dealers = [null, 'Aqp Venezuela', 'Aqp Aviación', 'Moquegua', 'Ilo', 'Juliaca', 'Aqp Camaná'];
    
    // Valores por defecto (HONDA - OCTUBRE)
    $marca_default = 'HONDA';
    $mes_default = 'OCTUBRE';
    
    // Obtener datos por defecto
    $data = $datosCompletos[$marca_default][$mes_default] ?? [];

    return view('reportes.comparador_mecanica', compact('dealers', 'data', 'datosCompletos'));
})->name('reportes.comparador_mecanica');

Route::get('/reportes/comparador_repuestos', function() {

    // Estructura de datos completa: MARCA -> MES -> DATOS
    // Esta estructura permite agregar fácilmente nuevas marcas y meses
    $datosCompletos = [
        'HONDA' => [
            'OCTUBRE' => [
                // Facturación
        (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => true, 'title' => 'Facturacion'],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ingreso Mecánica', 'd1' => 83211, 'd1p' => null, 'd2' => 5347, 'd2p' => null, 'd3' => 3974, 'd3p' => null, 'd4' => 7968, 'd4p' => null, 'd5' => 6446, 'd5p' => null, 'd6' => 1919, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ingreso PYP', 'd1' => 23056, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ingreso Mesón', 'd1' => 27582, 'd1p' => null, 'd2' => 27582, 'd2p' => null, 'd3' => 27582, 'd3p' => null, 'd4' => 27582, 'd4p' => null, 'd5' => 27582, 'd5p' => null, 'd6' => 27582, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => '<b>Ingreso Total</b>', 'd1' => 133849, 'd1p' => null, 'd2' => 32928, 'd2p' => null, 'd3' => 31556, 'd3p' => null, 'd4' => 35550, 'd4p' => null, 'd5' => 34028, 'd5p' => null, 'd6' => 29501, 'd6p' => null],
                // Utilidad
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Utilidad Mec / Margen', 'd1' => 27039, 'd1p' => 32, 'd2' => 2121, 'd2p' => 40, 'd3' => 1682, 'd3p' => 42, 'd4' => 2934, 'd4p' => 37, 'd5' => 2421, 'd5p' => 38, 'd6' => 775, 'd6p' => 40],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Utilidad PYP / Margen', 'd1' => 7566, 'd1p' => 33, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 0, 'd4p' => 0, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Utilidad Mesón / Margen', 'd1' => 11408, 'd1p' => 41, 'd2' => 11408, 'd2p' => 41, 'd3' => 11408, 'd3p' => 41, 'd4' => 11408, 'd4p' => 41, 'd5' => 11408, 'd5p' => 41, 'd6' => 11408, 'd6p' => 41],
                (object) ['total' => true, 'apply_classes' => 'bg-rep-total text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => '<b>Utilidad Total</b>', 'd1' => 46014, 'd1p' => 34, 'd2' => 13529, 'd2p' => 41, 'd3' => 13091, 'd3p' => 41, 'd4' => 14342, 'd4p' => 40, 'd5' => 13830, 'd5p' => 41, 'd6' => 12184, 'd6p' => 41],
                // Ots Facturadas
        (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => true, 'title' => 'Ots Facturadas'],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => 'Mecánica', 'd1' => 149, 'd1p' => null, 'd2' => 2, 'd2p' => null, 'd3' => 8, 'd3p' => null, 'd4' => 6, 'd4p' => null, 'd5' => 8, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => 'PYP', 'd1' => 16, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 2, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                // Ticket
        (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => true, 'title' => 'Ticket'],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ticket Mecánica', 'd1' => 558, 'd1p' => null, 'd2' => 2673, 'd2p' => null, 'd3' => 497, 'd3p' => null, 'd4' => 1328, 'd4p' => null, 'd5' => 806, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ticket PYP', 'd1' => 1441, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
            ],
            // Aquí puedes agregar más meses:
            // 'NOVIEMBRE' => [...],
            // 'DICIEMBRE' => [...],
        ],
        // Aquí puedes agregar más marcas:
        // 'HYUNDAI' => [...],
        // 'VOLKSWAGEN' => [...],
    ];

    $dealers = [null, 'Aqp Venezuela', 'Aqp Aviación', 'Moquegua', 'Ilo', 'Juliaca', 'Aqp Camaná'];
    
    // Valores por defecto (HONDA - OCTUBRE)
    $marca_default = 'HONDA';
    $mes_default = 'OCTUBRE';
    
    // Obtener datos por defecto
    $data = $datosCompletos[$marca_default][$mes_default] ?? [];

    return view('reportes.comparador_repuestos', compact('dealers', 'data', 'datosCompletos'));
})->name('reportes.comparador_repuestos');

Route::get('/reportes/comparador_pyp', function() {

    // Estructura de datos completa: MARCA -> MES -> DATOS
    // Esta estructura permite agregar fácilmente nuevas marcas y meses
    $datosCompletos = [
        'HONDA' => [
            'OCTUBRE' => [
                // Facturación
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => true, 'title' => 'Facturacion'],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ingreso MO', 'd1' => 20830, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ingreso Serv. T', 'd1' => 52, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Ingreso Repue', 'd1' => 38676, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 300, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => '<b>Ingreso Total</b>', 'd1' => 59557, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 300, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                // Utilidad
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Utilidad MO', 'd1' => 16664, 'd1p' => 80, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 0, 'd4p' => 0, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Utilidad Serv.', 'd1' => 14, 'd1p' => 26, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 0, 'd4p' => 0, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Utilidad Repue', 'd1' => 11193, 'd1p' => 29, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 130, 'd4p' => 43, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => true, 'apply_classes' => 'bg-rep-total text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => '<b>Utilidad Total</b>', 'd1' => 27870, 'd1p' => 47, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 130, 'd4p' => 43, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                // Ots x Seguro
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => true, 'title' => 'Ots x Seguro'],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => 'La Positiva', 'd1' => 2, 'd1p' => 13, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 0, 'd4p' => 0, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => 'Pacifico', 'd1' => 2, 'd1p' => 13, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 0, 'd4p' => 0, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => 'Particular', 'd1' => 10, 'd1p' => 63, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 2, 'd4p' => 13, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => 'Qualitas', 'd1' => 1, 'd1p' => 6, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 0, 'd4p' => 0, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => false, 'negrita' => false, 'title' => 'Rimac', 'd1' => 1, 'd1p' => 6, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 0, 'd4p' => 0, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                // Facturación x Seguro
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => true, 'title' => 'Facturación x Seguro'],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'La Positiva', 'd1' => 34949, 'd1p' => 58, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 0, 'd4p' => 0, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Pacifico', 'd1' => 1708, 'd1p' => 3, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 0, 'd4p' => 0, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Particular', 'd1' => 12542, 'd1p' => 21, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 1133, 'd4p' => 2, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Qualitas', 'd1' => 6089, 'd1p' => 10, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 0, 'd4p' => 0, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Rimac', 'd1' => 4530, 'd1p' => 8, 'd2' => 0, 'd2p' => 0, 'd3' => 0, 'd3p' => 0, 'd4' => 0, 'd4p' => 0, 'd5' => 0, 'd5p' => 0, 'd6' => 0, 'd6p' => 0],
                // Ticket x Seguro
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => true, 'title' => 'Ticket x Seguro'],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'La Positiva', 'd1' => 17474, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Pacifico', 'd1' => 854, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Particular', 'd1' => 1254, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 566, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Qualitas', 'd1' => 6089, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
                (object) ['total' => false, 'apply_classes' => 'bg-reporte text-center', 'porc' => false, 'x100' => false, 's' => true, 'negrita' => false, 'title' => 'Rimac', 'd1' => 4530, 'd1p' => null, 'd2' => 0, 'd2p' => null, 'd3' => 0, 'd3p' => null, 'd4' => 0, 'd4p' => null, 'd5' => 0, 'd5p' => null, 'd6' => 0, 'd6p' => null],
            ],
            // Aquí puedes agregar más meses:
            // 'NOVIEMBRE' => [...],
            // 'DICIEMBRE' => [...],
        ],
        // Aquí puedes agregar más marcas:
        // 'HYUNDAI' => [...],
        // 'VOLKSWAGEN' => [...],
    ];

    $dealers = [null, 'Aqp Venezuela', 'Aqp Aviación', 'Moquegua', 'Ilo', 'Juliaca', 'Aqp Camaná'];
    
    // Valores por defecto (HONDA - OCTUBRE)
    $marca_default = 'HONDA';
    $mes_default = 'OCTUBRE';
    
    // Obtener datos por defecto
    $data = $datosCompletos[$marca_default][$mes_default] ?? [];

    return view('reportes.comparador_pyp', compact('dealers', 'data', 'datosCompletos'));
})->name('reportes.comparador_pyp');

Route::get('/mix_de_ventas', function() {
    $periodo = [
        'ENE-25' => '',
        'FEB-25' => '',
        'MAR-25' => '',
        'ABR-25' => '',
        'MAY-25' => '',
        'JUN-25' => '',
        'JUL-25' => '',
        'AGO-25' => '',
        'SEP-25' => '',
        'OCT-25' => 'selected',
        'NOV-25' => '',
        'DIC-25' => '',
    ];
    
    return view('mix_de_ventas', compact('periodo'));
})->name('mix_de_ventas');