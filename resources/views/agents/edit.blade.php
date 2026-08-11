@extends('layouts.app')
@section('title', 'Editar Agente')
@section('content')
<div class="mb-6">
    <a href="{{ route('agents.show', $agent) }}" class="text-slate-400 hover:text-white text-sm flex items-center"><i data-feather="arrow-left" class="w-4 h-4 mr-2"></i> Volver</a>
    <h2 class="text-2xl font-bold text-white mt-2">Editar: {{ $agent->name }}</h2>
</div>
<form action="{{ route('agents.update', $agent) }}" method="POST" class="max-w-2xl">
    @csrf @method('PUT')
    <div class="card p-6 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-sm font-medium text-slate-300 mb-1">Nombre *</label><input type="text" name="name" value="{{ old('name', $agent->name) }}" required class="form-input"></div>
            <div><label class="block text-sm font-medium text-slate-300 mb-1">Email</label><input type="email" name="email" value="{{ old('email', $agent->email) }}" class="form-input"></div>
            <div><label class="block text-sm font-medium text-slate-300 mb-1">Teléfono</label><input type="text" name="phone" value="{{ old('phone', $agent->phone) }}" class="form-input"></div>
            <div><label class="block text-sm font-medium text-slate-300 mb-1">WhatsApp</label><input type="text" name="phone_whatsapp" value="{{ old('phone_whatsapp', $agent->phone_whatsapp) }}" class="form-input"></div>
            <div><label class="block text-sm font-medium text-slate-300 mb-1">Comisión (%)</label><input type="number" name="commission_rate" value="{{ old('commission_rate', $agent->commission_rate) }}" step="0.01" class="form-input"></div>
            <div><label class="block text-sm font-medium text-slate-300 mb-1">No. Licencia</label><input type="text" name="license_number" value="{{ old('license_number', $agent->license_number) }}" class="form-input"></div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Vincular a Usuario</label>
                <select name="user_id" class="form-input">
                    <option value="">Sin vincular</option>
                    @foreach($users as $user)<option value="{{ $user->id }}" {{ $agent->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div><label class="block text-sm font-medium text-slate-300 mb-1">Biografía</label><textarea name="bio" rows="3" class="form-input">{{ old('bio', $agent->bio) }}</textarea></div>
        <button type="submit" class="btn-primary"><i data-feather="save" class="w-4 h-4 mr-2 inline"></i> Guardar Cambios</button>
    </div>
</form>
@endsection
