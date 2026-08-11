@extends('layouts.app')

@section('title', 'Propiedades')

@section('content')

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">Propiedades</h2>
        <p class="text-slate-400 text-sm">Inventario de casas, apartamentos, villas, naves y terrenos.</p>
    </div>
    <div class="mt-4 md:mt-0">
        <a href="{{ route('properties.create') }}" class="btn-primary flex items-center">
            <i data-feather="plus" class="w-4 h-4 mr-2"></i> Nueva Propiedad
        </a>
    </div>
</div>

<!-- Filtros -->
<div class="card p-4 mb-6">
    <form action="{{ route('properties.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-slate-400 mb-1">Buscar</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Código, título o dirección..." class="form-input text-sm">
        </div>
        
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Tipo</label>
            <select name="type" class="form-input text-sm">
                <option value="">Todos los tipos</option>
                @foreach($types as $key => $label)
                <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Operación</label>
            <select name="operation" class="form-input text-sm">
                <option value="">Todas</option>
                @foreach($operations as $key => $label)
                <option value="{{ $key }}" {{ request('operation') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="flex space-x-2">
            <button type="submit" class="btn-primary flex-1 flex justify-center items-center">
                <i data-feather="search" class="w-4 h-4 mr-2"></i> Filtrar
            </button>
            <a href="{{ route('properties.index') }}" class="btn-secondary flex items-center justify-center" title="Limpiar">
                <i data-feather="x" class="w-4 h-4"></i>
            </a>
        </div>
    </form>
</div>

<!-- Grid de Propiedades -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($properties as $property)
    <div class="card overflow-hidden flex flex-col transition-transform hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-500/10 hover:border-indigo-500/30">
        <!-- Imagen -->
        <div class="h-48 relative bg-slate-800">
            @if($property->main_image)
                <img src="{{ $property->main_image }}" class="w-full h-full object-cover" alt="{{ $property->title }}">
            @else
                <div class="w-full h-full flex items-center justify-center text-slate-600">
                    <i data-feather="image" class="w-12 h-12"></i>
                </div>
            @endif
            
            <div class="absolute top-3 right-3 flex space-x-2">
                <span class="px-2 py-1 bg-slate-900/80 backdrop-blur-sm text-white text-xs font-semibold rounded shadow-sm border border-slate-700/50">
                    {{ $property->operation_name }}
                </span>
                <span class="px-2 py-1 
                    @if($property->status == 'available') bg-emerald-500/90 text-white
                    @elseif($property->status == 'reserved') bg-amber-500/90 text-white
                    @else bg-slate-600/90 text-white @endif 
                    text-xs font-semibold rounded shadow-sm">
                    {{ \App\Models\Property::$statuses[$property->status] ?? $property->status }}
                </span>
            </div>
            
            @if($property->code)
            <div class="absolute bottom-3 left-3 px-2 py-1 bg-slate-900/80 backdrop-blur-sm text-indigo-300 text-xs font-mono rounded shadow-sm border border-slate-700/50">
                #{{ $property->code }}
            </div>
            @endif
        </div>
        
        <!-- Contenido -->
        <div class="p-5 flex-1 flex flex-col">
            <div class="text-xs text-indigo-400 font-medium mb-1 uppercase tracking-wider">{{ $property->type_name }}</div>
            <h3 class="text-lg font-bold text-white mb-2 line-clamp-1">
                <a href="{{ route('properties.show', $property) }}" class="hover:text-indigo-400 transition-colors">
                    {{ $property->title }}
                </a>
            </h3>
            
            <div class="text-sm text-slate-400 mb-4 line-clamp-2 min-h-[40px] flex-1">
                <i data-feather="map-pin" class="inline w-3 h-3 mr-1 text-slate-500"></i>
                {{ $property->city ? $property->city . ', ' : '' }}{{ $property->sector ?? $property->address ?? 'Sin dirección' }}
            </div>
            
            <!-- Features -->
            <div class="grid grid-cols-3 gap-2 py-3 border-y border-slate-800 mb-4">
                @if(in_array($property->type, ['casa', 'apartamento', 'villa']))
                <div class="flex items-center text-slate-300 text-sm" title="Habitaciones">
                    <i data-feather="grid" class="w-4 h-4 mr-1.5 text-slate-500"></i> {{ $property->bedrooms ?? '-' }}
                </div>
                <div class="flex items-center text-slate-300 text-sm" title="Baños">
                    <i data-feather="droplet" class="w-4 h-4 mr-1.5 text-slate-500"></i> {{ $property->bathrooms ?? '-' }}
                </div>
                @endif
                <div class="flex items-center text-slate-300 text-sm" title="Área">
                    <i data-feather="maximize" class="w-4 h-4 mr-1.5 text-slate-500"></i> {{ $property->area_total ?? $property->area_construction ?? '-' }} m²
                </div>
            </div>
            
            <!-- Precio y Agente -->
            <div class="flex justify-between items-end mt-auto">
                <div>
                    <div class="text-xs text-slate-500 mb-0.5">Precio</div>
                    <div class="text-lg font-bold text-emerald-400">{{ $property->formatted_price }}</div>
                </div>
                @if($property->agent)
                <div class="text-right">
                    <img src="{{ $property->agent->photo_url }}" alt="{{ $property->agent->name }}" class="w-8 h-8 rounded-full border border-slate-700" title="{{ $property->agent->name }}">
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full card p-12 text-center">
        <div class="inline-flex w-16 h-16 rounded-full bg-slate-800 items-center justify-center text-slate-500 mb-4">
            <i data-feather="home" class="w-8 h-8"></i>
        </div>
        <h3 class="text-xl font-medium text-white mb-2">No hay propiedades</h3>
        <p class="text-slate-400 mb-6">Agrega tu primera propiedad al inventario o intenta con otros filtros.</p>
        <a href="{{ route('properties.create') }}" class="btn-primary inline-flex">
            Crear Propiedad
        </a>
    </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $properties->links() }}
</div>

@endsection
