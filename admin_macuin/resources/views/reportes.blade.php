@extends('layouts.app')

@section('title', 'Reportes')

@section('content')
    <div class="flex-1 flex flex-col h-full overflow-y-auto p-6 md:p-10">
        <div class="max-w-[1200px] mx-auto w-full flex flex-col gap-8">
            
            <div>
                <h2 class="text-3xl font-black">Generador de Reportes</h2>
                <p class="text-gray-500 mt-1">Configure los parámetros para obtener métricas detalladas.</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div class="col-span-3">
                        <p class="text-xs text-gray-400">Los datos se recalculan automáticamente desde el servidor central.</p>
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Fecha Inicio</label>
                        <input type="date" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary">
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Fecha Fin</label>
                        <input type="date" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary">
                    </div>
                    <button id="btnGenerar" onclick="generarReporte()" class="h-10 bg-primary hover:bg-orange-600 text-white font-bold rounded-lg shadow-md flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined">refresh</span> ACTUALIZAR
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Total Ventas</p>
                    <p id="kpiVentas" class="text-3xl font-black mt-1">${{ number_format($totalVentas, 2) }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Pedidos Completados</p>
                    <p id="kpiPedidos" class="text-3xl font-black mt-1">{{ $pedidosCompletos }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Total Clientes</p>
                    <p id="kpiClientes" class="text-3xl font-black mt-1">{{ $totalClientes }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h3 class="text-lg font-bold mb-4">Pedidos Realizados (Últimos 6 meses)</h3>
                    <div class="w-full h-72">
                        <canvas id="pedidosChart"></canvas>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h3 class="text-lg font-bold mb-4">Flujo de Nuevos Artículos Creados</h3>
                    <div class="w-full h-72">
                        <canvas id="articulosChart"></canvas>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let dataPedidos = [{!! $dataPedidosStr !!}];
        let dataArticulos = [{!! $dataArticulosStr !!}];

        document.addEventListener('DOMContentLoaded', function() {

            const commonOptions = { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [2, 4] } },
                    x: { grid: { display: false } }
                }
            };


            const ctx1 = document.getElementById('pedidosChart').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: [{!! $labelsStr !!}],
                    datasets: [{
                        label: 'Pedidos',
                        data: dataPedidos,
                        borderColor: '#ea580c',
                        backgroundColor: 'rgba(234, 88, 12, 0.1)',
                        borderWidth: 4, fill: true, tension: 0.4,
                        pointBackgroundColor: '#ea580c', pointBorderColor: '#fff', pointRadius: 5
                    }]
                },
                options: commonOptions
            });


            const ctx2 = document.getElementById('articulosChart').getContext('2d');
            new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: [{!! $labelsStr !!}],
                    datasets: [{
                        label: 'Artículos Nuevos',
                        data: dataArticulos,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.7)',
                        borderWidth: 1, borderRadius: 5
                    }]
                },
                options: commonOptions
            });


            window.generarReporte = function() {
                const btn = document.getElementById('btnGenerar');
                btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> RECALCULANDO...';
                window.location.reload();
            };
        });
    </script>
@endsection