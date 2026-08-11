@extends('layouts.app')

@section('title', 'Dashboard')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Configuración global de Chart.js para Dark Mode
    Chart.defaults.color = '#94a3b8';
    Chart.defaults.borderColor = '#334155';
</script>
@endpush

@section('content')

<!-- KPIs -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="card p-6 border-l-4 border-l-indigo-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-400">Total Leads</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $totalLeads }}</p>
            </div>
            <div class="w-12 h-12 bg-indigo-500/20 rounded-full flex items-center justify-center text-indigo-400">
                <i data-feather="users"></i>
            </div>
        </div>
        <p class="text-xs text-slate-500 mt-4"><span class="text-emerald-400">{{ $leadsThisMonth }}</span> nuevos este mes</p>
    </div>

    <div class="card p-6 border-l-4 border-l-amber-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-400">Nuevos Leads</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $leadsNewStage }}</p>
            </div>
            <div class="w-12 h-12 bg-amber-500/20 rounded-full flex items-center justify-center text-amber-400">
                <i data-feather="star"></i>
            </div>
        </div>
        <p class="text-xs text-slate-500 mt-4">Esperando primer contacto</p>
    </div>

    <div class="card p-6 border-l-4 border-l-emerald-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-400">Tasa de Conversión</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $conversionRate }}%</p>
            </div>
            <div class="w-12 h-12 bg-emerald-500/20 rounded-full flex items-center justify-center text-emerald-400">
                <i data-feather="trending-up"></i>
            </div>
        </div>
        <p class="text-xs text-slate-500 mt-4">{{ $leadsWon }} ganados de {{ $totalLeads }}</p>
    </div>

    <div class="card p-6 border-l-4 border-l-red-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-400">Leads Fríos</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $coldLeads }}</p>
            </div>
            <div class="w-12 h-12 bg-red-500/20 rounded-full flex items-center justify-center text-red-400">
                <i data-feather="thermometer"></i>
            </div>
        </div>
        <p class="text-xs text-slate-500 mt-4">Sin actividad en 15+ días</p>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Left Column (Charts) -->
    <div class="lg:col-span-2 space-y-8">
        
        <!-- Pipeline Funnel Chart -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Pipeline de Ventas</h3>
            <div class="h-64 relative">
                <canvas id="pipelineChart"></canvas>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Properties Chart -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Leads por Tipo de Propiedad</h3>
                <div class="h-64 relative flex justify-center">
                    <canvas id="propertiesChart"></canvas>
                </div>
            </div>

            <!-- Agents Performance -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Top Agentes</h3>
                <div class="space-y-4">
                    @forelse($leadsByAgent as $agent)
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-sm font-medium text-slate-300">{{ $agent->name }}</span>
                            <span class="text-xs text-slate-400">{{ $agent->leads_count }} leads</span>
                        </div>
                        <div class="w-full bg-slate-800 rounded-full h-2">
                            <div class="bg-indigo-500 h-2 rounded-full" style="width: {{ $totalLeads > 0 ? ($agent->leads_count / $totalLeads) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-slate-500 italic">No hay datos suficientes.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column (Tasks & Feed) -->
    <div class="space-y-8">
        
        <!-- Tasks -->
        <div class="card p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-white">Mis Tareas</h3>
                @if($overdueTasksCount > 0)
                <span class="bg-red-500/20 text-red-400 text-xs px-2 py-1 rounded border border-red-500/30">
                    {{ $overdueTasksCount }} vencidas
                </span>
                @endif
            </div>
            
            <div class="space-y-3">
                @forelse($myTasks as $task)
                <div class="bg-slate-800/50 p-3 rounded-lg border border-slate-700/50 flex items-start gap-3">
                    <div class="pt-0.5">
                        <form action="{{ route('tasks.complete', $task) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-5 h-5 rounded border border-slate-500 flex items-center justify-center hover:bg-emerald-500 hover:border-emerald-500 text-transparent hover:text-white transition-colors">
                                <i data-feather="check" class="w-3 h-3"></i>
                            </button>
                        </form>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ $task->title }}</p>
                        @if($task->lead)
                        <p class="text-xs text-slate-400 truncate">Lead: <a href="{{ route('leads.show', $task->lead) }}" class="text-indigo-400 hover:underline">{{ $task->lead->full_name }}</a></p>
                        @endif
                        
                        <div class="flex items-center gap-2 mt-2">
                            @if($task->due_date)
                            <span class="text-[10px] px-1.5 py-0.5 rounded {{ $task->is_overdue ? 'bg-red-500/20 text-red-400' : 'bg-slate-700 text-slate-300' }}">
                                {{ $task->due_date->format('d M') }}
                            </span>
                            @endif
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-{{ \App\Models\Task::$priorities[$task->priority]['color'] === '#ef4444' ? 'red' : (\App\Models\Task::$priorities[$task->priority]['color'] === '#f97316' ? 'orange' : (\App\Models\Task::$priorities[$task->priority]['color'] === '#f59e0b' ? 'amber' : 'slate')) }}-500/20 text-{{ \App\Models\Task::$priorities[$task->priority]['color'] === '#ef4444' ? 'red' : (\App\Models\Task::$priorities[$task->priority]['color'] === '#f97316' ? 'orange' : (\App\Models\Task::$priorities[$task->priority]['color'] === '#f59e0b' ? 'amber' : 'slate')) }}-400">
                                {{ \App\Models\Task::$priorities[$task->priority]['label'] }}
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-6">
                    <div class="inline-flex w-12 h-12 rounded-full bg-slate-800 items-center justify-center text-slate-500 mb-3">
                        <i data-feather="check-circle"></i>
                    </div>
                    <p class="text-sm text-slate-400">¡Todo al día! No tienes tareas pendientes.</p>
                </div>
                @endforelse
            </div>
            @if($myTasks->count() > 0)
            <div class="mt-4 pt-4 border-t border-slate-800 text-center">
                <a href="{{ route('tasks.index') }}" class="text-sm text-indigo-400 hover:text-indigo-300">Ver todas las tareas</a>
            </div>
            @endif
        </div>

        <!-- Recent Activity Feed -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Actividad Reciente</h3>
            <div class="relative border-l border-slate-700 ml-3 space-y-6">
                @forelse($recentActivity as $activity)
                <div class="relative pl-6">
                    <!-- Timeline Dot -->
                    <div class="absolute -left-3 top-0 w-6 h-6 rounded-full bg-slate-800 border-2 border-slate-900 flex items-center justify-center text-indigo-400">
                        <i data-feather="{{ $activity->icon }}" class="w-3 h-3"></i>
                    </div>
                    
                    <div>
                        <p class="text-sm text-slate-300">
                            @if($activity->user)
                            <span class="font-medium text-white">{{ $activity->user->name }}</span>
                            @else
                            <span class="font-medium text-amber-400">Sistema</span>
                            @endif
                            - {{ $activity->description }}
                        </p>
                        @if($activity->lead)
                        <p class="text-xs text-slate-400 mt-1">Lead: <a href="{{ route('leads.show', $activity->lead) }}" class="text-indigo-400 hover:underline">{{ $activity->lead->full_name }}</a></p>
                        @endif
                        <p class="text-[10px] text-slate-500 mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-500 italic pl-4">No hay actividad reciente.</p>
                @endforelse
            </div>
        </div>
        
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // Pipeline Chart
        const pipelineCtx = document.getElementById('pipelineChart').getContext('2d');
        const stagesData = {!! json_encode($stages->pluck('leads_count')) !!};
        const stagesLabels = {!! json_encode($stages->pluck('name')) !!};
        const stagesColors = {!! json_encode($stages->pluck('color')) !!};
        
        new Chart(pipelineCtx, {
            type: 'bar',
            data: {
                labels: stagesLabels,
                datasets: [{
                    label: 'Leads por Etapa',
                    data: stagesData,
                    backgroundColor: stagesColors,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#1e293b' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Properties Donut Chart
        const propertiesCtx = document.getElementById('propertiesChart').getContext('2d');
        const propData = {!! json_encode(array_values($leadsByPropertyType->toArray())) !!};
        const propLabels = {!! json_encode(array_keys($leadsByPropertyType->toArray())) !!};
        
        // Default colors if empty
        const dataToRender = propData.length > 0 ? propData : [1];
        const labelsToRender = propLabels.length > 0 ? propLabels.map(l => l.charAt(0).toUpperCase() + l.slice(1)) : ['Sin datos'];
        const colorsToRender = propData.length > 0 
            ? ['#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f59e0b', '#10b981']
            : ['#334155'];

        new Chart(propertiesCtx, {
            type: 'doughnut',
            data: {
                labels: labelsToRender,
                datasets: [{
                    data: dataToRender,
                    backgroundColor: colorsToRender,
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { color: '#94a3b8', boxWidth: 12 }
                    }
                }
            }
        });
    });
</script>
@endpush
