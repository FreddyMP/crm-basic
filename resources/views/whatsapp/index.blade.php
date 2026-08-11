@extends('layouts.app')
@section('title', 'WhatsApp')
@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-white">WhatsApp</h2>
    <p class="text-slate-400 text-sm">Centro de mensajería preparado para integración con WhatsApp Business API.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Sessions -->
    <div class="space-y-6">
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                <i data-feather="phone" class="w-5 h-5 mr-2 text-emerald-400"></i> Conexiones
            </h3>
            @forelse($sessions as $session)
            <div class="p-3 bg-slate-800/50 rounded-lg mb-3 border border-slate-700/50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-white">{{ $session->name }}</p>
                        <p class="text-xs text-slate-400">{{ $session->phone_number }}</p>
                    </div>
                    <span class="w-2.5 h-2.5 rounded-full {{ $session->is_connected ? 'bg-emerald-400' : 'bg-red-400' }}" title="{{ $session->status }}"></span>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <div class="w-16 h-16 mx-auto rounded-full bg-slate-800 flex items-center justify-center text-slate-500 mb-3">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                </div>
                <p class="text-sm text-slate-400 mb-3">Sin conexiones configuradas</p>
                <p class="text-xs text-slate-500">Para conectar WhatsApp, configure las credenciales de la API en el archivo .env</p>
            </div>
            @endforelse
        </div>

        <div class="card p-6">
            <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                <i data-feather="file-text" class="w-5 h-5 mr-2 text-amber-400"></i> Plantillas
            </h3>
            @forelse($templates as $template)
            <div class="p-3 bg-slate-800/50 rounded-lg mb-3 border border-slate-700/50">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-sm font-medium text-white">{{ $template->name }}</p>
                    <span class="text-[10px] px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-400">{{ $template->category }}</span>
                </div>
                <p class="text-xs text-slate-400 line-clamp-3 whitespace-pre-line">{{ $template->body }}</p>
            </div>
            @empty
            <p class="text-sm text-slate-500 italic">Sin plantillas.</p>
            @endforelse
        </div>
    </div>

    <!-- Messages -->
    <div class="lg:col-span-2">
        <div class="card flex flex-col" style="height: 600px;">
            <div class="p-4 border-b border-slate-700 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i data-feather="message-circle" class="w-5 h-5 mr-2 text-emerald-400"></i> Mensajes Recientes
                </h3>
                <span class="text-xs text-slate-500">{{ $recentMessages->count() }} mensajes</span>
            </div>
            
            <div class="flex-1 overflow-y-auto p-4 space-y-4">
                @forelse($recentMessages as $msg)
                <div class="flex {{ $msg->is_outbound ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[75%] {{ $msg->is_outbound ? 'bg-indigo-600/30 border-indigo-500/30' : 'bg-slate-800 border-slate-700' }} rounded-xl p-3 border">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[10px] font-medium {{ $msg->is_outbound ? 'text-indigo-300' : 'text-emerald-300' }}">
                                {{ $msg->is_outbound ? ($msg->user?->name ?? 'Sistema') : $msg->from_number }}
                            </span>
                            @if($msg->lead)
                            <a href="{{ route('leads.show', $msg->lead) }}" class="text-[10px] text-slate-500 hover:text-indigo-400">→ {{ $msg->lead->full_name }}</a>
                            @endif
                        </div>
                        <p class="text-sm text-slate-200">{{ $msg->body }}</p>
                        <div class="flex items-center justify-end gap-2 mt-1">
                            <span class="text-[9px] text-slate-500">{{ $msg->created_at->format('d/m H:i') }}</span>
                            @if($msg->is_outbound)
                            <span class="text-[9px] {{ $msg->status == 'read' ? 'text-blue-400' : 'text-slate-500' }}">
                                {{ $msg->status == 'read' ? '✓✓' : ($msg->status == 'delivered' ? '✓✓' : '✓') }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="flex items-center justify-center h-full">
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto rounded-full bg-slate-800 flex items-center justify-center text-slate-500 mb-3">
                            <i data-feather="message-circle" class="w-8 h-8"></i>
                        </div>
                        <p class="text-slate-400">No hay mensajes aún.</p>
                        <p class="text-xs text-slate-500 mt-1">Los mensajes aparecerán aquí cuando conectes WhatsApp.</p>
                    </div>
                </div>
                @endforelse
            </div>

            <div class="p-4 border-t border-slate-700">
                <div class="flex gap-2">
                    <input type="text" placeholder="Escribe un mensaje..." class="form-input flex-1 text-sm" disabled title="Conecta WhatsApp para enviar mensajes">
                    <button class="btn-primary px-4 opacity-50 cursor-not-allowed" disabled>
                        <i data-feather="send" class="w-4 h-4"></i>
                    </button>
                </div>
                <p class="text-[10px] text-slate-600 mt-2 text-center">⚠️ Conecta tu API de WhatsApp Business para habilitar el envío de mensajes</p>
            </div>
        </div>
    </div>
</div>
@endsection
