<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CRM Inmobiliario') }} - @yield('title')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #0f172a;
            color: #f8fafc;
        }
        .sidebar-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: #94a3b8;
            border-radius: 0.5rem;
            transition: all 0.2s;
            margin-bottom: 0.25rem;
        }
        .sidebar-item:hover, .sidebar-item.active {
            background-color: #1e293b;
            color: #6366f1;
        }
        .sidebar-item i {
            margin-right: 0.75rem;
            width: 1.25rem;
            height: 1.25rem;
        }
        
        .card {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 0.75rem;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a; 
        }
        ::-webkit-scrollbar-thumb {
            background: #334155; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569; 
        }
        
        .form-input {
            background-color: #0f172a;
            border: 1px solid #334155;
            color: #f8fafc;
            border-radius: 0.5rem;
            padding: 0.5rem 0.75rem;
            width: 100%;
        }
        .form-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 1px #6366f1;
        }
        
        .btn-primary {
            background-color: #4f46e5;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            background-color: #4338ca;
        }
        .btn-secondary {
            background-color: #334155;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-secondary:hover {
            background-color: #475569;
        }
    </style>

    @stack('styles')
</head>
<body class="antialiased flex h-screen overflow-hidden">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 border-r border-slate-800 flex flex-col hidden md:flex z-20 shrink-0">
        <div class="h-16 flex items-center px-6 border-b border-slate-800">
            <span class="text-xl font-bold text-white flex items-center">
                <i data-feather="box" class="mr-2 text-indigo-500"></i>
                CRM Real Estate
            </span>
        </div>
        
        <div class="p-4 flex-1 overflow-y-auto">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-4 px-3">Principal</div>
            <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i data-feather="grid"></i> Dashboard
            </a>
            
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6 px-3">Negocios</div>
            <a href="{{ route('leads.kanban') }}" class="sidebar-item {{ request()->routeIs('leads.kanban') ? 'active' : '' }}">
                <i data-feather="trello"></i> Pipeline Kanban
            </a>
            <a href="{{ route('leads.index') }}" class="sidebar-item {{ request()->routeIs('leads.index') || request()->routeIs('leads.show') ? 'active' : '' }}">
                <i data-feather="users"></i> Leads
            </a>
            <a href="{{ route('tasks.index') }}" class="sidebar-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                <i data-feather="check-square"></i> Tareas
            </a>
            
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6 px-3">Inventario</div>
            <a href="{{ route('properties.index') }}" class="sidebar-item {{ request()->routeIs('properties.*') ? 'active' : '' }}">
                <i data-feather="home"></i> Propiedades
            </a>
            
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6 px-3">Equipo & Marketing</div>
            <a href="{{ route('agents.index') }}" class="sidebar-item {{ request()->routeIs('agents.*') ? 'active' : '' }}">
                <i data-feather="briefcase"></i> Agentes
            </a>
            <a href="{{ route('whatsapp.index') }}" class="sidebar-item {{ request()->routeIs('whatsapp.*') ? 'active' : '' }}">
                <i data-feather="message-circle"></i> WhatsApp
            </a>
            <a href="{{ route('automations.index') }}" class="sidebar-item {{ request()->routeIs('automations.*') ? 'active' : '' }}">
                <i data-feather="zap"></i> Automatizaciones
            </a>
        </div>
        
        <div class="p-4 border-t border-slate-800">
            @if(auth()->user()->isAdmin())
            <a href="{{ route('settings.index') }}" class="sidebar-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i data-feather="settings"></i> Configuración
            </a>
            @endif
            
            <div class="flex items-center mt-4 px-3">
                <img src="{{ auth()->user()->avatar_url }}" alt="Avatar" class="w-8 h-8 rounded-full">
                <div class="ml-3 overflow-hidden">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs text-slate-400 hover:text-white">Cerrar Sesión</button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden bg-slate-950">
        <!-- Topbar (Mobile mainly) -->
        <header class="h-16 bg-slate-900 border-b border-slate-800 flex items-center justify-between px-4 md:px-6 z-10">
            <div class="flex items-center md:hidden">
                <button class="text-slate-400 hover:text-white mr-4">
                    <i data-feather="menu"></i>
                </button>
                <span class="text-lg font-bold text-white">CRM</span>
            </div>
            
            <div class="hidden md:block">
                <!-- Breadcrumbs or page title could go here -->
                <h1 class="text-xl font-semibold text-white">@yield('title')</h1>
            </div>
            
            <div class="flex items-center space-x-4">
                <button class="text-slate-400 hover:text-white relative">
                    <i data-feather="bell"></i>
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-4 md:p-6 lg:p-8">
            
            @if (session('success'))
                <div class="mb-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-lg flex items-center">
                    <i data-feather="check-circle" class="mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif
            
            @if (session('error'))
                <div class="mb-4 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg flex items-center">
                    <i data-feather="alert-circle" class="mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg">
                    <div class="flex items-center mb-2 font-medium">
                        <i data-feather="alert-triangle" class="mr-2"></i>
                        Hay errores en tu formulario:
                    </div>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
            
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        feather.replace();
    </script>
    @stack('scripts')
</body>
</html>
