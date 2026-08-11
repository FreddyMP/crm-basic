@extends('layouts.app')
@section('title', $agent->name)
@section('content')
<div class="mb-6">
    <a href="{{ route('agents.index') }}" class="text-slate-400 hover:text-white text-sm flex items-center"><i data-feather="arrow-left" class="w-4 h-4 mr-2"></i> Volver</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- Agent Header -->
        <div class="card p-6">
            <div class="flex items-center">
                <img src="{{ $agent->photo_url }}" alt="" class="w-20 h-20 rounded-full border-2 border-indigo-500 mr-6">
                <div>
                    <h2 class="text-2xl font-bold text-white">{{ $agent->name }}</h2>
                    <p class="text-slate-400 mt-1">{{ $agent->email ?? '' }} {{ $agent->phone ? '• ' . $agent->phone : '' }}</p>
                    <span class="inline-flex items-center mt-2 text-sm {{ $agent->active ? 'text-emerald-400' : 'text-red-400' }}">
                        <span class="w-2 h-2 rounded-full mr-1 {{ $agent->active ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                        {{ $agent->active ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>
                <div class="ml-auto">
                    <a href="{{ route('agents.edit', $agent) }}" class="btn-secondary text-sm"><i data-feather="edit-2" class="w-4 h-4 mr-1 inline"></i> Editar</a>
                </div>
            </div>
            @if($agent->bio)
            <div class="mt-4 pt-4 border-t border-slate-700">
                <p class="text-sm text-slate-300">{{ $agent->bio }}</p>
            </div>
            @endif
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="card p-4 text-center">
                <p class="text-3xl font-bold text-white">{{ $stats['total_leads'] }}</p>
                <p class="text-xs text-slate-500 mt-1">Total Leads</p>
            </div>
            <div class="card p-4 text-center">
                <p class="text-3xl font-bold text-blue-400">{{ $stats['open_leads'] }}</p>
                <p class="text-xs text-slate-500 mt-1">Abiertos</p>
            </div>
            <div class="card p-4 text-center">
                <p class="text-3xl font-bold text-emerald-400">{{ $stats['won_leads'] }}</p>
                <p class="text-xs text-slate-500 mt-1">Ganados</p>
            </div>
            <div class="card p-4 text-center">
                <p class="text-3xl font-bold text-amber-400">{{ $stats['conversion_rate'] }}%</p>
                <p class="text-xs text-slate-500 mt-1">Conversión</p>
            </div>
        </div>

        <!-- Recent Leads -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Leads Recientes</h3>
            <div class="space-y-3">
                @forelse($recentLeads as $lead)
                <div class="flex items-center justify-between p-3 bg-slate-800/50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-xs text-white font-medium mr-3">{{ $lead->initials }}</div>
                        <div>
                            <a href="{{ route('leads.show', $lead) }}" class="text-sm font-medium text-white hover:text-indigo-400">{{ $lead->full_name }}</a>
                            <p class="text-xs text-slate-400">{{ ucfirst($lead->property_type) }} en {{ ucfirst($lead->interest_type) }}</p>
                        </div>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full border" style="background-color: {{ $lead->stage->color }}20; color: {{ $lead->stage->color }}; border-color: {{ $lead->stage->color }}40;">
                        {{ $lead->stage->name }}
                    </span>
                </div>
                @empty
                <p class="text-sm text-slate-500 italic">No tiene leads asignados.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="card p-6">
            <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Detalles</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Comisión</dt><dd class="text-slate-300">{{ $agent->commission_rate }}%</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Licencia</dt><dd class="text-slate-300">{{ $agent->license_number ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">WhatsApp</dt><dd class="text-slate-300">{{ $agent->phone_whatsapp ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Creado</dt><dd class="text-slate-300">{{ $agent->created_at->format('d/m/Y') }}</dd></div>
            </dl>
        </div>
    </div>
</div>
@endsection
