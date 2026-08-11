@extends('layouts.app')

@section('title', 'Agentes')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">Agentes</h2>
        <p class="text-slate-400 text-sm">Gestiona tu equipo de vendedores.</p>
    </div>
    <a href="{{ route('agents.create') }}" class="btn-primary flex items-center">
        <i data-feather="user-plus" class="w-4 h-4 mr-2"></i> Nuevo Agente
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($agents as $agent)
    <div class="card overflow-hidden hover:border-indigo-500/30 transition-colors">
        <div class="h-2" style="background: linear-gradient(90deg, #6366f1, #8b5cf6);"></div>
        <div class="p-6">
            <div class="flex items-center mb-4">
                <img src="{{ $agent->photo_url }}" alt="{{ $agent->name }}" class="w-14 h-14 rounded-full border-2 border-slate-700 mr-4">
                <div>
                    <h3 class="text-lg font-semibold text-white">
                        <a href="{{ route('agents.show', $agent) }}" class="hover:text-indigo-400">{{ $agent->name }}</a>
                    </h3>
                    <p class="text-sm text-slate-400">{{ $agent->email ?? 'Sin email' }}</p>
                    <span class="inline-flex items-center text-xs mt-1 {{ $agent->active ? 'text-emerald-400' : 'text-red-400' }}">
                        <span class="w-1.5 h-1.5 rounded-full mr-1 {{ $agent->active ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                        {{ $agent->active ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>
            </div>
            
            <div class="grid grid-cols-3 gap-3 py-4 border-y border-slate-700">
                <div class="text-center">
                    <p class="text-2xl font-bold text-white">{{ $agent->leads_count }}</p>
                    <p class="text-[10px] text-slate-500 uppercase">Leads</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-emerald-400">{{ $agent->commission_rate }}%</p>
                    <p class="text-[10px] text-slate-500 uppercase">Comisión</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-white">{{ $agent->phone ? '✓' : '—' }}</p>
                    <p class="text-[10px] text-slate-500 uppercase">Teléfono</p>
                </div>
            </div>
            
            <div class="flex justify-between mt-4">
                <a href="{{ route('agents.show', $agent) }}" class="text-indigo-400 hover:text-indigo-300 text-sm flex items-center">
                    <i data-feather="eye" class="w-4 h-4 mr-1"></i> Ver Detalle
                </a>
                <div class="flex space-x-2">
                    <a href="{{ route('agents.edit', $agent) }}" class="text-slate-400 hover:text-amber-400 p-1">
                        <i data-feather="edit-2" class="w-4 h-4"></i>
                    </a>
                    <form action="{{ route('agents.toggle-active', $agent) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-{{ $agent->active ? 'red' : 'emerald' }}-400 p-1" title="{{ $agent->active ? 'Desactivar' : 'Activar' }}">
                            <i data-feather="{{ $agent->active ? 'user-x' : 'user-check' }}" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full card p-12 text-center">
        <div class="inline-flex w-16 h-16 rounded-full bg-slate-800 items-center justify-center text-slate-500 mb-4">
            <i data-feather="briefcase" class="w-8 h-8"></i>
        </div>
        <h3 class="text-xl font-medium text-white mb-2">Sin agentes</h3>
        <p class="text-slate-400 mb-6">Agrega tu primer agente vendedor.</p>
        <a href="{{ route('agents.create') }}" class="btn-primary inline-flex">Crear Agente</a>
    </div>
    @endforelse
</div>

<div class="mt-6">{{ $agents->links() }}</div>

@endsection
