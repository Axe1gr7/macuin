<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <title>MACUIN - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: "#F97316", sidebar: "#1E3A8A", bglight: "#f3f4f6" }, fontFamily: { display: ["Inter", "sans-serif"] } } } }
    </script>
</head>
<body class="bg-bglight font-display text-gray-900 h-screen flex overflow-hidden">

    <aside class="w-64 bg-sidebar text-white flex flex-col h-full flex-shrink-0">
        <div class="p-5 flex items-center gap-3 border-b border-white/10">
            <div class="bg-white/10 p-2 rounded-lg">
                <span class="material-symbols-outlined text-primary text-2xl">settings</span>
            </div>
            <div>
                <h1 class="text-lg font-bold">MACUIN</h1>
                <p class="text-blue-200 text-xs">Admin Panel</p>
            </div>
        </div>
        <nav class="flex-1 p-4 flex flex-col gap-2">
            <a href="index.html" class="flex items-center gap-3 px-3 py-3 rounded-lg bg-primary text-white font-medium">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a href="inventario.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">inventory_2</span> Inventario
            </a>
            <a href="gestiondepedidos.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">shopping_cart</span> Ordenes
            </a>
            <a href="clientes.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">group</span> Clientes
            </a>
            <a href="reportes.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">bar_chart</span> Reportes
            </a>
        </nav>
        <div class="p-4 border-t border-white/10 flex items-center gap-3 cursor-pointer hover:bg-white/5 transition-colors" onclick="window.location.href='login.html'">
            <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center font-bold text-white">A</div>
            <div>
                <p class="text-sm font-medium text-white">Admin User</p>
                <p class="text-xs text-blue-300">Cerrar sesión</p>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-y-auto">
        <header class="bg-white px-8 py-6 flex items-center justify-between border-b border-gray-200 flex-shrink-0">
            <div>
                <h1 class="text-2xl font-bold">Bienvenido de nuevo, Admin</h1>
                <p class="text-gray-500 text-sm mt-1">Aquí tienes un resumen de la actividad de hoy.</p>
            </div>
            <div class="flex gap-3">
                <button onclick="window.location.href='crearproducto.html'" class="bg-primary hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-bold text-sm shadow-sm transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">add</span> Alta Rápida
                </button>
            </div>
        </header>

        <div class="p-8 flex flex-col gap-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm border-l-4 border-l-blue-500">
                    <p class="text-gray-500 text-sm font-semibold">Órdenes Pendientes</p>
                    <p class="text-3xl font-black mt-2">12</p>
                </div>
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm border-l-4 border-l-green-500">
                    <p class="text-gray-500 text-sm font-semibold">Ventas Hoy</p>
                    <p class="text-3xl font-black mt-2">$1,240.00</p>
                </div>
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm border-l-4 border-l-red-500">
                    <p class="text-gray-500 text-sm font-semibold">Stock Crítico</p>
                    <p class="text-3xl font-black mt-2 text-red-600">4 <span class="text-sm font-normal text-gray-500">ítems</span></p>
                </div>
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm border-l-4 border-l-primary">
                    <p class="text-gray-500 text-sm font-semibold">Visitas a Tienda</p>
                    <p class="text-3xl font-black mt-2">342</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-sidebar">history</span> Órdenes Recientes</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                            <div>
                                <p class="font-bold">#ORD-7830 - Taller Automotriz Ruiz</p>
                                <p class="text-xs text-gray-500">Hace 10 minutos</p>
                            </div>
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">Por revisar</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                            <div>
                                <p class="font-bold">#ORD-7829 - Carlos Mendoza</p>
                                <p class="text-xs text-gray-500">Hace 45 minutos</p>
                            </div>
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">Procesando</span>
                        </div>
                    </div>
                    <button onclick="window.location.href='gestiondepedidos.html'" class="w-full mt-4 text-sm font-bold text-sidebar hover:text-primary">Ver todas las órdenes</button>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2 text-red-600"><span class="material-symbols-outlined">warning</span> Alertas de Inventario</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center bg-red-50 p-3 rounded-lg border border-red-100">
                            <div class="flex items-center gap-3">
                                <div class="bg-white p-2 rounded shadow-sm"><span class="material-symbols-outlined text-gray-400">build</span></div>
                                <div>
                                    <p class="font-bold text-sm">Bujía Iridium Power (Denso)</p>
                                    <p class="text-xs text-gray-500">SKU: SPK-5501-I</p>
                                </div>
                            </div>
                            <p class="font-black text-red-600">0 uds</p>
                        </div>
                        <div class="flex justify-between items-center bg-orange-50 p-3 rounded-lg border border-orange-100">
                            <div class="flex items-center gap-3">
                                <div class="bg-white p-2 rounded shadow-sm"><span class="material-symbols-outlined text-gray-400">battery_charging_full</span></div>
                                <div>
                                    <p class="font-bold text-sm">Batería 12V 60Ah (ACDelco)</p>
                                    <p class="text-xs text-gray-500">SKU: BAT-1260-X</p>
                                </div>
                            </div>
                            <p class="font-black text-primary">2 uds</p>
                        </div>
                    </div>
                    <button onclick="window.location.href='{{ route('inventario.index') }}'" ...>Ir al inventario</button>
                </div>
            </div>
        </div>
    </main>
</body>
</html>