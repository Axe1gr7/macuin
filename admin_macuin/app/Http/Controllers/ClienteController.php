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

    public function index()
    {
        $response = $this->api->get('usu/usuarios');
        $raw = $response->json() ?? [];

        $tipoMap = [1 => 'Taller', 2 => 'Particular', 3 => 'General'];

        $clientes = array_map(function ($c) use ($tipoMap) {
            return [
                'id_cliente'    => $c['id'],
                'nombre'        => $c['nombre'],
                'correo'        => $c['correo'],
                'telefono'      => $c['telefono'],
                'tipo'          => $tipoMap[$c['tipo_cliente_id'] ?? 2] ?? 'Particular',
                'total_compras' => 0,
                'activo'        => $c['activo'],
            ];
        }, $raw);

        return view('clientes', compact('clientes'));
    }

    public function create()
    {
        return view('crearcliente');
    }

    public function store(Request $request)
    {
        $data = [
            'rol_id'          => 2,
            'tipo_cliente_id' => $request->tipo == 'taller' ? 1 : 2,
            'nombre'          => $request->nombre,
            'correo'          => $request->correo,
            'telefono'        => $request->telefono,
            'contrasena'      => hash('sha256', $request->password ?? 'macuin123'),
            'activo'          => true,
        ];

        $this->api->post('usu/usuarios', $data);
        return redirect()->route('clientes.index')->with('success', 'Cliente registrado exitosamente');
    }

    public function update(Request $request, $id)
    {
        $data = array_filter([
            'nombre'          => $request->nombre,
            'correo'          => $request->correo,
            'telefono'        => $request->telefono,
            'tipo_cliente_id' => $request->tipo == 'taller' ? 1 : 2,
        ]);

        $this->api->put("usu/usuarios/{$id}", $data);
        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado');
    }

    public function destroy($id)
    {
        $this->api->delete("usu/usuarios/{$id}");
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado');
    }
}

