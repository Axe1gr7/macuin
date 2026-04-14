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

        $pedidosResponse = $this->api->get('ope/pedidos');
        $pedidosRaw = $pedidosResponse->json() ?? [];
        
        $comprasPorCliente = [];
        foreach ($pedidosRaw as $p) {
            $estado = $p['estado_id'] ?? 1;
            if ($estado != 5) {
                $uid = $p['usuario_id'];
                if (!isset($comprasPorCliente[$uid])) {
                    $comprasPorCliente[$uid] = 0;
                }
                $comprasPorCliente[$uid] += $p['total_pedido'] ?? 0;
            }
        }

        $tipoMap = [1 => 'Taller', 2 => 'Particular', 3 => 'General'];

        $clientes = array_map(function ($c) use ($tipoMap, $comprasPorCliente) {
            $tipo = $tipoMap[$c['tipo_cliente_id'] ?? 2] ?? 'Particular';
            if (isset($c['rol_id']) && $c['rol_id'] == 1) {
                $tipo = 'admin';
            }

            return [
                'id_cliente'          => $c['id'],
                'nombre'              => $c['nombre'],
                'correo'              => $c['correo'],
                'telefono'            => $c['telefono'],
                'tipo'                => $tipo,
                'total_compras'       => $comprasPorCliente[$c['id']] ?? 0,
                'activo'              => $c['activo'] ?? true,
                'fecha_hora_registro' => $c['fecha_hora_registro'] ?? '2000-01-01T00:00:00',
            ];
        }, $raw);

        $clientes = array_filter($clientes, function ($c) {
            return $c['activo'] === true;
        });

        return view('clientes', compact('clientes'));
    }

    public function create(Request $request)
    {
        if ($request->has('editar')) {
            $id = $request->editar;
            $response = $this->api->get("usu/usuarios/{$id}");
            if ($response->successful()) {
                $cliente = $response->json();
                $cliente['id_cliente'] = $cliente['id'];
                
                if (isset($cliente['rol_id']) && $cliente['rol_id'] == 1) {
                    $cliente['tipo'] = 'admin';
                } else {
                    $cliente['tipo'] = (isset($cliente['tipo_cliente_id']) && $cliente['tipo_cliente_id'] == 1) ? 'taller' : 'particular';
                }

                return view('crearcliente', compact('cliente'));
            }
        }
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
        $userCheck = $this->api->get("usu/usuarios/{$id}");
        if ($userCheck->successful()) {
            $userData = $userCheck->json();
            if (isset($userData['rol_id']) && $userData['rol_id'] == 1) {
                 return redirect()->route('clientes.index')->withErrors(['error' => 'Acción denegada: No se puede eliminar a un administrador del sistema.']);
            }
        }

        $response = $this->api->delete("usu/usuarios/{$id}");
        if ($response->successful()) {
            return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente.');
        }
        return redirect()->route('clientes.index')->withErrors(['error' => 'Error al eliminar el cliente de la base de datos local.']);
    }
}

