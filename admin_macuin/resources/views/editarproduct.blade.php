<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <title>MACUIN - Editar Producto</title>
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
            <a href="inventario.html" class="flex items-center gap-3 px-3 py-3 rounded-lg bg-primary text-white font-medium">
                <span class="material-symbols-outlined">inventory_2</span> Inventario
            </a>
            <a href="gestiondepedidos.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">shopping_cart</span> Ordenes
            </a>
            <a href="reportes.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">bar_chart</span> Reportes
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-full relative overflow-hidden">
        <header class="bg-white px-6 py-4 flex items-center border-b border-gray-200">
            <button onclick="window.location.href='inventario.html'" class="flex items-center gap-2 text-gray-500 hover:text-sidebar font-medium">
                <span class="material-symbols-outlined">arrow_back</span> Regresar
            </button>
        </header>

        <div class="flex-1 overflow-y-auto p-6 pb-24">
            <div class="max-w-4xl mx-auto flex flex-col gap-6">
                <div>
                    <h2 class="text-3xl font-black">Editando Producto</h2>
                    <p class="text-gray-500 mt-1">Modifica la información general e inventario.</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-primary">info</span> Información General</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="text-sm font-medium text-gray-700">Nombre del Producto</label>
                            <input type="text" value="Alternador Bosch 12V" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">SKU</label>
                            <input type="text" value="ALT-BOS-12V-882" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Precio ($)</label>
                            <input type="number" value="185.00" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Stock Actual</label>
                            <input type="number" value="24" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Categoría</label>
                            <select class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                                <option>Sistema Eléctrico</option>
                                <option>Motor</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4">
            <div class="max-w-4xl mx-auto flex justify-end gap-4">
                <button onclick="window.location.href='inventario.html'" class="px-6 py-2.5 rounded-lg border border-gray-300 font-semibold hover:bg-gray-50">Cancelar</button>
                <button onclick="saveProduct()" class="px-6 py-2.5 rounded-lg bg-sidebar text-white font-bold hover:bg-blue-900 flex items-center gap-2">
                    <span class="material-symbols-outlined">save</span> GUARDAR CAMBIOS
                </button>
            </div>
        </div>
    </main>

    <script>
        function saveProduct() {
            // Simulamos guardado visualmente
            const btn = document.querySelector('.bg-sidebar');
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> GUARDANDO...';
            setTimeout(() => {
                alert('Producto guardado exitosamente.');
                window.location.href = 'inventario.html';
            }, 800);
        }
    </script>
</body>
</html>