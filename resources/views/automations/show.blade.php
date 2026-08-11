@extends('layouts.app')
@section('title', $automation->name)
@section('content')
<div class="mb-6">
    <a href="{{ route('automations.index') }}" class="text-slate-400 hover:text-white text-sm flex items-center"><i data-feather="arrow-left" class="w-4 h-4 mr-2"></i> Volver</a>
    <h2 class="text-2xl font-bold text-white mt-2">{{ $automation->name }}</h2>
    <p class="text-slate-400 text-sm">{{ $automation->description }}</p>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-800 border-b border-slate-700 text-slate-300">
                <tr>
                    <th class="px-6 py-4 font-semibold">Fecha</th>
                    <th class="px-6 py-4 font-semibold">Lead</th>
                    <th class="px-6 py-4 font-semibold">Estado</th>
                    <th class="px-6 py-4 font-semibold">Notas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($logs as $log)
                <tr class="hover:bg-slate-800/50">
                    <td class="px-6 py-3 text-slate-400">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-3">
                        @if($log->lead)
                        <a href="{{ route('leads.show', $log->lead) }}" class="text-indigo-400 hover:underline">{{ $log->lead->full_name }}</a>
                        @else <span class="text-slate-500">Eliminado</span> @endif
                    </td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-1 rounded text-xs {{ $log->status == 'completed' ? 'bg-emerald-500/20 text-emerald-400' : ($log->status == 'skipped' ? 'bg-amber-500/20 text-amber-400' : 'bg-red-500/20 text-red-400') }}">
                            {{ ucfirst($log->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-3 text-slate-300 text-xs">{{ $log->notes ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-slate-500">Sin ejecuciones registradas aún.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-800">{{ $logs->links() }}</div>
</div>
@endsection
