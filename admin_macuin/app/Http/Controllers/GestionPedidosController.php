<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class GestionPedidosController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $response = $this->api->get('ope/pedidos');
        $pedidos = $response->json() ?? [];
        
        return view('gestiondepedidos', compact('pedidos'));
    }

    public function store(Request $request)
    {
        $this->api->post('ope/pedidos', $request->all());
        return redirect()->route('pedidos.index')->with('success', 'Pedido creado exitosamente');
    }
}