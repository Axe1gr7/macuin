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
        
        $usuariosResp = $this->api->get('usu/usuarios');
        $usuarios = $usuariosResp->json() ?? [];
        
        $mapaUsuarios = [];
        foreach($usuarios as $u) {
            $mapaUsuarios[$u['id']] = $u['nombre'] . ' ' . ($u['apellido'] ?? '');
        }

        foreach ($pedidos as &$p) {
            $p['nombre_cliente'] = $mapaUsuarios[$p['usuario_id']] ?? 'Cliente (ID: ' . $p['usuario_id'] . ')';
        }
        
        return view('gestiondepedidos', compact('pedidos'));
    }

    public function store(Request $request)
    {
        $this->api->post('ope/pedidos', $request->all());
        return redirect()->route('pedidos.index')->with('success', 'Pedido creado exitosamente');
    }

    public function update(Request $request, $id)
    {
        $data = ['estado_id' => (int) $request->estado_id];
        $response = $this->api->put("ope/pedidos/{$id}", $data);

        if ($response->successful()) {
            return redirect()->route('pedidos.index')->with('success', 'Estado del pedido actualizado correctamente.');
        }

        return redirect()->back()->withErrors(['api_error' => 'No se pudo actualizar el pedido.']);
    }
}