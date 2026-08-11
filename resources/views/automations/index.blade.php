@extends('layouts.app')
@section('title', 'Automatizaciones')
@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-white">Automatizaciones</h2>
    <p class="text-slate-400 text-sm">Flujos automáticos que trabajan por ti.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($flows as $flow)
    <div class="card p-6 hover:border-indigo-500/30 transition-colors relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 {{ $flow->active ? 'bg-gradient-to-r from-emerald-500 to-emerald-400' : 'bg-slate-700' }}"></div>
        
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-lg {{ $flow->active ? 'bg-indigo-500/20 text-indigo-400' : 'bg-slate-800 text-slate-500' }} flex items-center justify-center mr-3">
                    <i data-feather="zap" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-white font-semibold">{{ $flow->name }}</h3>
                    <span class="text-[10px] uppercase tracking-wider {{ $flow->active ? 'text-emerald-400' : 'text-slate-500' }}">
                        {{ $flow->active ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>
            </div>
            <form action="{{ route('automations.toggle', $flow) }}" method="POST">
                @csrf
                <button type="submit" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $flow->active ? 'bg-emerald-500' : 'bg-slate-700' }}" title="{{ $flow->active ? 'Desactivar' : 'Activar' }}">
                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition {{ $flow->active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                </button>
            </form>
        </div>
        
        <p class="text-sm text-slate-400 mb-4">{{ $flow->description }}</p>
        
        <div class="space-y-2 mb-4">
            <div class="flex items-center text-xs text-slate-500">
                <i data-feather="play-circle" class="w-3 h-3 mr-2 text-indigo-400"></i>
                Trigger: <span class="text-slate-300 ml-1">
                    @if($flow->trigger_type == 'new_lead') Nuevo Lead creado
                    @elseif($flow->trigger_type == 'stage_changed') Etapa cambiada
                    @elseif($flow->trigger_type == 'inactivity') Sin actividad ({{ $flow->trigger_conditions['days'] ?? 15 }} días)
                    @endif
                </span>
            </div>
            @if($flow->delay_hours > 0)
            <div class="flex items-center text-xs text-slate-500">
                <i data-feather="clock" class="w-3 h-3 mr-2 text-amber-400"></i>
                Delay: <span class="text-slate-300 ml-1">{{ $flow->delay_hours }} hora(s)</span>
            </div>
            @endif
            <div class="flex items-center text-xs text-slate-500">
                <i data-feather="check-square" class="w-3 h-3 mr-2 text-emerald-400"></i>
                Acciones: <span class="text-slate-300 ml-1">
                    @foreach($flow->actions ?? [] as $action)
                        {{ $action == 'create_task' ? 'Crear Tarea' : ($action == 'move_stage' ? 'Mover Etapa' : $action) }}{{ !$loop->last ? ', ' : '' }}
                    @endforeach
                </span>
            </div>
        </div>
        
        <a href="{{ route('automations.show', $flow) }}" class="text-indigo-400 hover:text-indigo-300 text-sm flex items-center">
            <i data-feather="file-text" class="w-4 h-4 mr-1"></i> Ver historial ({{ $flow->logs()->count() }})
        </a>
    </div>
    @endforeach
</div>

@if($flows->isEmpty())
<div class="card p-12 text-center">
    <p class="text-slate-400">No hay automatizaciones configuradas. Se crean automáticamente al registrar una empresa.</p>
</div>
@endif
@endsection
