<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\GestionPedidosController;
use App\Http\Controllers\ReportesController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function (\App\Services\ApiService $api) {
        $pedidosResp = $api->get('ope/pedidos');
        $pedidos = $pedidosResp->json() ?? [];
        
        $ventasMes = 0;
        $ultimosPedidos = [];
        foreach($pedidos as $p) {
            $ventasMes += floatval($p['total_pedido'] ?? 0);
            $ultimosPedidos[] = $p;
        }
        $ultimosPedidos = array_slice(array_reverse($ultimosPedidos), 0, 5);

        foreach($ultimosPedidos as &$up) {
            $uResp = $api->get('usu/usuarios/' . $up['usuario_id']);
            $up['cliente_nombre'] = $uResp->json()['nombre'] ?? 'Desconocido';
        }

        $invResp = $api->get('inv/inventario');
        $productos = $invResp->json() ?? [];
        
        $stockCritico = array_filter($productos, function($item) {
            return ($item['stock'] ?? 0) <= 5;
        });
        
        usort($stockCritico, function($a, $b) {
            return $a['stock'] <=> $b['stock'];
        });
        $stockCritico = array_slice($stockCritico, 0, 5);

        $pedidosPorMes = [];
        $articulosPorMes = [];
        for ($i = 5; $i >= 0; $i--) {
            $mes = date('Y-m', strtotime("-$i months"));
            $pedidosPorMes[$mes] = 0;
            $articulosPorMes[$mes] = 0;
        }

        foreach ($pedidos as $p) {
            $estado = $p['estado_id'] ?? 1;
            if ($estado != 5 && isset($p['fecha_hora_registro'])) {
                $mes = date('Y-m', strtotime($p['fecha_hora_registro']));
                if (isset($pedidosPorMes[$mes])) {
                    $pedidosPorMes[$mes] += 1;
                }
            }
        }

        foreach ($productos as $inv) {
            if (isset($inv['fecha_hora_registro'])) {
                $mes = date('Y-m', strtotime($inv['fecha_hora_registro']));
                if (isset($articulosPorMes[$mes])) {
                    $articulosPorMes[$mes] += 1;
                }
            }
        }

        $mesesNombres = [
            '01'=>'Ene', '02'=>'Feb', '03'=>'Mar', '04'=>'Abr', 
            '05'=>'May', '06'=>'Jun', '07'=>'Jul', '08'=>'Ago', 
            '09'=>'Sep', '10'=>'Oct', '11'=>'Nov', '12'=>'Dic'
        ];

        $labels = [];
        $dataPedidos = [];
        $dataArticulos = [];
        foreach ($pedidosPorMes as $k => $v) {
            $parts = explode('-', $k);
            $labels[] = '"' . $mesesNombres[$parts[1]] . ' ' . $parts[0] . '"';
            $dataPedidos[] = $v;
            $dataArticulos[] = $articulosPorMes[$k];
        }

        $labelsStr = implode(',', $labels);
        $dataPedidosStr = implode(',', $dataPedidos);
        $dataArticulosStr = implode(',', $dataArticulos);

        return view('index', compact('ventasMes', 'ultimosPedidos', 'stockCritico', 'labelsStr', 'dataPedidosStr', 'dataArticulosStr'));
    })->name('dashboard');

    Route::get('/inventario', [InventoryController::class, 'index'])->name('inventario.index');
    Route::get('/inventario/crear', [InventoryController::class, 'create'])->name('inventario.create');
    Route::post('/inventario', [InventoryController::class, 'store'])->name('inventario.store');
    Route::get('/inventario/{id}/editar', [InventoryController::class, 'edit'])->name('inventario.edit');
    Route::put('/inventario/{id}', [InventoryController::class, 'update'])->name('inventario.update');
    Route::delete('/inventario/{id}', [InventoryController::class, 'destroy'])->name('inventario.destroy');

    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/crear', [ClienteController::class, 'create'])->name('clientes.create');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
    Route::put('/clientes/{id}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::delete('/clientes/{id}', [ClienteController::class, 'destroy'])->name('clientes.destroy');

    Route::get('/pedidos', [GestionPedidosController::class, 'index'])->name('pedidos.index');
    Route::post('/pedidos', [GestionPedidosController::class, 'store'])->name('pedidos.store');
    Route::put('/pedidos/{id}', [GestionPedidosController::class, 'update'])->name('pedidos.update');

    Route::post('/exportar/{formato}', [ReportesController::class, 'exportarTabla'])->name('reportes.exportar');

});