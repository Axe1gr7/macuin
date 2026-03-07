<?php

use Illuminate\Support\Facades\Route;

// Ruta para el Login
Route::get('/', function () {
    return view('login');
})->name('login');

// Ruta para el Dashboard
Route::get('/dashboard', function () {
    return view('index');
})->name('dashboard');

// Clientes
Route::get('/clientes', function () {
    return view('clientes');
})->name('clientes.index');

Route::get('/clientes/crear', function () {
    return view('crearcliente');
})->name('clientes.create');

// Inventario
Route::get('/inventario', function () {
    return view('inventario');
})->name('inventario.index');

Route::get('/inventario/crear', function () {
    return view('crearproducto');
})->name('inventario.create');

Route::get('/inventario/editar', function () {
    return view('editarproduct');
})->name('inventario.edit');

// Gestión de Pedidos
Route::get('/pedidos', function () {
    return view('gestiondepedidos');
})->name('pedidos.index');

// Reportes
Route::get('/reportes', function () {
    return view('reportes');
})->name('reportes.index');