@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-[1200px] mx-auto w-full flex flex-col gap-8 p-6 md:p-10">
    <div>
        <h2 class="text-3xl font-black text-gray-900">Panel de Control</h2>
        <p class="text-gray-500 mt-1">Bienvenido de nuevo, Admin. Aquí está el resumen de hoy.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500">Ventas Registradas</p>
                    <p class="text-2xl font-black mt-1">${{ number_format($ventasMes, 2) }}</p>
                </div>
                <span class="material-symbols-outlined text-primary bg-orange-50 p-2 rounded-lg">payments</span>
            </div>
            <p class="text-xs text-green-600 font-bold mt-4 flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">trending_up</span> Actualizado en tiempo real
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-4">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">monitoring</span> Tendencia de Pedidos (6 Meses)
            </h3>
            <div class="relative h-64 w-full">
                <canvas id="pedidosChart"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">inventory_2</span> Nuevos Artículos Agregados
            </h3>
            <div class="relative h-64 w-full">
                <canvas id="flujoChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-900">Últimos Pedidos</h3>
                <a href="{{ route('pedidos.index') }}" class="text-xs font-bold text-primary hover:underline">Ver todos</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Cliente</th>
                            <th class="px-6 py-4">Estado</th>
                            <th class="px-6 py-4">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($ultimosPedidos as $p)
                        <tr>
                            <td class="px-6 py-4 font-medium">#{{ $p['numero_pedido'] ?? 'ORD-'.$p['id'] }}</td>
                            <td class="px-6 py-4">{{ $p['cliente_nombre'] ?? 'User '.$p['usuario_id'] }}</td>
                            <td class="px-6 py-4">
                                @if(isset($p['estado_id']) && $p['estado_id'] == 4)
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">ENTREGADO</span>
                                @elseif(isset($p['estado_id']) && $p['estado_id'] >= 5)
                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-[10px] font-bold">CANCELADO</span>
                                @else
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-[10px] font-bold">EN PROCESO</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold">${{ number_format($p['total_pedido'] ?? 0, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-6 py-4 text-center text-gray-400">Sin pedidos recientes</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="font-bold text-gray-900 mb-4">Stock Crítico</h3>
            <div class="space-y-4">
                @forelse($stockCritico as $sc)
                <div class="flex justify-between items-center bg-red-50 p-3 rounded-lg border border-red-100">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <span class="material-symbols-outlined text-red-600 flex-shrink-0">warning</span>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-sm truncate" title="{{ $sc['nombre'] }}">{{ $sc['nombre'] }}</p>
                            <p class="text-xs text-gray-500 truncate">SKU: {{ $sc['sku'] }}</p>
                        </div>
                    </div>
                    <p class="font-black text-red-600 ml-2">{{ $sc['stock'] }} uds</p>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-4">Inventario sano. No hay elementos críticos.</p>
                @endforelse
            </div>
        </div>
    </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const labels = [{!! $labelsStr !!}];
        const dataPedidos = [{{ $dataPedidosStr }}];
        const dataArticulos = [{{ $dataArticulosStr }}];

        const ctx1 = document.getElementById('pedidosChart').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pedidos Completados',
                    data: dataPedidos,
                    borderColor: '#1E3A8A',
                    backgroundColor: 'rgba(30, 58, 138, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#1E3A8A',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });

        const ctx2 = document.getElementById('flujoChart').getContext('2d');
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nuevos Productos Agregados',
                    data: dataArticulos,
                    backgroundColor: '#F97316',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [2, 4], color: 'rgba(0,0,0,0.1)' } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endpush