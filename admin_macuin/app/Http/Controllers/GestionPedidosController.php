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

    /**
     * Muestra la lista de pedidos
     */
    public function index()
    {
        // Consumimos el endpoint de FastAPI (ope_endpoints.py)
        $response = $this->api->get('ope/pedidos');
        $pedidos = $response->json() ?? [];
        
        return view('gestiondepedidos', compact('pedidos'));
    }

    /**
     * (Opcional) Guardar un nuevo pedido en el futuro
     */
    public function store(Request $request)
    {
        $this->api->post('ope/pedidos', $request->all());
        return redirect()->route('pedidos.index')->with('success', 'Pedido creado exitosamente');
    }
}