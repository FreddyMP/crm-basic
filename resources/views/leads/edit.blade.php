@extends('layouts.app')

@section('title', 'Editar: ' . $lead->full_name)

@section('content')

<div class="mb-6">
    <a href="{{ route('leads.show', $lead) }}" class="text-slate-400 hover:text-white text-sm flex items-center">
        <i data-feather="arrow-left" class="w-4 h-4 mr-2"></i> Volver al Lead
    </a>
    <h2 class="text-2xl font-bold text-white mt-2">Editar Lead: {{ $lead->full_name }}</h2>
</div>

<form action="{{ route('leads.update', $lead) }}" method="POST">
    @csrf @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i data-feather="user" class="w-5 h-5 mr-2 text-indigo-400"></i> Datos del Contacto
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Nombre *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $lead->first_name) }}" required class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Apellido</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $lead->last_name) }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $lead->email) }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Teléfono</label>
                        <input type="text" name="phone" value="{{ old('phone', $lead->phone) }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">WhatsApp</label>
                        <input type="text" name="phone_whatsapp" value="{{ old('phone_whatsapp', $lead->phone_whatsapp) }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Origen</label>
                        <select name="source" class="form-input">
                            <option value="">Seleccionar...</option>
                            @foreach(['facebook', 'instagram', 'whatsapp', 'web', 'referido', 'llamada', 'portal', 'otro'] as $src)
                            <option value="{{ $src }}" {{ old('source', $lead->source) == $src ? 'selected' : '' }}>{{ ucfirst($src) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i data-feather="home" class="w-5 h-5 mr-2 text-indigo-400"></i> Interés Inmobiliario
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Tipo de Operación</label>
                        <select name="interest_type" class="form-input">
                            <option value="venta" {{ $lead->interest_type == 'venta' ? 'selected' : '' }}>Venta</option>
                            <option value="alquiler" {{ $lead->interest_type == 'alquiler' ? 'selected' : '' }}>Alquiler</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Tipo de Propiedad</label>
                        <select name="property_type" class="form-input">
                            @foreach(['cualquiera', 'casa', 'apartamento', 'villa', 'nave', 'terreno'] as $type)
                            <option value="{{ $type }}" {{ $lead->property_type == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Presupuesto Mín.</label>
                        <input type="number" name="budget_min" value="{{ old('budget_min', $lead->budget_min) }}" class="form-input" step="0.01">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Presupuesto Máx.</label>
                        <input type="number" name="budget_max" value="{{ old('budget_max', $lead->budget_max) }}" class="form-input" step="0.01">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Zona</label>
                        <input type="text" name="preferred_zone" value="{{ old('preferred_zone', $lead->preferred_zone) }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Propiedad</label>
                        <select name="property_id" class="form-input">
                            <option value="">Ninguna específica</option>
                            @foreach($properties as $property)
                            <option value="{{ $property->id }}" {{ $lead->property_id == $property->id ? 'selected' : '' }}>
                                {{ $property->code ? "#{$property->code} - " : '' }}{{ $property->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-slate-300 mb-1">Notas</label>
                    <textarea name="notes" rows="3" class="form-input">{{ old('notes', $lead->notes) }}</textarea>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Configuración</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Etapa</label>
                        <select name="lead_stage_id" class="form-input">
                            @foreach($stages as $stage)
                            <option value="{{ $stage->id }}" {{ $lead->lead_stage_id == $stage->id ? 'selected' : '' }}>{{ $stage->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Agente</label>
                        <select name="agent_id" class="form-input">
                            <option value="">Sin asignar</option>
                            @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ $lead->agent_id == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Moneda</label>
                        <select name="currency" class="form-input">
                            @foreach(['DOP', 'USD', 'EUR'] as $cur)
                            <option value="{{ $cur }}" {{ $lead->currency == $cur ? 'selected' : '' }}>{{ $cur }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if($lead->stage && $lead->stage->slug == 'cerrado_perdido')
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Razón de Pérdida</label>
                        <textarea name="lost_reason" rows="2" class="form-input">{{ old('lost_reason', $lead->lost_reason) }}</textarea>
                    </div>
                    @endif
                </div>
            </div>
            <button type="submit" class="btn-primary w-full py-3 flex items-center justify-center">
                <i data-feather="save" class="w-5 h-5 mr-2"></i> Guardar Cambios
            </button>
        </div>
    </div>
</form>

@endsection
