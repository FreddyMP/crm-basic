@extends('layouts.app')
@section('title', 'Editar: ' . $property->title)
@section('content')

<div class="mb-6">
    <a href="{{ route('properties.show', $property) }}" class="text-slate-400 hover:text-white text-sm flex items-center">
        <i data-feather="arrow-left" class="w-4 h-4 mr-2"></i> Volver a la propiedad
    </a>
    <h2 class="text-2xl font-bold text-white mt-2">Editar Propiedad</h2>
</div>

<form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 space-y-6">
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Información General</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Título *</label>
                        <input type="text" name="title" value="{{ old('title', $property->title) }}" required class="form-input">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Tipo *</label>
                            <select name="type" required class="form-input">
                                @foreach($types as $key => $label)
                                <option value="{{ $key }}" {{ old('type', $property->type) == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Operación *</label>
                            <select name="operation" required class="form-input">
                                @foreach($operations as $key => $label)
                                <option value="{{ $key }}" {{ old('operation', $property->operation) == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Precio</label>
                            <div class="flex">
                                <select name="currency" class="form-input rounded-r-none border-r-0 w-24">
                                    <option value="DOP" {{ $property->currency == 'DOP' ? 'selected' : '' }}>DOP</option>
                                    <option value="USD" {{ $property->currency == 'USD' ? 'selected' : '' }}>USD</option>
                                    <option value="EUR" {{ $property->currency == 'EUR' ? 'selected' : '' }}>EUR</option>
                                </select>
                                <input type="number" name="price" value="{{ old('price', $property->price) }}" step="0.01" class="form-input rounded-l-none flex-1">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Código / Referencia</label>
                            <input type="text" name="code" value="{{ old('code', $property->code) }}" class="form-input">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Descripción</label>
                        <textarea name="description" rows="5" class="form-input">{{ old('description', $property->description) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Rest of form fields (same as create but populated) -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Ubicación</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-300 mb-1">Dirección</label>
                        <input type="text" name="address" value="{{ old('address', $property->address) }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Ciudad</label>
                        <input type="text" name="city" value="{{ old('city', $property->city) }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Sector</label>
                        <input type="text" name="sector" value="{{ old('sector', $property->sector) }}" class="form-input">
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Características</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Habitaciones</label>
                        <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" class="form-input" min="0">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Baños</label>
                        <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" class="form-input" min="0" step="0.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Parqueos</label>
                        <input type="number" name="parking" value="{{ old('parking', $property->parking) }}" class="form-input" min="0">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Año Const.</label>
                        <input type="number" name="year_built" value="{{ old('year_built', $property->year_built) }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Área Total (m²)</label>
                        <input type="number" name="area_total" value="{{ old('area_total', $property->area_total) }}" class="form-input" step="0.01">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Área Const. (m²)</label>
                        <input type="number" name="area_construction" value="{{ old('area_construction', $property->area_construction) }}" class="form-input" step="0.01">
                    </div>
                </div>
                
                <h4 class="text-sm font-medium text-slate-300 mb-3 border-t border-slate-700 pt-4">Amenidades</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <label class="flex items-center space-x-2 text-sm text-slate-400">
                        <input type="checkbox" name="has_pool" value="1" {{ old('has_pool', $property->has_pool) ? 'checked' : '' }} class="rounded border-slate-600 bg-slate-800 text-indigo-500">
                        <span>Piscina</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm text-slate-400">
                        <input type="checkbox" name="has_garden" value="1" {{ old('has_garden', $property->has_garden) ? 'checked' : '' }} class="rounded border-slate-600 bg-slate-800 text-indigo-500">
                        <span>Jardín</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm text-slate-400">
                        <input type="checkbox" name="has_terrace" value="1" {{ old('has_terrace', $property->has_terrace) ? 'checked' : '' }} class="rounded border-slate-600 bg-slate-800 text-indigo-500">
                        <span>Terraza/Balcón</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm text-slate-400">
                        <input type="checkbox" name="furnished" value="1" {{ old('furnished', $property->furnished) ? 'checked' : '' }} class="rounded border-slate-600 bg-slate-800 text-indigo-500">
                        <span>Amueblado</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Estado y Asignación</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Estado</label>
                        <select name="status" class="form-input">
                            @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ old('status', $property->status) == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Agente Asignado</label>
                        <select name="agent_id" class="form-input">
                            <option value="">Sin asignar (Global)</option>
                            @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ old('agent_id', $property->agent_id) == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="flex items-center space-x-2 text-sm text-slate-300 pt-2">
                        <input type="checkbox" name="featured" value="1" {{ old('featured', $property->featured) ? 'checked' : '' }} class="rounded border-slate-600 bg-slate-800 text-indigo-500">
                        <span>Propiedad Destacada</span>
                    </label>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Imágenes Actuales</h3>
                @if(!empty($property->images))
                <div class="grid grid-cols-2 gap-2 mb-4">
                    @foreach($property->images as $path)
                    <div class="relative group h-24 rounded bg-slate-800 overflow-hidden">
                        <img src="{{ Storage::url($path) }}" class="w-full h-full object-cover">
                        <label class="absolute inset-0 bg-red-500/80 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                            <input type="checkbox" name="remove_images[]" value="{{ $path }}" class="hidden">
                            <span class="text-white text-xs font-medium"><i data-feather="trash-2" class="w-4 h-4 mb-1 mx-auto"></i> Eliminar</span>
                        </label>
                    </div>
                    @endforeach
                </div>
                <p class="text-xs text-amber-400 mb-4 bg-amber-500/10 p-2 rounded">Haz clic en una imagen para marcarla para eliminar (se borrará al guardar).</p>
                @endif
                
                <h3 class="text-sm font-medium text-slate-300 mb-2 border-t border-slate-700 pt-4">Nuevas Imágenes</h3>
                <input type="file" name="images[]" multiple accept="image/*" class="form-input text-sm">
            </div>

            <button type="submit" class="btn-primary w-full py-3"><i data-feather="save" class="w-4 h-4 mr-2 inline"></i> Guardar Cambios</button>
        </div>
    </div>
</form>
@endsection
