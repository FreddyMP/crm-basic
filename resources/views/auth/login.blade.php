<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión - CRM Inmobiliario</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                }
            }
        }
    </script>
</head>
<body class="bg-slate-950 flex items-center justify-center min-h-screen p-4 text-slate-200">
    
    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl shadow-xl p-8 relative overflow-hidden">
        
        <!-- Decorative bg -->
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-violet-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>

        <div class="relative z-10 text-center mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Bienvenido de nuevo</h1>
            <p class="text-slate-400">Ingresa a tu CRM Inmobiliario</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="relative z-10 space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Correo Electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors placeholder-slate-600"
                    placeholder="tu@empresa.com">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-sm font-medium text-slate-300">Contraseña</label>
                    <a href="#" class="text-sm text-indigo-400 hover:text-indigo-300">¿Olvidaste tu contraseña?</a>
                </div>
                <input id="password" type="password" name="password" required
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
                    placeholder="••••••••">
            </div>

            <div class="flex items-center">
                <input id="remember" type="checkbox" name="remember" class="w-4 h-4 text-indigo-600 bg-slate-950 border-slate-700 rounded focus:ring-indigo-500 focus:ring-offset-slate-900">
                <label for="remember" class="ml-2 block text-sm text-slate-400">
                    Mantener sesión iniciada
                </label>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 px-4 rounded-lg shadow-lg shadow-indigo-600/30 transition-all active:scale-[0.98]">
                Iniciar Sesión
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-slate-400 relative z-10">
            ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-indigo-400 font-medium hover:text-indigo-300">Registrar mi empresa</a>
        </p>
    </div>

</body>
</html>
