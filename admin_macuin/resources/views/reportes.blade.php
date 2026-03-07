<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <title>MACUIN - Reportes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <a href="clientes.html" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white/10 text-blue-100 font-medium transition-colors">
                <span class="material-symbols-outlined">group</span> Clientes
            </a>
            <a href="reportes.html" class="flex items-center gap-3 px-3 py-3 rounded-lg bg-primary text-white font-medium">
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

    <main class="flex-1 flex flex-col h-full overflow-y-auto p-6 md:p-10">
        <div class="max-w-[1200px] mx-auto w-full flex flex-col gap-8">
            <div>
                <h2 class="text-3xl font-black">Generador de Reportes</h2>
                <p class="text-gray-500 mt-1">Configure los parámetros para obtener métricas detalladas.</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="text-sm font-semibold">Tipo de Reporte</label>
                        <select class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary">
                            <option>Ventas Generales</option>
                            <option>Inventario</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Fecha Inicio</label>
                        <input type="date" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary">
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Fecha Fin</label>
                        <input type="date" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-primary">
                    </div>
                    <button id="btnGenerar" onclick="generarReporte()" class="h-10 bg-primary hover:bg-orange-600 text-white font-bold rounded-lg shadow-md flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined">refresh</span> ACTUALIZAR
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Total Ventas</p>
                    <p id="kpiVentas" class="text-3xl font-black mt-1">$124,592</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Pedidos Completados</p>
                    <p id="kpiPedidos" class="text-3xl font-black mt-1">842</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Nuevos Clientes</p>
                    <p id="kpiClientes" class="text-3xl font-black mt-1">156</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold mb-4">Tendencia de Ventas (Últimos 6 meses)</h3>
                <div class="w-full h-80">
                    <canvas id="ventasChart"></canvas>
                </div>
            </div>
        </div>
    </main>

    <script>
        const ctx = document.getElementById('ventasChart').getContext('2d');
        let myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre'],
                datasets: [{
                    label: 'Ingresos ($)',
                    data: [65000, 59000, 80000, 81000, 96000, 124592],
                    borderColor: '#1E3A8A', 
                    backgroundColor: 'rgba(30, 58, 138, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4 
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        function generarReporte() {
            const btn = document.getElementById('btnGenerar');
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> CARGANDO...';
            
            setTimeout(() => {
                document.getElementById('kpiVentas').innerText = '$' + Math.floor(Math.random() * (150000 - 90000) + 90000).toLocaleString();
                document.getElementById('kpiPedidos').innerText = Math.floor(Math.random() * (1000 - 500) + 500);
                document.getElementById('kpiClientes').innerText = Math.floor(Math.random() * (300 - 100) + 100);

                myChart.data.datasets[0].data = Array.from({length: 6}, () => Math.floor(Math.random() * 150000));
                myChart.update();

                btn.innerHTML = '<span class="material-symbols-outlined">refresh</span> ACTUALIZAR';
            }, 1000);
        }
    </script>
</body>
</html>