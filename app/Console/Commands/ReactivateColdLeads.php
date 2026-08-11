<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Lead;
use App\Models\LeadStage;
use App\Models\Task;
use App\Models\AutomationFlow;
use App\Models\AutomationLog;
use Illuminate\Console\Command;

class ReactivateColdLeads extends Command
{
    protected $signature   = 'crm:reactivate-cold-leads {--days=15 : Days without activity to consider a lead cold}';
    protected $description = 'Flujo 3: Reactivar leads sin actividad durante N días (por defecto 15)';

    public function handle(): void
    {
        $days = (int) $this->option('days');
        $this->info("🔄 Buscando leads fríos (sin actividad hace {$days} días)...");

        $companies = Company::where('active', true)->get();
        $total = 0;

        foreach ($companies as $company) {
            $coldLeads = Lead::forCompany($company->id)
                ->cold($days)
                ->with('stage', 'agent.user')
                ->get();

            if ($coldLeads->isEmpty()) continue;

            $flow = AutomationFlow::where('company_id', $company->id)
                ->where('slug', 'reactivacion_leads_frios')
                ->where('active', true)
                ->first();

            // Obtener etapa "Contactado"
            $contactedStage = LeadStage::where('company_id', $company->id)
                ->where('slug', 'contactado')
                ->first();

            foreach ($coldLeads as $lead) {
                // Mensaje de reactivación
                $reactivationMessage = "Hola {$lead->first_name}, espero que estés muy bien. "
                    . "Quería retomar el contacto contigo sobre tu interés en propiedades. "
                    . "¿Sigues interesado/a? Tenemos nuevas opciones que podrían interesarte. 🏡";

                $assignedTo = $lead->agent?->user_id ?? $company->users()->where('role', 'admin')->first()?->id;

                // Crear tarea de reactivación
                Task::create([
                    'company_id'       => $company->id,
                    'lead_id'          => $lead->id,
                    'assigned_to'      => $assignedTo,
                    'created_by'       => null,
                    'title'            => "Reactivar: {$lead->full_name}",
                    'description'      => "Lead sin actividad por más de {$days} días. Reactivar con mensaje personalizado.",
                    'message_template' => $reactivationMessage,
                    'priority'         => 'high',
                    'status'           => 'pending',
                    'type'             => 'whatsapp',
                    'due_date'         => now()->addDay(),
                    'automated'        => true,
                    'automation_flow'  => 'reactivacion_leads_frios',
                ]);

                // Mover a etapa "Contactado"
                if ($contactedStage && $lead->lead_stage_id !== $contactedStage->id) {
                    $fromStage = $lead->stage->name;
                    $lead->update(['lead_stage_id' => $contactedStage->id]);
                    $lead->logActivity('stage_change',
                        "🔄 Automatización: Lead reactivado después de {$days} días sin actividad.",
                        null,
                        ['from_stage' => $fromStage, 'to_stage' => $contactedStage->name]
                    );
                }

                if ($flow) {
                    AutomationLog::create([
                        'automation_flow_id' => $flow->id,
                        'lead_id'            => $lead->id,
                        'status'             => 'completed',
                        'notes'              => "Lead reactivado. Tarea creada y movido a 'Contactado'.",
                    ]);
                }

                $total++;
            }
        }

        $this->info("✅ Procesados {$total} leads fríos.");
    }
}
