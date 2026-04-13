@extends('layouts.app')

@section('title', 'Directorio de Clientes')

@section('content')
    <header class="bg-white px-8 py-6 flex items-center justify-between border-b border-gray-200 flex-shrink-0">
        <div>
            <h1 class="text-2xl font-bold">Directorio de Clientes</h1>
            <p class="text-gray-500 text-sm mt-1">Administra talleres, refaccionarias y clientes individuales.</p>
        </div>
        <a href="{{ route('clientes.create') }}" class="bg-sidebar hover:bg-blue-900 text-white px-4 py-2 rounded-lg font-bold flex items-center gap-2 transition-colors">
            <span class="material-symbols-outlined">person_add</span> Añadir Cliente
        </a>
    </header>

    <div class="flex-1 overflow-y-auto p-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">
            <div class="p-4 border-b border-gray-200 flex gap-3">
                <div class="relative w-full max-w-sm">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">search</span>
                    <input type="text" id="searchClient" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary" placeholder="Buscar por nombre o correo...">
                </div>
                <select id="filterTipo" class="border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                    <option value="todos">Todos los Tipos</option>
                    <option value="taller">Taller Mecánico</option>
                    <option value="particular">Particular</option>
                </select>
            </div>
            
            <table class="w-full text-left border-collapse" id="clientTable">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="px-6 py-4">CLIENTE / EMPRESA</th>
                        <th class="px-6 py-4">CONTACTO</th>
                        <th class="px-6 py-4">TIPO</th>
                        <th class="px-6 py-4 text-center">TOTAL COMPRAS</th>
                        <th class="px-6 py-4 text-center">ACCIONES</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    {{-- Iteración dinámica de clientes enviados desde el Controlador --}}
                    @forelse($clientes ?? [] as $c)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-bold">
                            {{ $c['nombre'] ?? 'Sin Nombre' }}
                            <div class="text-xs text-gray-500 font-normal">ID: CLI-{{ $c['id_cliente'] ?? $loop->iteration }}</div>
                        </td>
                        <td class="px-6 py-4">
                            {{ $c['correo'] ?? 'Sin correo' }}
                            <div class="text-xs text-gray-500">{{ $c['telefono'] ?? 'Sin teléfono' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if(isset($c['tipo']) && strtolower($c['tipo']) == 'taller')
                                <span class="bg-gray-200 text-gray-800 px-2 py-1 rounded text-xs font-bold uppercase">Taller</span>
                            @else
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold uppercase">{{ $c['tipo'] ?? 'Particular' }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center font-bold">
                            ${{ number_format($c['total_compras'] ?? 0, 2) }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{-- Se asume la existencia de una ruta de edición pasando el ID --}}
                            <a href="{{ route('clientes.edit', $c['id_cliente'] ?? 1) }}" class="text-sidebar hover:text-primary font-medium transition-colors">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-10 text-center text-gray-400 italic">No hay clientes registrados actualmente.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

{{-- Inyección de scripts específicos de esta vista en el Layout base --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchClient = document.getElementById('searchClient');
        const filterTipo = document.getElementById('filterTipo');
        const clientRows = document.querySelectorAll('#clientTable tbody tr');

        function filterClients() {
            const searchTerm = searchClient.value.toLowerCase();
            const typeTerm = filterTipo.value.toLowerCase();

            clientRows.forEach(row => {
                // Validación para ignorar la fila de "No hay clientes"
                if(row.querySelector('td[colspan]')) return;

                const textContent = row.textContent.toLowerCase();
                const typeCell = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                
                const matchesSearch = textContent.includes(searchTerm);
                const matchesType = typeTerm === 'todos' || typeCell.includes(typeTerm);

                if (matchesSearch && matchesType) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        searchClient.addEventListener('input', filterClients);
        filterTipo.addEventListener('change', filterClients);
    });
</script>
@endpush