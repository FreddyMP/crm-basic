@extends('layouts.app')
@section('title', 'Nueva Propiedad')
@section('content')

<div class="mb-6">
    <a href="{{ route('properties.index') }}" class="text-slate-400 hover:text-white text-sm flex items-center">
        <i data-feather="arrow-left" class="w-4 h-4 mr-2"></i> Volver al inventario
    </a>
    <h2 class="text-2xl font-bold text-white mt-2">Agregar Propiedad</h2>
</div>

<form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        
        <!-- Main Form -->
        <div class="xl:col-span-2 space-y-6">
            
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i data-feather="info" class="w-5 h-5 mr-2 text-indigo-400"></i> Información General
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Título de la propiedad *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required class="form-input" placeholder="Ej: Espectacular apartamento en el centro">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Tipo *</label>
                            <select name="type" required class="form-input">
                                <option value="">Seleccionar...</option>
                                @foreach($types as $key => $label)
                                <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Operación *</label>
                            <select name="operation" required class="form-input">
                                <option value="">Seleccionar...</option>
                                @foreach($operations as $key => $label)
                                <option value="{{ $key }}" {{ old('operation') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Precio</label>
                            <div class="flex">
                                <select name="currency" class="form-input rounded-r-none border-r-0 w-24">
                                    <option value="DOP">DOP</option>
                                    <option value="USD">USD</option>
                                    <option value="EUR">EUR</option>
                                </select>
                                <input type="number" name="price" value="{{ old('price') }}" step="0.01" class="form-input rounded-l-none flex-1">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Código / Referencia</label>
                            <input type="text" name="code" value="{{ old('code') }}" class="form-input" placeholder="Opcional">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Descripción</label>
                        <textarea name="description" rows="5" class="form-input">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i data-feather="map-pin" class="w-5 h-5 mr-2 text-indigo-400"></i> Ubicación
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-300 mb-1">Dirección exacta</label>
                        <input type="text" name="address" value="{{ old('address') }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Ciudad</label>
                        <input type="text" name="city" value="{{ old('city') }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Sector / Barrio</label>
                        <input type="text" name="sector" value="{{ old('sector') }}" class="form-input">
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i data-feather="maximize" class="w-5 h-5 mr-2 text-indigo-400"></i> Características
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Habitaciones</label>
                        <input type="number" name="bedrooms" value="{{ old('bedrooms') }}" class="form-input" min="0">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Baños</label>
                        <input type="number" name="bathrooms" value="{{ old('bathrooms') }}" class="form-input" min="0" step="0.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Parqueos</label>
                        <input type="number" name="parking" value="{{ old('parking') }}" class="form-input" min="0">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Año Const.</label>
                        <input type="number" name="year_built" value="{{ old('year_built') }}" class="form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Área Total (m²)</label>
                        <input type="number" name="area_total" value="{{ old('area_total') }}" class="form-input" step="0.01">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Área Const. (m²)</label>
                        <input type="number" name="area_construction" value="{{ old('area_construction') }}" class="form-input" step="0.01">
                    </div>
                </div>
                
                <h4 class="text-sm font-medium text-slate-300 mb-3 border-t border-slate-700 pt-4">Amenidades</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <label class="flex items-center space-x-2 text-sm text-slate-400">
                        <input type="checkbox" name="has_pool" value="1" {{ old('has_pool') ? 'checked' : '' }} class="rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500">
                        <span>Piscina</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm text-slate-400">
                        <input type="checkbox" name="has_garden" value="1" {{ old('has_garden') ? 'checked' : '' }} class="rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500">
                        <span>Jardín</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm text-slate-400">
                        <input type="checkbox" name="has_terrace" value="1" {{ old('has_terrace') ? 'checked' : '' }} class="rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500">
                        <span>Terraza/Balcón</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm text-slate-400">
                        <input type="checkbox" name="furnished" value="1" {{ old('furnished') ? 'checked' : '' }} class="rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500">
                        <span>Amueblado</span>
                    </label>
                </div>
            </div>

        </div>

        <!-- Sidebar Config -->
        <div class="space-y-6">
            
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Estado y Asignación</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Estado</label>
                        <select name="status" class="form-input">
                            @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ old('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Agente Asignado</label>
                        <select name="agent_id" class="form-input">
                            <option value="">Sin asignar (Global)</option>
                            @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="flex items-center space-x-2 text-sm text-slate-300 pt-2">
                        <input type="checkbox" name="featured" value="1" {{ old('featured') ? 'checked' : '' }} class="rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500">
                        <span>Propiedad Destacada</span>
                    </label>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Imágenes</h3>
                <div class="border-2 border-dashed border-slate-600 rounded-lg p-6 text-center hover:border-indigo-500 transition-colors bg-slate-800/50">
                    <i data-feather="image" class="w-8 h-8 mx-auto text-slate-500 mb-2"></i>
                    <p class="text-sm text-slate-300 mb-1">Sube las fotos de la propiedad</p>
                    <p class="text-xs text-slate-500 mb-4">PNG, JPG, WEBP hasta 5MB</p>
                    
                    <input type="file" name="images[]" id="images" multiple accept="image/*" class="hidden">
                    <label for="images" class="btn-secondary cursor-pointer inline-flex text-sm">
                        Seleccionar Archivos
                    </label>
                </div>
                <div id="image-preview" class="grid grid-cols-3 gap-2 mt-4 hidden">
                    <!-- Previews JS -->
                </div>
            </div>

            <button type="submit" class="btn-primary w-full py-3 flex items-center justify-center">
                <i data-feather="save" class="w-5 h-5 mr-2"></i> Guardar Propiedad
            </button>
        </div>
        
    </div>
</form>

@endsection

@push('scripts')
<script>
    document.getElementById('images').addEventListener('change', function(e) {
        const preview = document.getElementById('image-preview');
        preview.innerHTML = '';
        preview.classList.remove('hidden');
        
        for(let i = 0; i < e.target.files.length; i++) {
            const file = e.target.files[i];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative pt-[100%] rounded overflow-hidden bg-slate-800';
                div.innerHTML = `<img src="${e.target.result}" class="absolute inset-0 w-full h-full object-cover">`;
                preview.appendChild(div);
            }
            
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
