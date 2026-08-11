<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Models\Task;
use App\Models\AutomationFlow;
use App\Models\AutomationLog;
use App\Models\WhatsappTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessVisitFollowup implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private int $leadId,
        private int $companyId
    ) {}

    public function handle(): void
    {
        $lead = Lead::with('stage', 'company', 'agent')->find($this->leadId);

        if (!$lead) return;

        $flow = AutomationFlow::where('company_id', $this->companyId)
            ->where('slug', 'seguimiento_visita')
            ->where('active', true)
            ->first();

        // Buscar template de seguimiento
        $template = WhatsappTemplate::where('company_id', $this->companyId)
            ->where('category', 'seguimiento')
            ->where('active', true)
            ->first();

        $messageText = $template?->render(['nombre' => $lead->first_name])
            ?? "Hola {$lead->first_name}, fue un placer atenderte. ¿Tienes alguna duda sobre la propiedad que visitamos?";

        $assignedTo = $lead->agent?->user_id ?? $lead->company->users()->where('role', 'admin')->first()?->id;

        Task::create([
            'company_id'      => $lead->company_id,
            'lead_id'         => $lead->id,
            'assigned_to'     => $assignedTo,
            'created_by'      => null,
            'title'           => "Enviar seguimiento a {$lead->full_name}",
            'description'     => "Han pasado 24 horas desde la visita realizada. Enviar mensaje de seguimiento.",
            'message_template' => $messageText,
            'priority'        => 'high',
            'status'          => 'pending',
            'type'            => 'whatsapp',
            'due_date'        => now()->addHours(4),
            'automated'       => true,
            'automation_flow' => 'seguimiento_visita',
        ]);

        $lead->logActivity('system', "📬 Automatización: Tarea de seguimiento post-visita creada (24h después de visita realizada).");

        if ($flow) {
            AutomationLog::create([
                'automation_flow_id' => $flow->id,
                'lead_id'            => $lead->id,
                'status'             => 'completed',
                'notes'              => 'Tarea de seguimiento post-visita creada.',
            ]);
        }
    }
}
