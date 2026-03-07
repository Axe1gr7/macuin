<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <title>MACUIN - Clientes</title>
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

    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="bg-white px-8 py-6 flex items-center justify-between border-b border-gray-200 flex-shrink-0">
            <div>
                <h1 class="text-2xl font-bold">Directorio de Clientes</h1>
                <p class="text-gray-500 text-sm mt-1">Administra talleres, refaccionarias y clientes individuales.</p>
            </div>
            <button onclick="window.location.href='crearcliente.html'" class="bg-sidebar hover:bg-blue-900 text-white px-4 py-2 rounded-lg font-bold flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined">person_add</span> Añadir Cliente
            </button>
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
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-bold">
                                Taller Automotriz Ruiz
                                <div class="text-xs text-gray-500 font-normal">ID: CLI-104</div>
                            </td>
                            <td class="px-6 py-4">
                                jorge.ruiz@email.com
                                <div class="text-xs text-gray-500">+52 555 123 4567</div>
                            </td>
                            <td class="px-6 py-4"><span class="bg-gray-200 text-gray-800 px-2 py-1 rounded text-xs font-bold uppercase">Taller</span></td>
                            <td class="px-6 py-4 text-center font-bold">$4,520.00</td>
                            <td class="px-6 py-4 text-center">
                            <button onclick="window.location.href='{{ route('clientes.create') }}'" ...>AÑADIR CLIENTE</button>
                        </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-bold">
                                Carlos Mendoza
                                <div class="text-xs text-gray-500 font-normal">ID: CLI-309</div>
                            </td>
                            <td class="px-6 py-4">
                                carlos.m@example.com
                                <div class="text-xs text-gray-500">+52 81 9876 5432</div>
                            </td>
                            <td class="px-6 py-4"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold uppercase">Particular</span></td>
                            <td class="px-6 py-4 text-center font-bold">$145.00</td>
                            <td class="px-6 py-4 text-center">
                                
                                <button onclick="window.location.href='{{ route('clientes.create') }}'" ...><span class="material-symbols-outlined">edit</span></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const searchClient = document.getElementById('searchClient');
        const filterTipo = document.getElementById('filterTipo');
        const clientRows = document.querySelectorAll('#clientTable tbody tr');

        function filterClients() {
            const searchTerm = searchClient.value.toLowerCase();
            const typeTerm = filterTipo.value.toLowerCase();

            clientRows.forEach(row => {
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
    </script>
</body>
</html>