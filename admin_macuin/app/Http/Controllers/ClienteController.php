<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    /**
     * Muestra la lista de clientes
     */
    public function index()
    {
        // Asumiendo que tus clientes están en el endpoint de usuarios de FastAPI
        $response = $this->api->get('usu/usuarios');
        $clientes = $response->json() ?? [];
        
        return view('clientes', compact('clientes'));
    }

    /**
     * Muestra el formulario para crear un cliente
     */
    public function create()
    {
        return view('crearcliente');
    }

    /**
     * Guarda el cliente en FastAPI
     */
    public function store(Request $request)
    {
        $this->api->post('usu/usuarios', $request->all());
        return redirect()->route('clientes.index')->with('success', 'Cliente registrado');
    }
}
