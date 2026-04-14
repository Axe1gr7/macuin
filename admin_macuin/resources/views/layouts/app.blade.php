<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>MACUIN - @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: "#F97316", sidebar: "#1E3A8A", bglight: "#f3f4f6" }, fontFamily: { display: ["Inter", "sans-serif"] } } } }
    </script>
    @stack('styles')
</head>
<body class="bg-bglight font-display text-gray-900 h-screen flex overflow-hidden">

    <aside class="w-64 bg-sidebar text-white flex flex-col h-full flex-shrink-0">
        <div class="p-5 flex items-center gap-3 border-b border-white/10">
            <div class="bg-white/10 p-2 rounded-lg">
                <span class="material-symbols-outlined text-primary text-2xl">settings</span>
            </div>
            <div>
                <h1 class="text-lg font-bold">MACUIN</h1>
                <p class="text-[10px] text-white/50 tracking-widest uppercase font-black">Panel de Control</p>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-white/10 text-primary' : 'hover:bg-white/5 text-white/70' }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="{{ route('inventario.index') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all {{ request()->routeIs('inventario.*') ? 'bg-white/10 text-primary' : 'hover:bg-white/5 text-white/70' }}">
                <span class="material-symbols-outlined">inventory_2</span>
                <span class="font-medium">Inventario</span>
            </a>
            <a href="{{ route('clientes.index') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all {{ request()->routeIs('clientes.*') ? 'bg-white/10 text-primary' : 'hover:bg-white/5 text-white/70' }}">
                <span class="material-symbols-outlined">group</span>
                <span class="font-medium">Clientes</span>
            </a>
            <a href="{{ route('pedidos.index') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all {{ request()->routeIs('pedidos.*') ? 'bg-white/10 text-primary' : 'hover:bg-white/5 text-white/70' }}">
                <span class="material-symbols-outlined">orders</span>
                <span class="font-medium">Pedidos</span>
            </a>
            <a href="{{ route('reportes.index') }}" class="flex items-center gap-3 p-3 rounded-xl transition-all {{ request()->routeIs('reportes.*') ? 'bg-white/10 text-primary' : 'hover:bg-white/5 text-white/70' }}">
                <span class="material-symbols-outlined">analytics</span>
                <span class="font-medium">Reportes</span>
            </a>
        </nav>
        <div class="p-4 border-t border-white/10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center gap-3 p-3 text-red-400 hover:bg-red-500/10 rounded-xl transition-all">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="font-medium">Cerrar Sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto w-full">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>