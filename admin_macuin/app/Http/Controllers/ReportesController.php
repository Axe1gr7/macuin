<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class ReportesController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $vResp = $this->api->get('ope/pedidos');
        $pedidos = $vResp->json() ?? [];
        
        $uResp = $this->api->get('usu/usuarios');
        $usuarios = $uResp->json() ?? [];

        $iResp = $this->api->get('inv/inventario');
        $inventario = $iResp->json() ?? [];

        $totalVentas = 0;
        $pedidosCompletos = 0;
        $ventasPorMes = [];
        $pedidosPorMes = [];
        $articulosPorMes = [];

        for ($i = 5; $i >= 0; $i--) {
            $mes = date('Y-m', strtotime("-$i months"));
            $ventasPorMes[$mes] = 0;
            $pedidosPorMes[$mes] = 0;
            $articulosPorMes[$mes] = 0;
        }

        foreach ($pedidos as $p) {
            $estado = $p['estado_id'] ?? 1;
            
            if ($estado != 5) { 
                $totalVentas += floatval($p['total_pedido'] ?? 0);
            }
            
            if ($estado == 4) { 
                $pedidosCompletos++;
            }
            
            if ($estado != 5 && isset($p['fecha_hora_registro'])) {
                $mes = date('Y-m', strtotime($p['fecha_hora_registro']));
                if (isset($ventasPorMes[$mes])) {
                    $ventasPorMes[$mes] += floatval($p['total_pedido'] ?? 0);
                    $pedidosPorMes[$mes] += 1;
                }
            }
        }

        foreach ($inventario as $inv) {
            if (isset($inv['fecha_hora_registro'])) {
                $mes = date('Y-m', strtotime($inv['fecha_hora_registro']));
                if (isset($articulosPorMes[$mes])) {
                    $articulosPorMes[$mes] += 1;
                }
            }
        }

        $mesesNombres = [
            '01'=>'Ene', '02'=>'Feb', '03'=>'Mar', '04'=>'Abr', 
            '05'=>'May', '06'=>'Jun', '07'=>'Jul', '08'=>'Ago', 
            '09'=>'Sep', '10'=>'Oct', '11'=>'Nov', '12'=>'Dic'
        ];

        $labels = [];
        $data = [];
        $dataPedidos = [];
        $dataArticulos = [];
        foreach ($ventasPorMes as $k => $v) {
            $parts = explode('-', $k);
            $labels[] = '"' . $mesesNombres[$parts[1]] . ' ' . $parts[0] . '"';
            $data[] = $v;
            $dataPedidos[] = $pedidosPorMes[$k];
            $dataArticulos[] = $articulosPorMes[$k];
        }
        
        $labelsStr = implode(',', $labels);
        $dataStr = implode(',', $data);
        $dataPedidosStr = implode(',', $dataPedidos);
        $dataArticulosStr = implode(',', $dataArticulos);
        $totalClientes = count($usuarios);

        return view('reportes', compact('totalVentas', 'pedidosCompletos', 'totalClientes', 'labelsStr', 'dataStr', 'dataPedidosStr', 'dataArticulosStr'));
    }

    public function exportarTabla(Request $request, $formato)
    {
        $validFormats = ['excel', 'word', 'pdf'];
        if (!in_array($formato, $validFormats)) {
            return response()->json(['error' => 'Formato no soportado'], 400);
        }

        $payload = $request->json()->all();
        $response = \Illuminate\Support\Facades\Http::withBasicAuth(env('API_USER', 'user_macuin'), env('API_PASS', 'password_macuin'))
                ->withHeaders(['Accept' => '*/*'])
                ->post(rtrim(env('API_URL', 'http://api_fastapi:8001/v1'), '/') . "/rep/exportar/{$formato}", $payload);

        if ($response->successful()) {
            return response($response->body(), 200, [
                'Content-Type' => $response->header('Content-Type'),
                'Content-Disposition' => $response->header('Content-Disposition')
            ]);
        }

        return response()->json(['error' => 'Error al generar reporte en la base de datos'], 500);
    }
}