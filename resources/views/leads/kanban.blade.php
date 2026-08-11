@extends('layouts.app')

@section('title', 'Pipeline Kanban')

@push('styles')
<style>
    .kanban-board {
        display: flex;
        overflow-x: auto;
        padding-bottom: 1rem;
        height: calc(100vh - 12rem);
    }
    .kanban-column {
        min-width: 320px;
        width: 320px;
        background-color: #1e293b;
        border-radius: 0.5rem;
        margin-right: 1rem;
        display: flex;
        flex-direction: column;
        border-top: 4px solid var(--column-color);
    }
    .kanban-column-header {
        padding: 1rem;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #334155;
    }
    .kanban-cards {
        flex: 1;
        overflow-y: auto;
        padding: 0.75rem;
        min-height: 150px;
    }
    .kanban-card {
        background-color: #0f172a;
        border: 1px solid #334155;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 0.75rem;
        cursor: grab;
        transition: transform 0.1s, box-shadow 0.1s;
    }
    .kanban-card:hover {
        border-color: #475569;
    }
    .kanban-card:active {
        cursor: grabbing;
    }
    .kanban-card.ui-sortable-helper {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
        transform: rotate(2deg);
    }
    .kanban-placeholder {
        background-color: #334155;
        border: 2px dashed #475569;
        border-radius: 0.5rem;
        margin-bottom: 0.75rem;
        visibility: visible !important;
    }
</style>
@endpush

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">Pipeline de Ventas</h2>
        <p class="text-slate-400 text-sm">Gestiona tus leads arrastrándolos entre las diferentes etapas.</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('leads.index') }}" class="btn-secondary flex items-center">
            <i data-feather="list" class="w-4 h-4 mr-2"></i> Vista Lista
        </a>
        <a href="{{ route('leads.create') }}" class="btn-primary flex items-center">
            <i data-feather="plus" class="w-4 h-4 mr-2"></i> Nuevo Lead
        </a>
    </div>
</div>

<div class="kanban-board" id="kanban-board">
    @foreach($stages as $stage)
        @php $stageLeads = $leadsByStage[$stage->id] ?? collect(); @endphp
        
        <div class="kanban-column flex-shrink-0" data-stage-id="{{ $stage->id }}" style="--column-color: {{ $stage->color }}">
            <div class="kanban-column-header text-white">
                <div class="flex items-center">
                    <i data-feather="{{ $stage->icon }}" class="w-4 h-4 mr-2" style="color: {{ $stage->color }}"></i>
                    {{ $stage->name }}
                </div>
                <span class="bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full font-medium" id="count-{{ $stage->id }}">
                    {{ $stageLeads->count() }}
                </span>
            </div>
            
            <div class="kanban-cards sortable-column" data-stage-id="{{ $stage->id }}">
                @foreach($stageLeads as $lead)
                    <div class="kanban-card" data-lead-id="{{ $lead->id }}">
                        <div class="flex justify-between items-start mb-2">
                            <a href="{{ route('leads.show', $lead) }}" class="font-medium text-white hover:text-indigo-400 transition-colors">
                                {{ $lead->full_name }}
                            </a>
                            @if($lead->days_since_last_activity > 10)
                                <span class="w-2 h-2 rounded-full bg-red-500 mt-1.5" title="Lead frío ({{ $lead->days_since_last_activity }} días sin actividad)"></span>
                            @endif
                        </div>
                        
                        <div class="text-xs text-slate-400 mb-3 line-clamp-1">
                            @if($lead->property_type !== 'cualquiera')
                                {{ ucfirst($lead->property_type) }} en {{ ucfirst($lead->interest_type) }}
                            @else
                                Interesado en {{ ucfirst($lead->interest_type) }}
                            @endif
                            @if($lead->budget_max)
                                • {{ $lead->currency }} {{ number_format($lead->budget_max, 0) }}
                            @endif
                        </div>
                        
                        <div class="flex items-center justify-between mt-3 pt-3 border-t border-slate-800">
                            <div class="flex items-center">
                                @if($lead->agent)
                                    <img src="{{ $lead->agent->photo_url }}" alt="{{ $lead->agent->name }}" class="w-6 h-6 rounded-full" title="{{ $lead->agent->name }}">
                                @else
                                    <div class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-[10px] text-slate-300" title="Sin asignar">
                                        SA
                                    </div>
                                @endif
                                <span class="text-[10px] text-slate-500 ml-2">
                                    <i data-feather="clock" class="inline w-3 h-3 mr-0.5"></i> 
                                    {{ $lead->updated_at->diffForHumans(null, true, true) }}
                                </span>
                            </div>
                            
                            <!-- Botón de WhatsApp rápido -->
                            @if($lead->phone || $lead->phone_whatsapp)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->phone_whatsapp ?? $lead->phone) }}" target="_blank" class="text-emerald-500 hover:text-emerald-400" title="Contactar por WhatsApp">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

@endsection

@push('scripts')
<!-- jQuery UI for Sortable -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<!-- Touch punch para que funcione en móviles -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>

<script>
    $(document).ready(function() {
        
        $(".sortable-column").sortable({
            connectWith: ".sortable-column",
            placeholder: "kanban-placeholder",
            forcePlaceholderSize: true,
            tolerance: "pointer",
            start: function(event, ui) {
                ui.item.addClass('dragging');
                ui.placeholder.height(ui.item.outerHeight());
            },
            stop: function(event, ui) {
                ui.item.removeClass('dragging');
            },
            receive: function(event, ui) {
                // Cuando un card es soltado en una nueva columna
                const leadId = ui.item.data('lead-id');
                const newStageId = $(this).data('stage-id');
                const oldStageId = ui.sender.data('stage-id');
                
                // Actualizar contadores visuales inmediatamente
                updateCounters(oldStageId, newStageId);
                
                // Petición AJAX
                $.ajax({
                    url: `/leads/${leadId}/stage`,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        stage_id: newStageId
                    },
                    success: function(response) {
                        // Toast notification success
                        showToast('Etapa actualizada exitosamente', 'success');
                    },
                    error: function(xhr) {
                        // Revertir a la columna anterior si hay error
                        $(ui.sender).sortable('cancel');
                        updateCounters(newStageId, oldStageId);
                        showToast('Error al actualizar etapa', 'error');
                    }
                });
            }
        }).disableSelection();
        
        function updateCounters(oldId, newId) {
            const oldCounter = $(`#count-${oldId}`);
            const newCounter = $(`#count-${newId}`);
            oldCounter.text(parseInt(oldCounter.text()) - 1);
            newCounter.text(parseInt(newCounter.text()) + 1);
        }
        
        function showToast(message, type) {
            const color = type === 'success' ? 'bg-emerald-500' : 'bg-red-500';
            const html = `
                <div class="fixed bottom-4 right-4 ${color} text-white px-4 py-2 rounded shadow-lg z-50 animate-bounce">
                    ${message}
                </div>
            `;
            const toast = $(html).appendTo('body');
            setTimeout(() => {
                toast.fadeOut(300, function() { $(this).remove(); });
            }, 3000);
        }
    });
</script>
@endpush
