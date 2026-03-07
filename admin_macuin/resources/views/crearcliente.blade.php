<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <title>MACUIN - Añadir/Editar Cliente</title>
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
            <a href="index.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a href="inventario.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">inventory_2</span> Inventario
            </a>
            <a href="gestiondepedidos.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">shopping_cart</span> Ordenes
            </a>
            <a href="clientes.html" class="flex items-center gap-3 px-3 py-3 rounded-lg bg-primary text-white font-medium">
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

    <main class="flex-1 flex flex-col h-full relative overflow-hidden">
        <header class="bg-white px-6 py-4 flex items-center border-b border-gray-200">
            <button onclick="window.location.href='clientes.html'" class="flex items-center gap-2 text-gray-500 hover:text-sidebar font-medium">
                <span class="material-symbols-outlined">arrow_back</span> Regresar al Directorio
            </button>
        </header>

        <div class="flex-1 overflow-y-auto p-6 pb-24">
            <div class="max-w-4xl mx-auto flex flex-col gap-6">
                <div>
                    <h2 class="text-3xl font-black">Registrar / Editar Cliente</h2>
                    <p class="text-gray-500 mt-1">Ingresa o modifica los datos de contacto y facturación.</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-primary">person</span> Datos del Cliente</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="text-sm font-medium text-gray-700">Nombre Completo / Razón Social</label>
                            <input type="text" placeholder="Ej. Taller Mecánico Los Hermanos" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Correo Electrónico</label>
                            <input type="email" placeholder="correo@ejemplo.com" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Teléfono</label>
                            <input type="tel" placeholder="+52 555 123 4567" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Tipo de Cliente</label>
                            <select class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                <option value="particular">Particular</option>
                                <option value="taller">Taller / Empresa</option>
                                <option value="proveedor">Proveedor</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-sm font-medium text-gray-700">Dirección Completa</label>
                            <textarea rows="3" placeholder="Calle, Número, Colonia, Ciudad, C.P." class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary resize-none"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4">
            <div class="max-w-4xl mx-auto flex justify-end gap-4">
                <button onclick="window.location.href='{{ route('clientes.index') }}'" class="px-6 py-2.5 rounded-lg border border-gray-300 font-semibold hover:bg-gray-50">Cancelar</button>

            </div>
        </div>
    </main>

    <script>
        function guardarCliente() {
            const btn = document.querySelector('.bg-primary');
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> GUARDANDO...';
            setTimeout(() => {
                alert('La información del cliente se ha guardado correctamente.');
                window.location.href = "{{ route('clientes.index') }}";
            }, 800);
        }
    </script>
</body>
</html>