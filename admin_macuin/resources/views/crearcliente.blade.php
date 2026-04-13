@extends('layouts.app')

@section('title', isset($cliente) ? 'Editar Cliente' : 'Añadir Cliente')

@section('content')
    <div class="flex flex-col h-full relative overflow-hidden">
        {{-- Cabecera / Botón Regresar --}}
        <header class="bg-white px-6 py-4 flex items-center border-b border-gray-200 flex-shrink-0">
            <a href="{{ route('clientes.index') }}" class="flex items-center gap-2 text-gray-500 hover:text-sidebar font-medium transition-colors">
                <span class="material-symbols-outlined">arrow_back</span> Regresar al Directorio
            </a>
        </header>

        {{-- Formulario --}}
        <div class="flex-1 overflow-y-auto p-6 pb-24">
            <div class="max-w-4xl mx-auto flex flex-col gap-6">
                <div>
                    <h2 class="text-3xl font-black">{{ isset($cliente) ? 'Editar Cliente' : 'Registrar Nuevo Cliente' }}</h2>
                    <p class="text-gray-500 mt-1">Ingresa o modifica los datos de contacto y facturación del cliente.</p>
                </div>

                {{-- El action cambiará dependiendo si estamos creando o actualizando --}}
                <form action="{{ isset($cliente) ? route('clientes.update', $cliente['id_cliente'] ?? $cliente['id']) : route('clientes.store') }}" method="POST" id="clienteForm">
                    @csrf
                    @if(isset($cliente))
                        @method('PUT')
                    @endif

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">person</span> Datos del Cliente
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Nombre Completo / Razón Social <span class="text-red-500">*</span></label>
                                <input type="text" name="nombre" value="{{ old('nombre', $cliente['nombre'] ?? '') }}" required placeholder="Ej. Taller Mecánico Los Hermanos" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                @error('nombre') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">Correo Electrónico <span class="text-red-500">*</span></label>
                                <input type="email" name="correo" value="{{ old('correo', $cliente['correo'] ?? '') }}" required placeholder="correo@ejemplo.com" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                @error('correo') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">Teléfono <span class="text-red-500">*</span></label>
                                <input type="tel" name="telefono" value="{{ old('telefono', $cliente['telefono'] ?? '') }}" required placeholder="+52 555 123 4567" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                @error('telefono') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-700">Tipo de Cliente</label>
                                <select name="tipo" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                    <option value="particular" {{ (old('tipo', $cliente['tipo'] ?? '') == 'particular') ? 'selected' : '' }}>Particular</option>
                                    <option value="taller" {{ (old('tipo', $cliente['tipo'] ?? '') == 'taller') ? 'selected' : '' }}>Taller / Empresa</option>
                                    <option value="proveedor" {{ (old('tipo', $cliente['tipo'] ?? '') == 'proveedor') ? 'selected' : '' }}>Proveedor</option>
                                </select>
                                @error('tipo') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Dirección Completa</label>
                                <textarea name="direccion" rows="3" placeholder="Calle, Número, Colonia, Ciudad, C.P." class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary resize-none">{{ old('direccion', $cliente['direccion'] ?? '') }}</textarea>
                                @error('direccion') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Barra de Acciones Fija --}}
        <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 z-10">
            <div class="max-w-4xl mx-auto flex justify-end gap-4">
                <a href="{{ route('clientes.index') }}" class="px-6 py-2.5 rounded-lg border border-gray-300 font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancelar
                </a>
                {{-- Botón de Enviar vinculado al ID del form --}}
                <button type="submit" form="clienteForm" id="btnGuardar" class="px-6 py-2.5 rounded-lg bg-primary text-white font-bold hover:bg-orange-600 flex items-center gap-2 shadow-lg transition-all">
                    <span class="material-symbols-outlined">save</span> 
                    {{ isset($cliente) ? 'GUARDAR CAMBIOS' : 'CREAR CLIENTE' }}
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('clienteForm');
        const btn = document.getElementById('btnGuardar');

        form.addEventListener('submit', function() {
            // Efecto visual de carga al enviar a la API
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> PROCESANDO...';
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            // Nota: No deshabilitamos el botón (btn.disabled = true) inmediatamente 
            // para que el navegador sí envíe el request POST.
        });
    });
</script>
@endpush