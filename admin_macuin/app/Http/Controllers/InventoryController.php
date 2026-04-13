<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class GestionPedidosController extends Controller
{
    protected $api;

    // Inyectamos el servicio de FastAPI
    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        // Llamas a la ruta de operaciones de tu FastAPI
        $response = $this->api->get('ope/pedidos');
        $pedidos = $response->json() ?? [];
        
        return view('gestiondepedidos', compact('pedidos'));
    }
}