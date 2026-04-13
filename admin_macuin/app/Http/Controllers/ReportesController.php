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

    /**
     * Muestra el panel de reportes
     */
    public function index()
    {
        // En el futuro puedes traer datos reales aquí para tus gráficas Chart.js
        // Ejemplo: $ventas = $this->api->get('ope/facturas')->json();
        
        return view('reportes');
    }
}