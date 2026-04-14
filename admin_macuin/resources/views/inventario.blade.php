@extends('layouts.app')

@section('title', 'Inventario')

@section('content')
<div class="max-w-[1200px] mx-auto w-full flex flex-col gap-6 p-6 md:p-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-black">Inventario de Productos</h2>
            <p class="text-gray-500">Gestiona el stock y precios de tus refacciones.</p>
        </div>
        <button onclick="window.location.href='{{ route('inventario.create') }}'" class="bg-primary hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-xl shadow-lg flex items-center gap-2 transition-all">
            <span class="material-symbols-outlined">add_box</span> NUEVO PRODUCTO
        </button>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex flex-col md:flex-row gap-4">
        <div class="flex-1 relative">
            <span class="material-symbols-outlined absolute left-3 top-2.5 text-gray-400">search</span>
            <input type="text" id="searchInput" placeholder="Buscar por nombre o SKU..." class="w-full pl-10 rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
        </div>
        <select id="filterCategoria" class="rounded-lg border-gray-300 focus:ring-primary text-sm">
            <option value="todas">Todas las categorías</option>
            <option value="1">Motor / Lubricantes</option>
            <option value="2">Frenos</option>
            <option value="3">Suspensión</option>
            <option value="4">Transmisión / Clutch</option>
            <option value="5">Eléctrico y Enfriamiento</option>
        </select>
        
        <div class="flex gap-2 min-w-max border-l border-gray-200 pl-4 ml-auto">
            <button onclick="exportarVisible('inventario', 'excel')" class="flex items-center gap-1 bg-green-50 text-green-700 px-3 py-2 rounded-lg hover:bg-green-100 transition-colors" title="Exportar a Excel">
                <span class="material-symbols-outlined text-base">table</span> Excel
            </button>
            <button onclick="exportarVisible('inventario', 'word')" class="flex items-center gap-1 bg-blue-50 text-blue-700 px-3 py-2 rounded-lg hover:bg-blue-100 transition-colors" title="Exportar a Word">
                <span class="material-symbols-outlined text-base">description</span> Word
            </button>
            <button onclick="exportarVisible('inventario', 'pdf')" class="flex items-center gap-1 bg-red-50 text-red-700 px-3 py-2 rounded-lg hover:bg-red-100 transition-colors" title="Exportar a PDF">
                <span class="material-symbols-outlined text-base">picture_as_pdf</span> PDF
            </button>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left" id="inventoryTable">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-500 text-xs font-bold uppercase">
                <tr>
                    <th class="px-6 py-4">Producto / SKU</th>
                    <th class="px-6 py-4">Categoría</th>
                    <th class="px-6 py-4">Precio</th>
                    <th class="px-6 py-4">Stock</th>
                    <th class="px-6 py-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($productos as $p)
                @if(!isset($p['activo']) || $p['activo'] == true)
                @php
                    $fecha = isset($p['fecha_hora_registro']) ? substr($p['fecha_hora_registro'], 0, 10) : '2000-01-01';
                @endphp
                <tr data-date="{{ $fecha }}" data-cat="{{ $p['categoria_id'] ?? 'todas' }}" class="hover:bg-gray-50 transition-colors filterbg">
                    <td class="px-6 py-4">
                        <p class="font-bold text-gray-900">{{ $p['nombre'] ?? 'Sin nombre' }}</p>
                        <p class="text-xs text-gray-500">SKU: {{ $p['sku'] ?? 'N/A' }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        @switch($p['categoria_id'] ?? 0)
                            @case(1) Motor / Lubricantes @break
                            @case(2) Frenos @break
                            @case(3) Suspensión @break
                            @case(4) Transmisión / Clutch @break
                            @case(5) Eléctrico y Enfriamiento @break
                            @default General
                        @endswitch
                    </td>
                    <td class="px-6 py-4 font-bold text-sidebar">${{ number_format($p['precio'] ?? 0, 2) }}</td>
                    <td class="px-6 py-4">
                        @if(($p['stock'] ?? 0) > 5)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">{{ $p['stock'] }} unidades</span>
                        @elseif(($p['stock'] ?? 0) > 0)
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">{{ $p['stock'] }} unidades</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Agotado</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <button onclick="window.location.href='{{ route('inventario.edit', $p['id']) }}'" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg" title="Editar">
                                <span class="material-symbols-outlined">edit</span>
                            </button>
                            <form action="{{ route('inventario.destroy', $p['id']) }}" method="POST" class="inline delete-form-inventory" data-name="{{ $p['nombre'] }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete(this)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg" title="Eliminar">
                                    <span class="material-symbols-outlined">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endif
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        <span class="material-symbols-outlined text-4xl mb-2 text-gray-300 block">inventory_2</span>
                        No hay productos en el inventario.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    function filterInventario() {
        const term = document.getElementById('searchInput').value.toLowerCase();
        const cat = document.getElementById('filterCategoria').value;
        
        const rows = document.querySelectorAll('#inventoryTable tbody tr.filterbg'); 
        rows.forEach(row => {
            const textMatch = row.innerText.toLowerCase().includes(term);
            const rCat = row.getAttribute('data-cat');
            const catMatch = (cat === 'todas' || rCat === cat);

            row.style.display = (textMatch && catMatch) ? '' : 'none';
        });
    }

    document.getElementById('searchInput').addEventListener('input', filterInventario);
    document.getElementById('filterCategoria').addEventListener('change', filterInventario);

    function confirmDelete(btn) {
        const form = btn.closest('form');
        const productName = form.getAttribute('data-name');
        
        Swal.fire({
            title: '¿Eliminar producto?',
            html: `¿Estás seguro de quitar <b>${productName}</b> del inventario?<br><span class="text-xs text-gray-500">Esta acción lo ocultará permanentemente de tu tienda.</span>`,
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
@endsection