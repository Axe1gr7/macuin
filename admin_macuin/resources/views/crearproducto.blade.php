@extends('layouts.app')

@section('title', isset($producto) ? 'Editar Producto' : 'Nuevo Producto')

@section('content')
    <div class="flex flex-col h-full relative overflow-hidden">
        {{-- Cabecera / Botón Regresar --}}
        <header class="bg-white px-6 py-4 flex items-center border-b border-gray-200 flex-shrink-0">
            <a href="{{ route('inventario.index') }}" class="flex items-center gap-2 text-gray-500 hover:text-sidebar font-medium transition-colors">
                <span class="material-symbols-outlined">arrow_back</span> Regresar al Catálogo
            </a>
        </header>

        {{-- Formulario --}}
        <div class="flex-1 overflow-y-auto p-6 pb-24">
            <div class="max-w-4xl mx-auto flex flex-col gap-6">
                <div>
                    <h2 class="text-3xl font-black">{{ isset($producto) ? 'Editar Producto' : 'Crear Nuevo Producto' }}</h2>
                    <p class="text-gray-500 mt-1">Ingresa o modifica los detalles del artículo para el catálogo.</p>
                </div>

                {{-- El action cambiará dependiendo si estamos creando o actualizando --}}
                <form action="{{ isset($producto) ? route('inventario.update', $producto['id_producto'] ?? $producto['id']) : route('inventario.store') }}" method="POST" id="productoForm">
                    @csrf
                    @if(isset($producto))
                        @method('PUT')
                    @endif

                    @error('api_error')
                        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center gap-3">
                            <span class="material-symbols-outlined shrink-0 text-red-500">error</span>
                            <div>
                                <p class="font-bold text-sm">Error al guardar el producto</p>
                                <p class="text-xs">{{ is_array($message) ? json_encode($message) : $message }} (¿Es posible que el SKU ya esté registrado en otro producto?)</p>
                            </div>
                        </div>
                    @enderror

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">add_circle</span> Información del Producto
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Nombre del Producto <span class="text-red-500">*</span></label>
                                <input type="text" name="nombre" value="{{ old('nombre', $producto['nombre'] ?? '') }}" required placeholder="Ej. Amortiguador Delantero..." class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                @error('nombre') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">SKU <span class="text-red-500">*</span></label>
                                <input type="text" name="sku" value="{{ old('sku', $producto['sku'] ?? '') }}" required placeholder="Ej. AMORT-DEL-001" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                @error('sku') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">Precio de Venta ($) <span class="text-red-500">*</span></label>
                                <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto['precio'] ?? '') }}" required placeholder="0.00" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                @error('precio') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">Stock Inicial <span class="text-red-500">*</span></label>
                                <input type="number" name="stock" value="{{ old('stock', $producto['stock'] ?? '0') }}" required placeholder="0" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                @error('stock') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">Categoría <span class="text-red-500">*</span></label>
                                <select name="categoria_id" required class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                    <option value="">Selecciona una categoría...</option>
                                    <option value="1" {{ (old('categoria_id', $producto['categoria_id'] ?? '') == '1') ? 'selected' : '' }}>Motor / Lubricantes</option>
                                    <option value="2" {{ (old('categoria_id', $producto['categoria_id'] ?? '') == '2') ? 'selected' : '' }}>Frenos</option>
                                    <option value="3" {{ (old('categoria_id', $producto['categoria_id'] ?? '') == '3') ? 'selected' : '' }}>Suspensión</option>
                                    <option value="4" {{ (old('categoria_id', $producto['categoria_id'] ?? '') == '4') ? 'selected' : '' }}>Transmisión / Clutch</option>
                                    <option value="5" {{ (old('categoria_id', $producto['categoria_id'] ?? '') == '5') ? 'selected' : '' }}>Sistema Eléctrico y Enfriamiento</option>
                                </select>
                                @error('categoria_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <h3 class="text-lg font-bold mb-4 mt-8 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">description</span> Detalles y Medios
                        </h3>
                        
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="text-sm font-medium text-gray-700">URL de la Imagen <span class="text-gray-400 text-xs font-normal">(Opcional pero recomendado)</span></label>
                                <input type="url" name="url_imagen" value="{{ old('url_imagen', $producto['url_imagen'] ?? '') }}" placeholder="https://ejemplo.com/fotografia.jpg" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">Descripción General</label>
                                <textarea name="descripcion" rows="3" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" placeholder="Describe los beneficios y características del producto...">{{ old('descripcion', $producto['descripcion'] ?? '') }}</textarea>
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">Compatibilidad de Vehículos</label>
                                <textarea name="compatibilidad" rows="2" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" placeholder="Ej. Nissan March 2018-2022, Chevrolet Spark...">{{ old('compatibilidad', $producto['compatibilidad'] ?? '') }}</textarea>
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
                {{-- Botón de Enviar vinculado al ID del form --}}
                <button type="submit" form="productoForm" id="btnGuardarProducto" class="px-6 py-2.5 rounded-lg {{ isset($producto) ? 'bg-sidebar hover:bg-blue-900' : 'bg-primary hover:bg-orange-600' }} text-white font-bold flex items-center gap-2 shadow-lg transition-all">
                    <span class="material-symbols-outlined">{{ isset($producto) ? 'save' : 'add' }}</span> 
                    {{ isset($producto) ? 'GUARDAR CAMBIOS' : 'CREAR PRODUCTO' }}
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('productoForm');
        const btn = document.getElementById('btnGuardarProducto');

        form.addEventListener('submit', function() {
            // Efecto visual de carga al enviar a la API
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> PROCESANDO...';
            btn.classList.add('opacity-75', 'cursor-not-allowed');
        });
    });
</script>
@endpush