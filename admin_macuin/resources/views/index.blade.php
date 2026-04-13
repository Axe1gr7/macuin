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
                    <p class="text-sm font-medium text-gray-500">Ventas del Mes</p>
                    <p class="text-2xl font-black mt-1">$45,285</p>
                </div>
                <span class="material-symbols-outlined text-primary bg-orange-50 p-2 rounded-lg">payments</span>
            </div>
            <p class="text-xs text-green-600 font-bold mt-4 flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">trending_up</span> +12.5% vs mes anterior
            </p>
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
                        <tr>
                            <td class="px-6 py-4 font-medium">#ORD-7721</td>
                            <td class="px-6 py-4">Juan Pérez</td>
                            <td class="px-6 py-4"><span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">ENTREGADO</span></td>
                            <td class="px-6 py-4 font-bold">$1,250.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="font-bold text-gray-900 mb-4">Stock Crítico</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center bg-red-50 p-3 rounded-lg border border-red-100">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-red-600">warning</span>
                        <div>
                            <p class="font-bold text-sm">Bujía Iridium</p>
                            <p class="text-xs text-gray-500">SKU: SPK-5501</p>
                        </div>
                    </div>
                    <p class="font-black text-red-600">0 uds</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection