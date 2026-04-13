@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
    <div class="flex flex-col h-full relative overflow-hidden">
        {{-- Cabecera / Botón Regresar --}}
        <header class="bg-white px-6 py-4 flex items-center border-b border-gray-200 flex-shrink-0">
            <a href="{{ route('inventario.index') }}" class="flex items-center gap-2 text-gray-500 hover:text-sidebar font-medium transition-colors">
                <span class="material-symbols-outlined">arrow_back</span> Regresar al Catálogo
            </a>
        </header>

        {{-- Contenedor del Formulario --}}
        <div class="flex-1 overflow-y-auto p-6 pb-24">
            <div class="max-w-4xl mx-auto flex flex-col gap-6">
                <div>
                    <h2 class="text-3xl font-black">Editando Producto</h2>
                    <p class="text-gray-500 mt-1">Modifica la información general e inventario.</p>
                </div>

                {{-- Formulario apuntando a la ruta de actualización en el Controlador --}}
                <form action="{{ route('inventario.update', $producto['id_producto'] ?? $producto['id']) }}" method="POST" id="editProductoForm">
                    @csrf
                    @method('PUT') {{-- Directiva de Laravel para peticiones de actualización a la API --}}

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">info</span> Información General
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Nombre del Producto <span class="text-red-500">*</span></label>
                                <input type="text" name="nombre" value="{{ old('nombre', $producto['nombre'] ?? '') }}" required class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                @error('nombre') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">SKU <span class="text-red-500">*</span></label>
                                <input type="text" name="sku" value="{{ old('sku', $producto['sku'] ?? '') }}" required class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                @error('sku') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">Precio ($) <span class="text-red-500">*</span></label>
                                <input type="number" step="0.01" name="precio_venta" value="{{ old('precio_venta', $producto['precio_venta'] ?? '') }}" required class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                @error('precio_venta') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">Stock Actual <span class="text-red-500">*</span></label>
                                <input type="number" name="stock" value="{{ old('stock', $producto['stock'] ?? '0') }}" required class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                @error('stock') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">Categoría <span class="text-red-500">*</span></label>
                                <select name="categoria" required class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                    <option value="">Selecciona una categoría...</option>
                                    <option value="Sistema Eléctrico" {{ (old('categoria', $producto['categoria'] ?? '') == 'Sistema Eléctrico') ? 'selected' : '' }}>Sistema Eléctrico</option>
                                    <option value="Motor" {{ (old('categoria', $producto['categoria'] ?? '') == 'Motor') ? 'selected' : '' }}>Motor</option>
                                    <option value="Frenos" {{ (old('categoria', $producto['categoria'] ?? '') == 'Frenos') ? 'selected' : '' }}>Frenos</option>
                                    <option value="Suspensión" {{ (old('categoria', $producto['categoria'] ?? '') == 'Suspensión') ? 'selected' : '' }}>Suspensión</option>
                                </select>
                                @error('categoria') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Barra de Acciones Fija --}}
        <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 z-10">
            <div class="max-w-4xl mx-auto flex justify-end gap-4">
                <a href="{{ route('inventario.index') }}" class="px-6 py-2.5 rounded-lg border border-gray-300 font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancelar
                </a>
                {{-- Botón de Submit conectado al formulario --}}
                <button type="submit" form="editProductoForm" id="btnActualizar" class="px-6 py-2.5 rounded-lg bg-sidebar text-white font-bold hover:bg-blue-900 flex items-center gap-2 shadow-lg transition-all">
                    <span class="material-symbols-outlined">save</span> GUARDAR CAMBIOS
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('editProductoForm');
        const btn = document.getElementById('btnActualizar');

        form.addEventListener('submit', function() {
            // Animación de guardado mientras Laravel envía el PUT a FastAPI
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> GUARDANDO...';
            btn.classList.add('opacity-75', 'cursor-not-allowed');
        });
    });
</script>
@endpush