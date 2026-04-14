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

        // Try binding user to each order if possible (Optional, we'll just display user ID if not fetched to save API calls)
        foreach($ultimosPedidos as &$up) {
            $uResp = $api->get('usu/usuarios/' . $up['usuario_id']);
            $up['cliente_nombre'] = $uResp->json()['nombre'] ?? 'Desconocido';
        }

        $invResp = $api->get('inv/inventario');
        $productos = $invResp->json() ?? [];
        
        $stockCritico = array_filter($productos, function($item) {
            return ($item['stock'] ?? 0) <= 5;
        });
        
        // Sort ascending by stock
        usort($stockCritico, function($a, $b) {
            return $a['stock'] <=> $b['stock'];
        });
        $stockCritico = array_slice($stockCritico, 0, 5);

        return view('index', compact('ventasMes', 'ultimosPedidos', 'stockCritico'));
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

    Route::get('/reportes', [ReportesController::class, 'index'])->name('reportes.index');

});