@extends('layouts.app')

@section('title', 'Nuevo Lead')

@section('content')

<div class="mb-6">
    <a href="{{ route('leads.index') }}" class="text-slate-400 hover:text-white text-sm flex items-center">
        <i data-feather="arrow-left" class="w-4 h-4 mr-2"></i> Volver a Leads
    </a>
    <h2 class="text-2xl font-bold text-white mt-2">Crear Nuevo Lead</h2>
</div>

<form action="{{ route('leads.store') }}" method="POST">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Datos del Contacto -->
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i data-feather="user" class="w-5 h-5 mr-2 text-indigo-400"></i> Datos del Contacto
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Nombre *</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Apellido</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Teléfono</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">WhatsApp</label>
                        <input type="text" name="phone_whatsapp" value="{{ old('phone_whatsapp') }}" class="form-input" placeholder="+1809XXXXXXX">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Origen del Lead</label>
                        <select name="source" class="form-input">
                            <option value="">Seleccionar...</option>
                            <option value="facebook" {{ old('source') == 'facebook' ? 'selected' : '' }}>Facebook</option>
                            <option value="instagram" {{ old('source') == 'instagram' ? 'selected' : '' }}>Instagram</option>
                            <option value="whatsapp" {{ old('source') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                            <option value="web" {{ old('source') == 'web' ? 'selected' : '' }}>Sitio Web</option>
                            <option value="referido" {{ old('source') == 'referido' ? 'selected' : '' }}>Referido</option>
                            <option value="llamada" {{ old('source') == 'llamada' ? 'selected' : '' }}>Llamada Entrante</option>
                            <option value="portal" {{ old('source') == 'portal' ? 'selected' : '' }}>Portal Inmobiliario</option>
                            <option value="otro" {{ old('source') == 'otro' ? 'selected' : '' }}>Otro</option>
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
                        <label class="block text-sm font-medium text-slate-300 mb-1">Tipo de Operación *</label>
                        <select name="interest_type" required class="form-input">
                            <option value="venta" {{ old('interest_type') == 'venta' ? 'selected' : '' }}>Venta</option>
                            <option value="alquiler" {{ old('interest_type') == 'alquiler' ? 'selected' : '' }}>Alquiler</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Tipo de Propiedad *</label>
                        <select name="property_type" required class="form-input">
                            <option value="cualquiera" {{ old('property_type') == 'cualquiera' ? 'selected' : '' }}>Cualquiera</option>
                            <option value="casa" {{ old('property_type') == 'casa' ? 'selected' : '' }}>Casa</option>
                            <option value="apartamento" {{ old('property_type') == 'apartamento' ? 'selected' : '' }}>Apartamento</option>
                            <option value="villa" {{ old('property_type') == 'villa' ? 'selected' : '' }}>Villa</option>
                            <option value="nave" {{ old('property_type') == 'nave' ? 'selected' : '' }}>Nave Industrial</option>
                            <option value="terreno" {{ old('property_type') == 'terreno' ? 'selected' : '' }}>Terreno</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Presupuesto Mínimo</label>
                        <input type="number" name="budget_min" value="{{ old('budget_min') }}" class="form-input" step="0.01">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Presupuesto Máximo</label>
                        <input type="number" name="budget_max" value="{{ old('budget_max') }}" class="form-input" step="0.01">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Zona de Preferencia</label>
                        <input type="text" name="preferred_zone" value="{{ old('preferred_zone') }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Propiedad de Interés</label>
                        <select name="property_id" class="form-input">
                            <option value="">Ninguna específica</option>
                            @foreach($properties as $property)
                            <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                {{ $property->code ? "#{$property->code} - " : '' }}{{ $property->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-slate-300 mb-1">Notas</label>
                    <textarea name="notes" rows="3" class="form-input">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i data-feather="settings" class="w-5 h-5 mr-2 text-indigo-400"></i> Configuración
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Etapa Inicial *</label>
                        <select name="lead_stage_id" required class="form-input">
                            @foreach($stages as $stage)
                            <option value="{{ $stage->id }}" {{ $loop->first ? 'selected' : '' }}>{{ $stage->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Agente Asignado</label>
                        <select name="agent_id" class="form-input">
                            <option value="">Sin asignar</option>
                            @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Moneda</label>
                        <select name="currency" class="form-input">
                            <option value="DOP">DOP - Peso Dominicano</option>
                            <option value="USD">USD - Dólar</option>
                            <option value="EUR">EUR - Euro</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn-primary w-full flex items-center justify-center py-3">
                <i data-feather="save" class="w-5 h-5 mr-2"></i> Crear Lead
            </button>
        </div>
    </div>
</form>

@endsection
