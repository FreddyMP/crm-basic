@extends('layouts.app')
@section('title', 'Tareas')
@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">Tareas</h2>
        <p class="text-slate-400 text-sm">Gestiona todas las tareas del CRM.</p>
    </div>
</div>

<!-- Filtros -->
<div class="card p-4 mb-6">
    <form action="{{ route('tasks.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Estado</label>
            <select name="status" class="form-input text-sm">
                <option value="">Pendientes</option>
                @foreach($statuses as $key => $st)
                <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $st['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Asignado a</label>
            <select name="assigned_to" class="form-input text-sm">
                <option value="">Todos</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Prioridad</label>
            <select name="priority" class="form-input text-sm">
                <option value="">Todas</option>
                @foreach($priorities as $key => $pr)
                <option value="{{ $key }}" {{ request('priority') == $key ? 'selected' : '' }}>{{ $pr['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex space-x-2">
            <button type="submit" class="btn-primary flex-1 flex justify-center items-center text-sm"><i data-feather="filter" class="w-4 h-4 mr-1"></i> Filtrar</button>
            <a href="{{ route('tasks.index') }}" class="btn-secondary flex items-center justify-center"><i data-feather="x" class="w-4 h-4"></i></a>
        </div>
    </form>
</div>

<!-- Task List -->
<div class="space-y-3">
    @forelse($tasks as $task)
    <div class="card p-4 flex items-start gap-4 hover:border-indigo-500/30 transition-colors {{ $task->is_overdue ? 'border-l-4 border-l-red-500' : '' }}">
        <div class="pt-0.5">
            @if($task->status !== 'completed')
            <form action="{{ route('tasks.complete', $task) }}" method="POST">
                @csrf
                <button type="submit" class="w-5 h-5 rounded border border-slate-500 flex items-center justify-center hover:bg-emerald-500 hover:border-emerald-500 text-transparent hover:text-white transition-colors">
                    <i data-feather="check" class="w-3 h-3"></i>
                </button>
            </form>
            @else
            <div class="w-5 h-5 rounded bg-emerald-500 flex items-center justify-center text-white"><i data-feather="check" class="w-3 h-3"></i></div>
            @endif
        </div>
        
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1">
                <h3 class="text-sm font-medium text-white {{ $task->status == 'completed' ? 'line-through opacity-50' : '' }}">{{ $task->title }}</h3>
                @if($task->automated)
                <span class="text-[10px] px-1.5 py-0.5 rounded bg-violet-500/20 text-violet-400 border border-violet-500/30">⚡ Auto</span>
                @endif
            </div>
            
            @if($task->description)
            <p class="text-xs text-slate-400 mb-2 line-clamp-1">{{ $task->description }}</p>
            @endif
            
            @if($task->message_template)
            <div class="bg-slate-800/50 p-2 rounded text-xs text-slate-300 mb-2 border border-slate-700/50 line-clamp-2">
                💬 {{ $task->message_template }}
            </div>
            @endif
            
            <div class="flex items-center gap-3 flex-wrap">
                @if($task->lead)
                <a href="{{ route('leads.show', $task->lead) }}" class="text-xs text-indigo-400 hover:underline flex items-center">
                    <i data-feather="user" class="w-3 h-3 mr-1"></i> {{ $task->lead->full_name }}
                </a>
                @endif
                @if($task->due_date)
                <span class="text-xs {{ $task->is_overdue ? 'text-red-400 font-medium' : 'text-slate-500' }} flex items-center">
                    <i data-feather="clock" class="w-3 h-3 mr-1"></i> {{ $task->due_date->format('d M, H:i') }}
                    {{ $task->is_overdue ? ' (Vencida)' : '' }}
                </span>
                @endif
                <span class="text-[10px] px-1.5 py-0.5 rounded" style="background-color: {{ $priorities[$task->priority]['color'] }}20; color: {{ $priorities[$task->priority]['color'] }};">
                    {{ $priorities[$task->priority]['label'] }}
                </span>
            </div>
        </div>
        
        <div class="flex items-center gap-2 shrink-0">
            @if($task->assignedTo)
            <img src="{{ $task->assignedTo->avatar_url }}" class="w-6 h-6 rounded-full" title="{{ $task->assignedTo->name }}">
            @endif
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('¿Eliminar esta tarea?')">
                @csrf @method('DELETE')
                <button class="text-slate-500 hover:text-red-400 p-1"><i data-feather="trash-2" class="w-4 h-4"></i></button>
            </form>
        </div>
    </div>
    @empty
    <div class="card p-12 text-center">
        <div class="inline-flex w-16 h-16 rounded-full bg-slate-800 items-center justify-center text-slate-500 mb-4">
            <i data-feather="check-circle" class="w-8 h-8"></i>
        </div>
        <h3 class="text-xl font-medium text-white mb-2">Sin tareas</h3>
        <p class="text-slate-400">No hay tareas que coincidan con tus filtros.</p>
    </div>
    @endforelse
</div>

<div class="mt-6">{{ $tasks->links() }}</div>
@endsection
