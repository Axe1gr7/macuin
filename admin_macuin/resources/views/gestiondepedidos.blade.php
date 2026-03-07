<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <title>MACUIN - Gestión de Pedidos</title>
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
            <a href="gestiondepedidos.html" class="flex items-center gap-3 px-3 py-3 rounded-lg bg-primary text-white font-medium">
                <span class="material-symbols-outlined">shopping_cart</span> Ordenes
            </a>
            <a href="clientes.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">group</span> Clientes
            </a>
            <a href="reportes.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">bar_chart</span> Reportes
            </a>
        </nav>
        <div class="p-4 border-t border-white/10 flex items-center gap-3 cursor-pointer" onclick="window.location.href='login.html'">
            <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center font-bold">A</div>
            <div>
                <p class="text-sm font-medium">Admin User</p>
                <p class="text-xs text-blue-300">Cerrar sesión</p>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="bg-white px-8 py-6 flex items-center justify-between border-b border-gray-200 flex-shrink-0">
            <div>
                <h1 class="text-2xl font-bold">Gestión de Pedidos</h1>
                <p class="text-gray-500 text-sm mt-1">Ver y gestionar pedidos de autopartes.</p>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">
                <div class="p-4 border-b border-gray-200 flex gap-3">
                    <div class="relative w-full max-w-sm">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">search</span>
                        <input type="text" id="searchOrder" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary" placeholder="Buscar por ID o Cliente...">
                    </div>
                    <select id="filterEstado" class="border-gray-300 rounded-lg focus:ring-primary focus:border-primary text-gray-700">
                        <option value="todos">Todos los Estados</option>
                        <option value="procesando">Procesando</option>
                        <option value="enviado">Enviado</option>
                        <option value="pendiente">Pendiente</option>
                    </select>
                </div>
                
                <table class="w-full text-left border-collapse" id="orderTable">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                        <tr>
                            <th class="px-6 py-4">ID PEDIDO</th>
                            <th class="px-6 py-4">CLIENTE</th>
                            <th class="px-6 py-4">FECHA</th>
                            <th class="px-6 py-4 text-right">TOTAL</th>
                            <th class="px-6 py-4 text-center">ESTADO</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-bold id-cell">#ORD-7829</td>
                            <td class="px-6 py-4 name-cell">Carlos Mendoza</td>
                            <td class="px-6 py-4 text-gray-500">Oct 24, 2024</td>
                            <td class="px-6 py-4 font-bold text-right">$145.00</td>
                            <td class="px-6 py-4 text-center"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Procesando</span></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-bold id-cell">#ORD-7828</td>
                            <td class="px-6 py-4 name-cell">Sofia Rodriguez</td>
                            <td class="px-6 py-4 text-gray-500">Oct 24, 2024</td>
                            <td class="px-6 py-4 font-bold text-right">$82.50</td>
                            <td class="px-6 py-4 text-center"><span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">Enviado</span></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-bold id-cell">#ORD-7827</td>
                            <td class="px-6 py-4 name-cell">Javier Hernandez</td>
                            <td class="px-6 py-4 text-gray-500">Oct 23, 2024</td>
                            <td class="px-6 py-4 font-bold text-right">$210.00</td>
                            <td class="px-6 py-4 text-center"><span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Pendiente</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const searchOrder = document.getElementById('searchOrder');
        const filterEstado = document.getElementById('filterEstado');
        const orderRows = document.querySelectorAll('#orderTable tbody tr');

        function filterOrders() {
            const searchTerm = searchOrder.value.toLowerCase();
            const statusTerm = filterEstado.value.toLowerCase();

            orderRows.forEach(row => {
                const idContent = row.querySelector('.id-cell').textContent.toLowerCase();
                const nameContent = row.querySelector('.name-cell').textContent.toLowerCase();
                const statusCell = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
                
                const matchesSearch = idContent.includes(searchTerm) || nameContent.includes(searchTerm);
                const matchesStatus = statusTerm === 'todos' || statusCell.includes(statusTerm);

                if (matchesSearch && matchesStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        searchOrder.addEventListener('input', filterOrders);
        filterEstado.addEventListener('change', filterOrders);
    </script>
</body>
</html>