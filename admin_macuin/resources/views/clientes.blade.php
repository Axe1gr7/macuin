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
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg font-medium">
                {{ session('success') }}
            </div>
        @endif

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
                    <option value="admin">Administrador</option>
                </select>

                <div class="flex gap-2 min-w-max border-l border-gray-200 pl-4 ml-auto">
                    <button onclick="exportarVisible('clientes', 'excel')" class="flex items-center gap-1 bg-green-50 text-green-700 px-3 py-2 rounded-lg hover:bg-green-100 transition-colors" title="Exportar a Excel">
                        <span class="material-symbols-outlined text-base">table</span> Excel
                    </button>
                    <button onclick="exportarVisible('clientes', 'word')" class="flex items-center gap-1 bg-blue-50 text-blue-700 px-3 py-2 rounded-lg hover:bg-blue-100 transition-colors" title="Exportar a Word">
                        <span class="material-symbols-outlined text-base">description</span> Word
                    </button>
                    <button onclick="exportarVisible('clientes', 'pdf')" class="flex items-center gap-1 bg-red-50 text-red-700 px-3 py-2 rounded-lg hover:bg-red-100 transition-colors" title="Exportar a PDF">
                        <span class="material-symbols-outlined text-base">picture_as_pdf</span> PDF
                    </button>
                </div>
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
                    @forelse($clientes ?? [] as $c)
                    @if(!isset($c['activo']) || $c['activo'] == true)
                    @php
                        $fecha = isset($c['fecha_hora_registro']) ? substr($c['fecha_hora_registro'], 0, 10) : '2000-01-01';
                    @endphp
                    <tr data-date="{{ $fecha }}" class="hover:bg-gray-50 border-b filterbgclient">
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
                            @elseif(isset($c['tipo']) && strtolower($c['tipo']) == 'admin')
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs font-bold uppercase">Administrador</span>
                            @else
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold uppercase">{{ $c['tipo'] ?? 'Particular' }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center font-bold">
                            ${{ number_format($c['total_compras'] ?? 0, 2) }}
                        </td>
                        <td class="px-6 py-4 text-center flex justify-center gap-2">
                            <a href="{{ route('clientes.create') }}?editar={{ $c['id_cliente'] ?? $c['id'] }}" class="text-sidebar hover:text-primary font-medium transition-colors" title="Editar">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            @if(strtolower($c['tipo'] ?? '') !== 'admin')
                            <form method="POST" action="{{ route('clientes.destroy', $c['id_cliente'] ?? $c['id']) }}" class="delete-form-client" data-name="{{ $c['nombre'] }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete(this)" class="text-red-500 hover:text-red-700" title="Eliminar">
                                    <span class="material-symbols-outlined">delete</span>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endif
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchClient = document.getElementById('searchClient');
        const filterTipo = document.getElementById('filterTipo');
        const clientRows = document.querySelectorAll('#clientTable tbody tr.filterbgclient');

        function filterClients() {
            const searchTerm = searchClient.value.toLowerCase();
            const typeTerm = filterTipo.value.toLowerCase();

            clientRows.forEach(row => {
                const textContent = row.innerText.toLowerCase();
                
                let matchesType = false;
                if (typeTerm === 'todos') {
                    matchesType = true;
                } else {
                    matchesType = textContent.includes(typeTerm);
                }

                if (textContent.includes(searchTerm) && matchesType) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        searchClient.addEventListener('input', filterClients);
        filterTipo.addEventListener('change', filterClients);
    });

    function confirmDelete(btn) {
        const form = btn.closest('form');
        const clientName = form.getAttribute('data-name');
        
        Swal.fire({
            title: '¿Eliminar cliente?',
            html: `¿Estás seguro de quitar a <b>${clientName}</b> de tu lista de clientes?<br><span class="text-xs text-gray-500">Esta acción no afectará el historial de sus pedidos generados.</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
@endpush