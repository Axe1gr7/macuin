<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\GestionPedidosController;
use App\Http\Controllers\ReportesController;

// ---------------------------
// | RUTAS DE AUTENTICACIÓN  |
// ---------------------------

// GET: Muestra el formulario
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// POST: Procesa los datos del formulario
// IMPORTANTE: El nombre 'login.post' es el que usaremos en el action del HTML
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// POST: Cierra la sesión
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ---------------------------
// |    RUTAS PROTEGIDAS     |
// ---------------------------
Route::middleware(['web'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () { 
        return view('index'); 
    })->name('dashboard');

    // Inventario
    Route::get('/inventario', [InventoryController::class, 'index'])->name('inventario.index');
    Route::get('/inventario/crear', [InventoryController::class, 'create'])->name('inventario.create');
    Route::post('/inventario', [InventoryController::class, 'store'])->name('inventario.store');
    Route::get('/inventario/{id}/editar', [InventoryController::class, 'edit'])->name('inventario.edit');
    Route::put('/inventario/{id}', [InventoryController::class, 'update'])->name('inventario.update');
    Route::delete('/inventario/{id}', [InventoryController::class, 'destroy'])->name('inventario.destroy');

    // Clientes
    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/crear', [ClienteController::class, 'create'])->name('clientes.create');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');

    // Gestión de Pedidos
    Route::get('/pedidos', [GestionPedidosController::class, 'index'])->name('pedidos.index');
    Route::post('/pedidos', [GestionPedidosController::class, 'store'])->name('pedidos.store');

    // Reportes
    Route::get('/reportes', [ReportesController::class, 'index'])->name('reportes.index');
    
});