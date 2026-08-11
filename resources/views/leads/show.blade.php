@extends('layouts.app')

@section('title', $lead->full_name)

@section('content')

<div class="mb-6">
    <a href="{{ route('leads.index') }}" class="text-slate-400 hover:text-white text-sm flex items-center">
        <i data-feather="arrow-left" class="w-4 h-4 mr-2"></i> Volver a Leads
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Left - Lead Details -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Header Card -->
        <div class="card p-6">
            <div class="flex items-start justify-between">
                <div class="flex items-center">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white text-2xl font-bold mr-4">
                        {{ $lead->initials }}
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ $lead->full_name }}</h2>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium border"
                                  style="background-color: {{ $lead->stage->color }}20; color: {{ $lead->stage->color }}; border-color: {{ $lead->stage->color }}40;">
                                {{ $lead->stage->name }}
                            </span>
                            <span class="text-slate-400 text-sm">{{ ucfirst($lead->property_type) }} en {{ ucfirst($lead->interest_type) }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('leads.edit', $lead) }}" class="btn-secondary flex items-center text-sm">
                        <i data-feather="edit-2" class="w-4 h-4 mr-1"></i> Editar
                    </a>
                    @if($lead->phone || $lead->phone_whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->phone_whatsapp ?? $lead->phone) }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-2 rounded-lg text-sm flex items-center transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                        WhatsApp
                    </a>
                    @endif
                </div>
            </div>
            
            <!-- Contact Info Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-700">
                <div>
                    <p class="text-xs text-slate-500 mb-1">Email</p>
                    <p class="text-sm text-slate-300">{{ $lead->email ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 mb-1">Teléfono</p>
                    <p class="text-sm text-slate-300">{{ $lead->phone ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 mb-1">Presupuesto</p>
                    <p class="text-sm text-slate-300">
                        @if($lead->budget_min || $lead->budget_max)
                            {{ $lead->currency }} {{ number_format($lead->budget_min ?? 0, 0) }} - {{ number_format($lead->budget_max ?? 0, 0) }}
                        @else
                            N/A
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 mb-1">Origen</p>
                    <p class="text-sm text-slate-300">{{ ucfirst($lead->source ?? 'N/A') }}</p>
                </div>
            </div>
        </div>

        <!-- Quick Stage Change -->
        <div class="card p-4">
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <span class="text-sm text-slate-400 whitespace-nowrap mr-2">Cambiar Etapa:</span>
                @foreach($stages as $stage)
                    <button onclick="changeStage({{ $stage->id }})" 
                        class="px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap border transition-all {{ $lead->lead_stage_id == $stage->id ? 'ring-2 ring-offset-2 ring-offset-slate-900' : 'opacity-60 hover:opacity-100' }}"
                        style="background-color: {{ $stage->color }}20; color: {{ $stage->color }}; border-color: {{ $stage->color }}40; {{ $lead->lead_stage_id == $stage->id ? 'ring-color: ' . $stage->color : '' }}">
                        {{ $stage->name }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Add Note -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                <i data-feather="edit-3" class="w-5 h-5 mr-2 text-indigo-400"></i> Agregar Nota / Actividad
            </h3>
            <form action="{{ route('leads.note.store', $lead) }}" method="POST">
                @csrf
                <textarea name="note" rows="3" class="form-input mb-3" placeholder="Escribe una nota sobre este lead..." required></textarea>
                <button type="submit" class="btn-primary text-sm">
                    <i data-feather="send" class="w-4 h-4 mr-1 inline"></i> Guardar Nota
                </button>
            </form>
        </div>

        <!-- Activity Timeline -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
                <i data-feather="activity" class="w-5 h-5 mr-2 text-indigo-400"></i> Historial de Actividad
            </h3>
            <div class="relative border-l-2 border-slate-700 ml-4 space-y-6">
                @forelse($lead->activities as $activity)
                <div class="relative pl-8">
                    <div class="absolute -left-3 top-0 w-6 h-6 rounded-full bg-slate-800 border-2 border-slate-600 flex items-center justify-center">
                        <i data-feather="{{ $activity->icon }}" class="w-3 h-3 text-indigo-400"></i>
                    </div>
                    <div class="bg-slate-800/50 p-4 rounded-lg border border-slate-700/50">
                        <div class="flex justify-between items-start mb-1">
                            <span class="text-sm font-medium text-white">
                                {{ $activity->user?->name ?? 'Sistema' }}
                            </span>
                            <span class="text-[10px] text-slate-500">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-slate-300">{{ $activity->description }}</p>
                        @if($activity->from_stage && $activity->to_stage)
                        <div class="flex items-center gap-2 mt-2">
                            <span class="text-xs text-slate-500">{{ $activity->from_stage }}</span>
                            <i data-feather="arrow-right" class="w-3 h-3 text-slate-600"></i>
                            <span class="text-xs text-indigo-400">{{ $activity->to_stage }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="pl-8 text-slate-500 text-sm italic">No hay actividad registrada aún.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right Sidebar -->
    <div class="space-y-6">
        
        <!-- Agent Card -->
        <div class="card p-6">
            <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Agente Asignado</h3>
            @if($lead->agent)
            <div class="flex items-center">
                <img src="{{ $lead->agent->photo_url }}" alt="" class="w-12 h-12 rounded-full mr-3">
                <div>
                    <p class="font-medium text-white">{{ $lead->agent->name }}</p>
                    <p class="text-xs text-slate-400">{{ $lead->agent->email ?? $lead->agent->phone ?? '' }}</p>
                </div>
            </div>
            @else
            <p class="text-slate-500 text-sm italic">Sin agente asignado</p>
            @endif
            
            <form action="{{ route('leads.update', $lead) }}" method="POST" class="mt-4">
                @csrf @method('PUT')
                <input type="hidden" name="first_name" value="{{ $lead->first_name }}">
                <input type="hidden" name="lead_stage_id" value="{{ $lead->lead_stage_id }}">
                <select name="agent_id" class="form-input text-sm" onchange="this.form.submit()">
                    <option value="">Sin asignar</option>
                    @foreach($agents as $agent)
                    <option value="{{ $agent->id }}" {{ $lead->agent_id == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <!-- Property Card -->
        @if($lead->property)
        <div class="card p-6">
            <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Propiedad de Interés</h3>
            <a href="{{ route('properties.show', $lead->property) }}" class="block hover:bg-slate-800 p-3 rounded-lg border border-slate-700 transition-colors">
                <p class="font-medium text-white">{{ $lead->property->title }}</p>
                <p class="text-xs text-indigo-400 mt-1">{{ $lead->property->type_name }} - {{ $lead->property->formatted_price }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $lead->property->city ?? $lead->property->address ?? '' }}</p>
            </a>
        </div>
        @endif

        <!-- Tasks -->
        <div class="card p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Tareas</h3>
                <button onclick="document.getElementById('task-modal').classList.toggle('hidden')" class="text-indigo-400 hover:text-indigo-300 text-xs">+ Nueva</button>
            </div>
            @forelse($lead->tasks->where('status', '!=', 'completed')->take(5) as $task)
            <div class="flex items-start gap-2 mb-3 p-2 rounded-lg hover:bg-slate-800/50">
                <form action="{{ route('tasks.complete', $task) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-4 h-4 mt-0.5 rounded border border-slate-500 flex-shrink-0 hover:bg-emerald-500 hover:border-emerald-500 transition-colors"></button>
                </form>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-white truncate">{{ $task->title }}</p>
                    @if($task->due_date)
                    <p class="text-[10px] {{ $task->is_overdue ? 'text-red-400' : 'text-slate-500' }}">
                        {{ $task->due_date->format('d M, H:i') }}
                    </p>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-sm text-slate-500 italic">Sin tareas pendientes.</p>
            @endforelse
        </div>

        <!-- Info extra -->
        <div class="card p-6">
            <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Información</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-slate-500">Creado</dt>
                    <dd class="text-slate-300">{{ $lead->created_at->format('d/m/Y H:i') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Última actividad</dt>
                    <dd class="text-slate-300">{{ $lead->last_activity_at?->diffForHumans() ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Días en pipeline</dt>
                    <dd class="text-slate-300">{{ $lead->created_at->diffInDays(now()) }} días</dd>
                </div>
                @if($lead->notes)
                <div class="pt-3 border-t border-slate-700">
                    <dt class="text-slate-500 mb-1">Notas generales</dt>
                    <dd class="text-slate-300 text-xs">{{ $lead->notes }}</dd>
                </div>
                @endif
            </dl>
        </div>

        <!-- Delete -->
        <form action="{{ route('leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este lead?')">
            @csrf @method('DELETE')
            <button type="submit" class="w-full text-red-400 hover:text-red-300 text-sm py-2 border border-red-500/20 rounded-lg hover:bg-red-500/10 transition-colors">
                <i data-feather="trash-2" class="w-4 h-4 inline mr-1"></i> Eliminar Lead
            </button>
        </form>
    </div>
</div>

<!-- Task Modal -->
<div id="task-modal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="card p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold text-white mb-4">Nueva Tarea</h3>
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <input type="hidden" name="lead_id" value="{{ $lead->id }}">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-slate-300 mb-1">Título *</label>
                    <input type="text" name="title" required class="form-input">
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1">Descripción</label>
                    <textarea name="description" rows="2" class="form-input"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">Prioridad</label>
                        <select name="priority" class="form-input">
                            <option value="low">Baja</option>
                            <option value="medium" selected>Media</option>
                            <option value="high">Alta</option>
                            <option value="urgent">Urgente</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">Tipo</label>
                        <select name="type" class="form-input">
                            <option value="call">Llamada</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="email">Email</option>
                            <option value="visit">Visita</option>
                            <option value="follow_up">Seguimiento</option>
                            <option value="other">Otro</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1">Fecha límite</label>
                    <input type="datetime-local" name="due_date" class="form-input">
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="document.getElementById('task-modal').classList.add('hidden')" class="btn-secondary text-sm">Cancelar</button>
                <button type="submit" class="btn-primary text-sm">Crear Tarea</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function changeStage(stageId) {
    $.ajax({
        url: `/leads/{{ $lead->id }}/stage`,
        type: 'POST',
        data: { _token: '{{ csrf_token() }}', stage_id: stageId },
        success: function() { location.reload(); },
        error: function() { alert('Error al cambiar etapa.'); }
    });
}
</script>
@endpush
