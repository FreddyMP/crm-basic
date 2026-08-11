<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Models\Task;
use App\Models\AutomationFlow;
use App\Models\AutomationLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessLeadNewAlert implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private int $leadId,
        private int $companyId
    ) {}

    public function handle(): void
    {
        $lead = Lead::with('stage', 'company')->find($this->leadId);

        if (!$lead) return;

        $flow = AutomationFlow::where('company_id', $this->companyId)
            ->where('slug', 'alerta_nuevo_lead')
            ->where('active', true)
            ->first();

        // Si la etapa ya no es "Nuevo Lead", terminamos
        if ($lead->stage->slug !== 'nuevo_lead') {
            if ($flow) {
                AutomationLog::create([
                    'automation_flow_id' => $flow->id,
                    'lead_id'            => $lead->id,
                    'status'             => 'skipped',
                    'notes'              => 'Lead ya fue contactado antes de la alerta.',
                ]);
            }
            return;
        }

        // Crear tarea urgente
        $assignedTo = $lead->agent?->user_id ?? $lead->company->users()->where('role', 'admin')->first()?->id;

        Task::create([
            'company_id'      => $lead->company_id,
            'lead_id'         => $lead->id,
            'assigned_to'     => $assignedTo,
            'created_by'      => null,
            'title'           => "Contactar urgente: {$lead->full_name}",
            'description'     => "El lead {$lead->full_name} lleva 1 hora en estado 'Nuevo Lead' sin ser contactado.",
            'priority'        => 'urgent',
            'status'          => 'pending',
            'type'            => 'call',
            'due_date'        => now()->addHours(2),
            'automated'       => true,
            'automation_flow' => 'alerta_nuevo_lead',
        ]);

        $lead->logActivity('system', "⚡ Automatización: Tarea de contacto urgente creada por inactividad de 1 hora.");

        if ($flow) {
            AutomationLog::create([
                'automation_flow_id' => $flow->id,
                'lead_id'            => $lead->id,
                'status'             => 'completed',
                'notes'              => 'Tarea de contacto urgente creada.',
            ]);
        }
    }
}
