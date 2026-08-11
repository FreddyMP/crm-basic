<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrar Empresa - CRM Inmobiliario</title>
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
    
    <div class="w-full max-w-lg bg-slate-900 border border-slate-800 rounded-2xl shadow-xl p-8 relative overflow-hidden my-8">
        
        <!-- Decorative bg -->
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-violet-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>

        <div class="relative z-10 text-center mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Comienza ahora</h1>
            <p class="text-slate-400">Registra tu inmobiliaria en el CRM</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="relative z-10 space-y-5">
            @csrf

            <div class="border-b border-slate-800 pb-4 mb-4">
                <h3 class="text-sm font-semibold text-indigo-400 uppercase tracking-wider mb-4">1. Datos de la Empresa</h3>
                
                <div>
                    <label for="company_name" class="block text-sm font-medium text-slate-300 mb-1">Nombre de la Inmobiliaria/Empresa</label>
                    <input id="company_name" type="text" name="company_name" value="{{ old('company_name') }}" required autofocus
                        class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors placeholder-slate-600"
                        placeholder="Ej: Inmobiliaria XYZ">
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-indigo-400 uppercase tracking-wider mb-4">2. Administrador</h3>
                
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-300 mb-1">Tu Nombre Completo</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required
                            class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors placeholder-slate-600"
                            placeholder="Juan Pérez">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Correo Electrónico</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors placeholder-slate-600"
                            placeholder="juan@empresa.com">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-slate-300 mb-1">Teléfono (Opcional)</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                            class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors placeholder-slate-600"
                            placeholder="+1 809 123 4567">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-300 mb-1">Contraseña</label>
                            <input id="password" type="password" name="password" required
                                class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
                                placeholder="Mínimo 8 caracteres">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-1">Confirmar Contraseña</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
                                placeholder="Repite la contraseña">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 px-4 rounded-lg shadow-lg shadow-indigo-600/30 transition-all active:scale-[0.98] mt-6">
                Crear Empresa y Cuenta
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-slate-400 relative z-10">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-indigo-400 font-medium hover:text-indigo-300">Iniciar sesión</a>
        </p>
    </div>

</body>
</html>
