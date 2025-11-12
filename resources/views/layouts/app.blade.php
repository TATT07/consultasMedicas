<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultas Médicas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-r from-blue-100 via-white to-blue-200 min-h-screen flex flex-col font-sans">

    <!-- 🔹 Navbar -->
    <nav class="bg-blue-800 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="text-white text-2xl font-bold flex items-center gap-2">
                🏥 Consultas Médicas
            </a>

            <div class="flex space-x-6 items-center">
                <a href="{{ route('doctores.index') }}" class="text-white hover:text-yellow-300 transition">Doctores</a>
                <a href="{{ route('pacientes.index') }}" class="text-white hover:text-yellow-300 transition">Pacientes</a>
                <a href="{{ route('citas.index') }}" class="text-white hover:text-yellow-300 transition">Citas</a>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <span class="text-white text-sm">👋 {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded-md text-sm transition">
                            Cerrar sesión
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <!-- 🔹 Contenido -->
    <main class="flex-grow flex items-center justify-center py-10">
        <div class="w-full max-w-6xl mx-auto px-6">
            @if(session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-6 border border-green-400 shadow-md">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- 🔹 Footer -->
    <footer class="bg-blue-800 text-white py-4 text-center">
        <p class="text-sm">© {{ date('Y') }} Consultas Médicas — Desarrollado por Grupo 7-8 FESC 🧠</p>
    </footer>

</body>
</html>
