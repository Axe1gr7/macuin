<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>MACUIN - Inventario</title>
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
            <a href="inventario.html" class="flex items-center gap-3 px-3 py-3 rounded-lg bg-primary text-white font-medium">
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
        <div class="p-4 border-t border-white/10 flex items-center gap-3 cursor-pointer" onclick="window.location.href='login.html'">
            <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center font-bold">A</div>
            <div>
                <p class="text-sm font-medium">Admin User</p>
                <p class="text-xs text-blue-300">Cerrar sesión</p>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="bg-white px-6 py-4 flex items-center justify-between border-b border-gray-200 flex-shrink-0">
            <h2 class="text-xl font-bold">Catálogo de Productos</h2>
            <button onclick="window.location.href='{{ route('inventario.create') }}'" class="bg-primary hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-bold flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined">add</span> Nuevo Producto
            </button>
        </header>

        <div class="flex-1 overflow-y-auto p-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6 flex gap-4">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">search</span>
                    <input type="text" id="searchInput" class="w-full h-12 pl-12 pr-4 rounded-xl bg-gray-50 border-gray-200 focus:ring-primary focus:border-primary transition-all" placeholder="Buscar por nombre o SKU...">
                </div>
                <select id="filterCategoria" class="h-12 px-4 rounded-xl bg-gray-50 border-gray-200 focus:ring-primary focus:border-primary text-gray-700">
                    <option value="todas">Todas las categorías</option>
                    <option value="motor">Motor</option>
                    <option value="frenos">Frenos</option>
                    <option value="eléctrico">Eléctrico</option>
                </select>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse" id="productTable">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs text-gray-500 uppercase">
                        <tr>
                            <th class="py-3 px-6">Producto</th>
                            <th class="py-3 px-6">SKU</th>
                            <th class="py-3 px-6">Categoría</th>
                            <th class="py-3 px-6">Precio</th>
                            <th class="py-3 px-6 text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 font-bold">Filtro de Aceite Premium</td>
                            <td class="py-4 px-6 text-gray-500 sku-cell">FIL-3302-B</td>
                            <td class="py-4 px-6"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">Motor</span></td>
                            <td class="py-4 px-6 font-bold">$12.50</td>
                            <td class="py-4 px-6 text-center">
                                <button onclick="window.location.href='editarproduct.html'" class="text-sidebar hover:text-primary font-medium underline">Editar</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 font-bold">Pastillas de Freno Cerámicas</td>
                            <td class="py-4 px-6 text-gray-500 sku-cell">BRK-9921-C</td>
                            <td class="py-4 px-6"><span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold">Frenos</span></td>
                            <td class="py-4 px-6 font-bold">$45.00</td>
                            <td class="py-4 px-6 text-center">
                                <button onclick="window.location.href='editarproduct.html'" class="text-sidebar hover:text-primary font-medium underline">Editar</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 font-bold">Batería 12V 60Ah</td>
                            <td class="py-4 px-6 text-gray-500 sku-cell">BAT-1260-X</td>
                            <td class="py-4 px-6"><span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs font-bold">Eléctrico</span></td>
                            <td class="py-4 px-6 font-bold">$125.00</td>
                            <td class="py-4 px-6 text-center">
                                <button onclick="window.location.href='editarproduct.html'" class="text-sidebar hover:text-primary font-medium underline">Editar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const searchInput = document.getElementById('searchInput');
        const filterCategoria = document.getElementById('filterCategoria');
        const tableRows = document.querySelectorAll('#productTable tbody tr');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const categoryTerm = filterCategoria.value.toLowerCase();

            tableRows.forEach(row => {
                const nameContent = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
                const skuContent = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const categoryCell = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                
                const matchesSearch = nameContent.includes(searchTerm) || skuContent.includes(searchTerm);
                const matchesCategory = categoryTerm === 'todas' || categoryCell.includes(categoryTerm);

                if (matchesSearch && matchesCategory) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterTable);
        filterCategoria.addEventListener('change', filterTable);
    </script>
</body>
</html>