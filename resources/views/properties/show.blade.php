@extends('layouts.app')
@section('title', $property->title)
@section('content')

<div class="mb-6 flex justify-between items-end">
    <div>
        <a href="{{ route('properties.index') }}" class="text-slate-400 hover:text-white text-sm flex items-center">
            <i data-feather="arrow-left" class="w-4 h-4 mr-2"></i> Volver al inventario
        </a>
        <h2 class="text-2xl font-bold text-white mt-2">{{ $property->title }}</h2>
        <p class="text-indigo-400 text-sm font-medium mt-1">{{ $property->type_name }} en {{ $property->operation_name }}</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('properties.edit', $property) }}" class="btn-secondary flex items-center">
            <i data-feather="edit-2" class="w-4 h-4 mr-2"></i> Editar
        </a>
        <form action="{{ route('properties.destroy', $property) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta propiedad?');">
            @csrf @method('DELETE')
            <button type="submit" class="bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                <i data-feather="trash-2" class="w-4 h-4"></i>
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Info y Galería -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Imágenes -->
        <div class="card p-4">
            @if(!empty($property->images) && count($property->images) > 0)
                <div class="h-80 w-full rounded-lg overflow-hidden mb-2 bg-slate-800">
                    <img src="{{ Storage::url($property->images[0]) }}" alt="Imagen principal" class="w-full h-full object-cover">
                </div>
                @if(count($property->images) > 1)
                <div class="grid grid-cols-4 gap-2">
                    @foreach(array_slice($property->images, 1) as $img)
                    <div class="h-20 rounded-lg overflow-hidden bg-slate-800 border border-slate-700 hover:border-indigo-500 cursor-pointer transition-colors">
                        <img src="{{ Storage::url($img) }}" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                @endif
            @else
                <div class="h-64 rounded-lg bg-slate-800 flex flex-col items-center justify-center text-slate-500 border border-slate-700">
                    <i data-feather="image" class="w-12 h-12 mb-3"></i>
                    <p>Sin imágenes</p>
                </div>
            @endif
        </div>
        
        <!-- Descripción y Características -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Descripción</h3>
            <div class="text-slate-300 text-sm whitespace-pre-line mb-8 leading-relaxed">
                {{ $property->description ?? 'Sin descripción.' }}
            </div>
            
            <h3 class="text-lg font-semibold text-white mb-4">Detalles y Características</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="p-3 bg-slate-800/50 rounded-lg border border-slate-700/50">
                    <p class="text-xs text-slate-500 mb-1">Habitaciones</p>
                    <p class="font-medium text-white flex items-center">
                        <i data-feather="grid" class="w-4 h-4 mr-2 text-indigo-400"></i> {{ $property->bedrooms ?? '-' }}
                    </p>
                </div>
                <div class="p-3 bg-slate-800/50 rounded-lg border border-slate-700/50">
                    <p class="text-xs text-slate-500 mb-1">Baños</p>
                    <p class="font-medium text-white flex items-center">
                        <i data-feather="droplet" class="w-4 h-4 mr-2 text-indigo-400"></i> {{ $property->bathrooms ?? '-' }}
                    </p>
                </div>
                <div class="p-3 bg-slate-800/50 rounded-lg border border-slate-700/50">
                    <p class="text-xs text-slate-500 mb-1">Parqueos</p>
                    <p class="font-medium text-white flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.8l-1.4 1.7C1.5 10 1 10.8 1 11.6V16c0 .6.4 1 1 1h2m15 0a2 2 0 100-4 2 2 0 000 4zM5 17a2 2 0 100-4 2 2 0 000 4z" /></svg>
                        {{ $property->parking ?? '-' }}
                    </p>
                </div>
                <div class="p-3 bg-slate-800/50 rounded-lg border border-slate-700/50">
                    <p class="text-xs text-slate-500 mb-1">Área Total</p>
                    <p class="font-medium text-white flex items-center">
                        <i data-feather="maximize" class="w-4 h-4 mr-2 text-indigo-400"></i> {{ $property->area_total ?? '-' }} m²
                    </p>
                </div>
            </div>
            
            @if($property->has_pool || $property->has_garden || $property->has_terrace || $property->furnished)
            <div class="mt-6 pt-6 border-t border-slate-700">
                <h4 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Amenidades</h4>
                <div class="flex flex-wrap gap-2">
                    @if($property->has_pool) <span class="px-3 py-1 bg-blue-500/20 text-blue-400 text-xs rounded-full border border-blue-500/30">Piscina</span> @endif
                    @if($property->has_garden) <span class="px-3 py-1 bg-emerald-500/20 text-emerald-400 text-xs rounded-full border border-emerald-500/30">Jardín</span> @endif
                    @if($property->has_terrace) <span class="px-3 py-1 bg-amber-500/20 text-amber-400 text-xs rounded-full border border-amber-500/30">Terraza/Balcón</span> @endif
                    @if($property->furnished) <span class="px-3 py-1 bg-purple-500/20 text-purple-400 text-xs rounded-full border border-purple-500/30">Amueblado</span> @endif
                </div>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Sidebar Resumen -->
    <div class="space-y-6">
        <div class="card p-6">
            <div class="flex items-center justify-between mb-2">
                <span class="px-2 py-1 text-xs font-semibold rounded {{ $property->status == 'available' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-700 text-slate-300' }}">
                    {{ \App\Models\Property::$statuses[$property->status] }}
                </span>
                @if($property->code)
                <span class="text-xs text-slate-500 font-mono">#{{ $property->code }}</span>
                @endif
            </div>
            <p class="text-3xl font-bold text-emerald-400 mb-4">{{ $property->formatted_price }}</p>
            
            <div class="space-y-3 text-sm border-t border-slate-700 pt-4">
                <div class="flex items-start">
                    <i data-feather="map-pin" class="w-4 h-4 mr-2 text-slate-500 mt-0.5"></i>
                    <div>
                        <p class="text-white">{{ $property->city ?? 'Ciudad no especificada' }}</p>
                        <p class="text-slate-400">{{ $property->sector ?? '' }} {{ $property->address ?? '' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card p-6">
            <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Agente Asignado</h3>
            @if($property->agent)
            <div class="flex items-center">
                <img src="{{ $property->agent->photo_url }}" class="w-10 h-10 rounded-full mr-3 border border-slate-700">
                <div>
                    <p class="font-medium text-white">{{ $property->agent->name }}</p>
                    <p class="text-xs text-slate-400">{{ $property->agent->phone ?? $property->agent->email }}</p>
                </div>
            </div>
            @else
            <p class="text-slate-500 text-sm italic">Sin agente asignado (Global)</p>
            @endif
        </div>
        
        <div class="card p-6">
            <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Leads Interesados</h3>
            @if($property->leads->count() > 0)
            <div class="space-y-3">
                @foreach($property->leads as $lead)
                <div class="flex justify-between items-center bg-slate-800/50 p-2 rounded">
                    <a href="{{ route('leads.show', $lead) }}" class="text-sm text-indigo-400 hover:underline">{{ $lead->full_name }}</a>
                    <span class="text-[10px] px-1.5 py-0.5 rounded border" style="background-color: {{ $lead->stage->color }}20; color: {{ $lead->stage->color }}; border-color: {{ $lead->stage->color }}40;">
                        {{ $lead->stage->name }}
                    </span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-slate-500 text-sm italic">No hay leads asociados a esta propiedad.</p>
            @endif
        </div>
    </div>
</div>
@endsection
