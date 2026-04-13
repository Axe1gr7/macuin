@extends('layouts.app')

@section('title', 'Gestión de Pedidos')

@section('content')
    <div class="flex flex-col h-full overflow-hidden">
        {{-- Cabecera --}}
        <header class="bg-white px-8 py-6 flex items-center justify-between border-b border-gray-200 flex-shrink-0">
            <div>
                <h1 class="text-2xl font-bold">Gestión de Pedidos</h1>
                <p class="text-gray-500 text-sm mt-1">Ver y gestionar pedidos de autopartes.</p>
            </div>
        </header>

        {{-- Contenedor Principal --}}
        <div class="flex-1 overflow-y-auto p-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">
                
                {{-- Barra de Herramientas: Búsqueda y Filtros --}}
                <div class="p-4 border-b border-gray-200 flex gap-3">
                    <div class="relative w-full max-w-sm">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">search</span>
                        <input type="text" id="searchOrder" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary" placeholder="Buscar por ID o Cliente...">
                    </div>
                    <select id="filterEstado" class="border-gray-300 rounded-lg focus:ring-primary focus:border-primary text-gray-700">
                        <option value="todos">Todos los Estados</option>
                        <option value="procesando">Procesando</option>
                        <option value="enviado">Enviado</option>
                        <option value="pendiente">Pendiente</option>
                    </select>
                </div>
                
                {{-- Tabla de Datos --}}
                <table class="w-full text-left border-collapse" id="orderTable">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                        <tr>
                            <th class="px-6 py-4">ID PEDIDO</th>
                            <th class="px-6 py-4">CLIENTE</th>
                            <th class="px-6 py-4">FECHA</th>
                            <th class="px-6 py-4 text-right">TOTAL</th>
                            <th class="px-6 py-4 text-center">ESTADO</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        {{-- Ejemplo estático 1 --}}
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-bold id-cell">#ORD-7829</td>
                            <td class="px-6 py-4 name-cell">Carlos Mendoza</td>
                            <td class="px-6 py-4 text-gray-500">Oct 24, 2024</td>
                            <td class="px-6 py-4 font-bold text-right">$145.00</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Procesando</span>
                            </td>
                        </tr>
                        {{-- Ejemplo estático 2 --}}
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-bold id-cell">#ORD-7828</td>
                            <td class="px-6 py-4 name-cell">Sofia Rodriguez</td>
                            <td class="px-6 py-4 text-gray-500">Oct 24, 2024</td>
                            <td class="px-6 py-4 font-bold text-right">$82.50</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">Enviado</span>
                            </td>
                        </tr>
                        {{-- Ejemplo estático 3 --}}
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-bold id-cell">#ORD-7827</td>
                            <td class="px-6 py-4 name-cell">Javier Hernandez</td>
                            <td class="px-6 py-4 text-gray-500">Oct 23, 2024</td>
                            <td class="px-6 py-4 font-bold text-right">$210.00</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Pendiente</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchOrder = document.getElementById('searchOrder');
        const filterEstado = document.getElementById('filterEstado');
        const orderRows = document.querySelectorAll('#orderTable tbody tr');

        function filterOrders() {
            const searchTerm = searchOrder.value.toLowerCase();
            const statusTerm = filterEstado.value.toLowerCase();

            orderRows.forEach(row => {
                const idContent = row.querySelector('.id-cell').textContent.toLowerCase();
                const nameContent = row.querySelector('.name-cell').textContent.toLowerCase();
                const statusCell = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
                
                const matchesSearch = idContent.includes(searchTerm) || nameContent.includes(searchTerm);
                const matchesStatus = statusTerm === 'todos' || statusCell.includes(statusTerm);

                if (matchesSearch && matchesStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        if(searchOrder && filterEstado) {
            searchOrder.addEventListener('input', filterOrders);
            filterEstado.addEventListener('change', filterOrders);
        }
    });
</script>
@endpush