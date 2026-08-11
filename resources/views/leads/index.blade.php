@extends('layouts.app')

@section('title', 'Lista de Leads')

@section('content')

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">Leads</h2>
        <p class="text-slate-400 text-sm">Gestiona todos tus prospectos inmobiliarios.</p>
    </div>
    <div class="flex space-x-3 mt-4 md:mt-0">
        <a href="{{ route('leads.kanban') }}" class="btn-secondary flex items-center">
            <i data-feather="trello" class="w-4 h-4 mr-2"></i> Vista Kanban
        </a>
        <a href="{{ route('leads.create') }}" class="btn-primary flex items-center">
            <i data-feather="plus" class="w-4 h-4 mr-2"></i> Nuevo Lead
        </a>
    </div>
</div>

<!-- Filtros -->
<div class="card p-4 mb-6">
    <form action="{{ route('leads.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Búsqueda</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nombre, email o teléfono..." class="form-input text-sm">
        </div>
        
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Etapa</label>
            <select name="stage" class="form-input text-sm">
                <option value="">Todas las etapas</option>
                @foreach($stages as $stage)
                <option value="{{ $stage->id }}" {{ request('stage') == $stage->id ? 'selected' : '' }}>
                    {{ $stage->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Agente Asignado</label>
            <select name="agent" class="form-input text-sm">
                <option value="">Todos los agentes</option>
                @foreach($agents as $agent)
                <option value="{{ $agent->id }}" {{ request('agent') == $agent->id ? 'selected' : '' }}>
                    {{ $agent->name }}
                </option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Tipo de Interés</label>
            <select name="interest_type" class="form-input text-sm">
                <option value="">Todos</option>
                <option value="venta" {{ request('interest_type') == 'venta' ? 'selected' : '' }}>Venta</option>
                <option value="alquiler" {{ request('interest_type') == 'alquiler' ? 'selected' : '' }}>Alquiler</option>
            </select>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="btn-primary flex-1 flex justify-center items-center">
                <i data-feather="search" class="w-4 h-4 mr-2"></i> Filtrar
            </button>
            <a href="{{ route('leads.index') }}" class="btn-secondary flex items-center justify-center" title="Limpiar">
                <i data-feather="x" class="w-4 h-4"></i>
            </a>
        </div>
    </form>
</div>

<!-- Tabla -->
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-slate-800 border-b border-slate-700 text-slate-300">
                <tr>
                    <th class="px-6 py-4 font-semibold">Lead</th>
                    <th class="px-6 py-4 font-semibold">Contacto</th>
                    <th class="px-6 py-4 font-semibold">Interés</th>
                    <th class="px-6 py-4 font-semibold">Etapa</th>
                    <th class="px-6 py-4 font-semibold">Agente</th>
                    <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($leads as $lead)
                <tr class="hover:bg-slate-800/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-slate-300 font-medium mr-3">
                                {{ $lead->initials }}
                            </div>
                            <div>
                                <div class="font-medium text-white flex items-center">
                                    <a href="{{ route('leads.show', $lead) }}" class="hover:text-indigo-400">{{ $lead->full_name }}</a>
                                    @if($lead->days_since_last_activity > 10 && !$lead->stage->is_closed)
                                        <span class="w-2 h-2 rounded-full bg-red-500 ml-2" title="Frío: {{ $lead->days_since_last_activity }} días"></span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500">Última act. {{ $lead->updated_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-slate-300">{{ $lead->email ?? 'Sin correo' }}</div>
                        <div class="text-slate-400 text-xs mt-1">
                            @if($lead->phone || $lead->phone_whatsapp)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->phone_whatsapp ?? $lead->phone) }}" target="_blank" class="text-emerald-400 hover:underline flex items-center">
                                    <i data-feather="message-circle" class="w-3 h-3 mr-1"></i> {{ $lead->phone ?? $lead->phone_whatsapp }}
                                </a>
                            @else
                                Sin teléfono
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-slate-300">
                            {{ ucfirst($lead->property_type) }} / {{ ucfirst($lead->interest_type) }}
                        </div>
                        @if($lead->budget_max)
                        <div class="text-slate-400 text-xs mt-1">
                            Presupuesto: {{ $lead->currency }} {{ number_format($lead->budget_max, 0) }}
                        </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium border" 
                              style="background-color: {{ $lead->stage->color }}20; color: {{ $lead->stage->color }}; border-color: {{ $lead->stage->color }}40;">
                            {{ $lead->stage->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($lead->agent)
                        <div class="flex items-center">
                            <img src="{{ $lead->agent->photo_url }}" alt="" class="w-6 h-6 rounded-full mr-2">
                            <span class="text-slate-300">{{ $lead->agent->name }}</span>
                        </div>
                        @else
                        <span class="text-slate-500 italic text-xs">Sin asignar</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('leads.show', $lead) }}" class="text-slate-400 hover:text-indigo-400 p-1">
                                <i data-feather="eye" class="w-4 h-4"></i>
                            </a>
                            <a href="{{ route('leads.edit', $lead) }}" class="text-slate-400 hover:text-amber-400 p-1">
                                <i data-feather="edit-2" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center text-slate-500">
                            <i data-feather="users" class="w-12 h-12 mb-3 opacity-50"></i>
                            <p>No se encontraron leads con estos filtros.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-800">
        {{ $leads->links() }}
    </div>
</div>

@endsection
