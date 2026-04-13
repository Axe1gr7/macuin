<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>MACUIN - Iniciar Sesión</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: { primary: "#F97316", sidebar: "#1E3A8A", background: "#f3f4f6" },
                    fontFamily: { display: ["Inter", "sans-serif"] }
                }
            }
        }
    </script>
</head>
<body class="font-display bg-background min-h-screen flex flex-col items-center justify-center p-4">
    <main class="w-full max-w-[480px]">
        <div class="bg-white rounded-xl shadow-xl border border-gray-100 p-8 sm:p-10 flex flex-col gap-6">
            
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-12 h-12 bg-sidebar rounded-lg flex items-center justify-center shadow-lg">
                    <span class="material-symbols-outlined text-white text-3xl">settings</span>
                </div>
                <div>
                    <h1 class="text-sidebar text-3xl font-black">MACUIN</h1>
                    <p class="text-gray-500 text-sm mt-1">Portal de Administración</p>
                </div>
            </div>
            
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif
            
            {{-- CORRECCIÓN AQUÍ: Cambiado route('login') por route('login.post') --}}
            <form method="POST" action="{{ route('login.post') }}" class="flex flex-col gap-5">
                @csrf

                <div class="flex flex-col gap-2">
                    <label for="email" class="text-sm font-medium">Correo Corporativo</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">mail</span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full h-12 pl-11 pr-4 rounded-lg border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="admin@macuin.com">
                    </div>
                    @error('email')
                        <span class="text-red-500 text-xs font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="password" class="text-sm font-medium">Contraseña</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">lock</span>
                        <input type="password" id="password" name="password" required autocomplete="current-password" class="w-full h-12 pl-11 pr-4 rounded-lg border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }} focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="••••••••">
                    </div>
                    @error('password')
                        <span class="text-red-500 text-xs font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-primary focus:ring-primary h-4 w-4">
                        <span class="text-sm text-gray-600">Recordarme</span>
                    </label>
                </div>

                <button type="submit" class="w-full h-12 bg-sidebar hover:bg-blue-900 text-white font-bold rounded-lg transition-colors shadow-md mt-2 flex justify-center items-center gap-2">
                    INGRESAR AL SISTEMA
                </button>
            </form>
        </div>

        <p class="text-center text-gray-500 text-xs mt-8">MACUIN Systems v1.0 &copy; {{ date('Y') }}</p>
    </main>
</body>
</html>