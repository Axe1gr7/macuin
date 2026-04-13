@extends('layouts.app')

@section('title', 'Reportes')

@section('content')
    {{-- Contenedor Principal --}}
    <div class="flex-1 flex flex-col h-full overflow-y-auto p-6 md:p-10">
        <div class="max-w-[1200px] mx-auto w-full flex flex-col gap-8">
            
            {{-- Encabezado --}}
            <div>
                <h2 class="text-3xl font-black">Generador de Reportes</h2>
                <p class="text-gray-500 mt-1">Configure los parámetros para obtener métricas detalladas.</p>
            </div>

            {{-- Filtros --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="text-sm font-semibold">Tipo de Reporte</label>
                        <select class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                            <option>Ventas Generales</option>
                            <option>Inventario</option>
                        </select>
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

            {{-- Tarjetas de KPIs --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Total Ventas</p>
                    <p id="kpiVentas" class="text-3xl font-black mt-1">$124,592</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Pedidos Completados</p>
                    <p id="kpiPedidos" class="text-3xl font-black mt-1">842</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Nuevos Clientes</p>
                    <p id="kpiClientes" class="text-3xl font-black mt-1">156</p>
                </div>
            </div>

            {{-- Gráfica --}}
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold mb-4">Tendencia de Ventas (Últimos 6 meses)</h3>
                <div class="w-full h-80">
                    <canvas id="ventasChart"></canvas>
                </div>
            </div>
            
        </div>
    </div>

    {{-- Importación de Chart.js y Script de Lógica --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('ventasChart').getContext('2d');
            let myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre'],
                    datasets: [{
                        label: 'Ingresos ($)',
                        data: [65000, 59000, 80000, 81000, 96000, 124592],
                        borderColor: '#1E3A8A', 
                        backgroundColor: 'rgba(30, 58, 138, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4 
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });

            // Asignar la función al entorno global para que el onclick del HTML pueda usarla
            window.generarReporte = function() {
                const btn = document.getElementById('btnGenerar');
                btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> CARGANDO...';
                
                setTimeout(() => {
                    document.getElementById('kpiVentas').innerText = '$' + Math.floor(Math.random() * (150000 - 90000) + 90000).toLocaleString();
                    document.getElementById('kpiPedidos').innerText = Math.floor(Math.random() * (1000 - 500) + 500);
                    document.getElementById('kpiClientes').innerText = Math.floor(Math.random() * (300 - 100) + 100);

                    myChart.data.datasets[0].data = Array.from({length: 6}, () => Math.floor(Math.random() * 150000));
                    myChart.update();

                    btn.innerHTML = '<span class="material-symbols-outlined">refresh</span> ACTUALIZAR';
                }, 1000);
            };
        });
    </script>
@endsection