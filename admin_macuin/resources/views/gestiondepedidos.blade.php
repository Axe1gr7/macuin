@extends('layouts.app')

@section('title', 'Gestión de Pedidos')

@section('content')
    <div class="flex flex-col h-full overflow-hidden">
        <header class="bg-white px-8 py-6 flex items-center justify-between border-b border-gray-200 flex-shrink-0">
            <div>
                <h1 class="text-2xl font-bold">Gestión de Pedidos</h1>
                <p class="text-gray-500 text-sm mt-1">Ver y gestionar pedidos de autopartes.</p>
            </div>
        </header>

        @if(session('success'))
            <div class="m-8 mb-0 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="m-8 mb-0 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="flex-1 overflow-y-auto p-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">
                
                <div class="p-4 border-b border-gray-200 flex gap-3">
                    <div class="relative w-full max-w-sm">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">search</span>
                        <input type="text" id="searchOrder" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary" placeholder="Buscar por ID o Cliente...">
                    </div>
                    <select id="filterEstado" class="border-gray-300 rounded-lg focus:ring-primary focus:border-primary text-gray-700">
                        <option value="todos">Todos los Estados</option>
                        <option value="procesando">Procesando</option>
                        <option value="enviado">Enviado</option>
                        <option value="entregado">Entregado</option>
                        <option value="cancelado">Cancelado</option>
                    </select>

                    <div class="flex gap-2">
                        <input type="date" id="fechaInicio" class="rounded-lg border-gray-300 focus:ring-primary text-sm text-gray-600" title="Desde">
                        <input type="date" id="fechaFin" class="rounded-lg border-gray-300 focus:ring-primary text-sm text-gray-600" title="Hasta">
                    </div>

                    <div class="flex gap-2 min-w-max border-l border-gray-200 pl-4 ml-auto">
                        <button onclick="exportarVisible('pedidos', 'excel')" class="flex items-center gap-1 bg-green-50 text-green-700 px-3 py-2 rounded-lg hover:bg-green-100 transition-colors" title="Exportar a Excel">
                            <span class="material-symbols-outlined text-base">table</span> Excel
                        </button>
                        <button onclick="exportarVisible('pedidos', 'word')" class="flex items-center gap-1 bg-blue-50 text-blue-700 px-3 py-2 rounded-lg hover:bg-blue-100 transition-colors" title="Exportar a Word">
                            <span class="material-symbols-outlined text-base">description</span> Word
                        </button>
                        <button onclick="exportarVisible('pedidos', 'pdf')" class="flex items-center gap-1 bg-red-50 text-red-700 px-3 py-2 rounded-lg hover:bg-red-100 transition-colors" title="Exportar a PDF">
                            <span class="material-symbols-outlined text-base">picture_as_pdf</span> PDF
                        </button>
                    </div>
                </div>
                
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
                        @forelse($pedidos as $p)
                        @php
                            $fecha = isset($p['fecha_hora_registro']) ? substr($p['fecha_hora_registro'], 0, 10) : '2000-01-01';
                        @endphp
                        <tr data-date="{{ $fecha }}" class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-bold id-cell">#{{ $p['numero_pedido'] ?? 'ORD-'.$p['id'] }}</td>
                            <td class="px-6 py-4 name-cell">{{ $p['nombre_cliente'] ?? 'Unknown' }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ isset($p['fecha_hora_registro']) ? date('M d, Y', strtotime($p['fecha_hora_registro'])) : 'Reciente' }}</td>
                            <td class="px-6 py-4 font-bold text-right">${{ number_format($p['total_pedido'] ?? 0, 2) }}</td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('pedidos.update', $p['id']) }}" method="POST" class="inline-flex gap-2 items-center">
                                    @csrf
                                    @method('PUT')
                                    <select name="estado_id" class="text-xs font-medium rounded-full px-2 py-1 border-0 ring-1 ring-inset {{ $p['estado_id'] == 4 ? 'bg-green-50 text-green-700 ring-green-600/20' : ($p['estado_id'] >= 5 ? 'bg-red-50 text-red-700 ring-red-600/20' : 'bg-yellow-50 text-yellow-800 ring-yellow-600/20') }}">
                                        <option value="2" {{ $p['estado_id'] == 2 ? 'selected' : '' }}>Procesando</option>
                                        <option value="3" {{ $p['estado_id'] == 3 ? 'selected' : '' }}>Enviado</option>
                                        <option value="4" {{ $p['estado_id'] == 4 ? 'selected' : '' }}>Entregado</option>
                                        <option value="5" {{ $p['estado_id'] == 5 ? 'selected' : '' }}>Cancelado</option>
                                    </select>
                                    <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full p-1" title="Guardar Cambio">
                                        <span class="material-symbols-outlined text-[14px]">save</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                <span class="material-symbols-outlined text-4xl mb-2 text-gray-300 block">inbox</span>
                                No hay pedidos registrados en el sistema.
                            </td>
                        </tr>
                        @endforelse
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
        const fechaInicio = document.getElementById('fechaInicio');
        const fechaFin = document.getElementById('fechaFin');
        const orderRows = document.querySelectorAll('#orderTable tbody tr');

        function filterOrders() {
            const searchTerm = searchOrder.value.toLowerCase();
            const statusTerm = filterEstado.value.toLowerCase();
            const fi = fechaInicio.value;
            const ff = fechaFin.value;

            orderRows.forEach(row => {
                if(!row.querySelector('.id-cell')) return;

                const idContent = row.querySelector('.id-cell').textContent.toLowerCase();
                const nameContent = row.querySelector('.name-cell').textContent.toLowerCase();
                

                const selectElement = row.querySelector('select[name="estado_id"]');
                const statusCell = selectElement ? selectElement.options[selectElement.selectedIndex].text.toLowerCase() : '';
                
                const matchesSearch = idContent.includes(searchTerm) || nameContent.includes(searchTerm);
                const matchesStatus = statusTerm === 'todos' || statusCell.includes(statusTerm);

                const rDate = row.getAttribute('data-date');
                let dateMatch = true;
                if (fi && rDate < fi) dateMatch = false;
                if (ff && rDate > ff) dateMatch = false;

                if (matchesSearch && matchesStatus && dateMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        if(searchOrder && filterEstado) {
            searchOrder.addEventListener('input', filterOrders);
            filterEstado.addEventListener('change', filterOrders);
            fechaInicio.addEventListener('change', filterOrders);
            fechaFin.addEventListener('change', filterOrders);
        }
    });
</script>
@endpush