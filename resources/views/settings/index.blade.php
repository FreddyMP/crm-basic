@extends('layouts.app')
@section('title', 'Configuración de Empresa')
@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-white">Configuración</h2>
    <p class="text-slate-400 text-sm">Gestiona los detalles de tu inmobiliaria, usuarios y etapas del pipeline.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Company Data -->
    <div class="lg:col-span-1 space-y-6">
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                <i data-feather="briefcase" class="w-5 h-5 mr-2 text-indigo-400"></i> Datos de Empresa
            </h3>
            <form action="#" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div><label class="block text-sm text-slate-300 mb-1">Nombre</label><input type="text" name="name" value="{{ $company->name }}" class="form-input"></div>
                <div><label class="block text-sm text-slate-300 mb-1">Email de Contacto</label><input type="email" name="email" value="{{ $company->email }}" class="form-input"></div>
                <div><label class="block text-sm text-slate-300 mb-1">Teléfono</label><input type="text" name="phone" value="{{ $company->phone }}" class="form-input"></div>
                <div><label class="block text-sm text-slate-300 mb-1">Dirección</label><textarea name="address" rows="2" class="form-input">{{ $company->address }}</textarea></div>
                <button type="submit" class="btn-primary w-full text-sm">Guardar Empresa</button>
            </form>
        </div>
        
        <div class="card p-6 border border-emerald-500/30 bg-emerald-500/5">
            <h3 class="text-lg font-semibold text-white mb-2 flex items-center">
                <i data-feather="award" class="w-5 h-5 mr-2 text-emerald-400"></i> Plan Actual
            </h3>
            <div class="flex items-end gap-2 mb-4">
                <span class="text-3xl font-bold text-emerald-400 capitalize">{{ $company->plan }}</span>
            </div>
            <p class="text-sm text-slate-400 mb-4">Tu cuenta está activa y tienes acceso a todas las funcionalidades del plan {{ $company->plan }}.</p>
            <button class="btn-secondary w-full text-sm bg-slate-800 hover:bg-slate-700">Mejorar Plan</button>
        </div>
    </div>
    
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Users -->
        <div class="card p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i data-feather="users" class="w-5 h-5 mr-2 text-indigo-400"></i> Usuarios del Sistema
                </h3>
                <button class="btn-primary text-sm flex items-center"><i data-feather="plus" class="w-4 h-4 mr-1"></i> Nuevo</button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-400 border-b border-slate-700">
                        <tr>
                            <th class="pb-3 font-medium">Usuario</th>
                            <th class="pb-3 font-medium">Rol</th>
                            <th class="pb-3 font-medium">Estado</th>
                            <th class="pb-3 font-medium text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($users as $user)
                        <tr class="hover:bg-slate-800/30">
                            <td class="py-3">
                                <div class="flex items-center">
                                    <img src="{{ $user->avatar_url }}" class="w-8 h-8 rounded-full mr-3">
                                    <div>
                                        <p class="font-medium text-slate-200">{{ $user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="px-2 py-1 rounded text-xs bg-slate-700 text-slate-300 capitalize">{{ $user->role }}</span>
                            </td>
                            <td class="py-3">
                                <span class="px-2 py-1 rounded text-xs {{ $user->active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' }}">
                                    {{ $user->active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="py-3 text-right">
                                <button class="text-slate-400 hover:text-amber-400 p-1"><i data-feather="edit-2" class="w-4 h-4"></i></button>
                                @if($user->id !== auth()->id())
                                <button class="text-slate-400 hover:text-red-400 p-1 ml-1"><i data-feather="trash-2" class="w-4 h-4"></i></button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pipeline Stages -->
        <div class="card p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i data-feather="trello" class="w-5 h-5 mr-2 text-indigo-400"></i> Etapas del Pipeline
                </h3>
                <button class="btn-primary text-sm flex items-center"><i data-feather="plus" class="w-4 h-4 mr-1"></i> Nueva Etapa</button>
            </div>
            
            <p class="text-sm text-slate-400 mb-4">Estas etapas definen el proceso de venta de tus leads. Puedes reordenarlas arrastrándolas (requiere JS adicional en implementación real).</p>
            
            <div class="space-y-2">
                @foreach($stages as $stage)
                <div class="flex items-center justify-between p-3 bg-slate-800/50 rounded-lg border border-slate-700/50">
                    <div class="flex items-center">
                        <i data-feather="menu" class="w-4 h-4 text-slate-500 mr-3 cursor-move"></i>
                        <div class="w-3 h-3 rounded-full mr-3" style="background-color: {{ $stage->color }}"></div>
                        <i data-feather="{{ $stage->icon }}" class="w-4 h-4 text-slate-400 mr-2"></i>
                        <span class="font-medium text-slate-200">{{ $stage->name }}</span>
                        @if($stage->is_won)
                        <span class="ml-3 px-1.5 py-0.5 text-[10px] bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded">Ganado</span>
                        @elseif($stage->is_closed)
                        <span class="ml-3 px-1.5 py-0.5 text-[10px] bg-red-500/20 text-red-400 border border-red-500/30 rounded">Perdido</span>
                        @endif
                    </div>
                    <div class="flex space-x-2">
                        <button class="text-slate-400 hover:text-amber-400 p-1"><i data-feather="edit-2" class="w-4 h-4"></i></button>
                        @if(!$stage->is_closed && !$stage->is_won)
                        <button class="text-slate-400 hover:text-red-400 p-1"><i data-feather="trash-2" class="w-4 h-4"></i></button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
    </div>
</div>

@endsection
