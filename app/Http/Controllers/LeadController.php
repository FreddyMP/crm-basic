<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadStage;
use App\Models\Agent;
use App\Models\Property;
use App\Jobs\ProcessLeadNewAlert;
use App\Jobs\ProcessVisitFollowup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
    private function companyId(): int
    {
        return auth()->user()->company_id;
    }

    public function index(Request $request)
    {
        $companyId = $this->companyId();
        $query = Lead::forCompany($companyId)->with('stage', 'agent', 'property');

        // Filtros
        if ($request->filled('stage')) {
            $query->where('lead_stage_id', $request->stage);
        }
        if ($request->filled('agent')) {
            $query->where('agent_id', $request->agent);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('first_name', 'like', "%{$s}%")
                  ->orWhere('last_name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }
        if ($request->filled('interest_type')) {
            $query->where('interest_type', $request->interest_type);
        }
        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        $leads  = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        $stages = LeadStage::where('company_id', $companyId)->active()->get();
        $agents = Agent::where('company_id', $companyId)->where('active', true)->get();

        return view('leads.index', compact('leads', 'stages', 'agents'));
    }

    public function kanban()
    {
        $companyId = $this->companyId();
        $stages    = LeadStage::where('company_id', $companyId)->active()->get();
        $agents    = Agent::where('company_id', $companyId)->where('active', true)->get();

        $leadsByStage = [];
        foreach ($stages as $stage) {
            $leadsByStage[$stage->id] = Lead::where('company_id', $companyId)
                ->where('lead_stage_id', $stage->id)
                ->with('agent', 'property')
                ->orderByDesc('updated_at')
                ->get();
        }

        return view('leads.kanban', compact('stages', 'leadsByStage', 'agents'));
    }

    public function create()
    {
        $companyId  = $this->companyId();
        $stages     = LeadStage::where('company_id', $companyId)->active()->get();
        $agents     = Agent::where('company_id', $companyId)->where('active', true)->get();
        $properties = Property::where('company_id', $companyId)->where('status', 'available')->get();
        return view('leads.create', compact('stages', 'agents', 'properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'nullable|string|max:100',
            'email'         => 'nullable|email|max:150',
            'phone'         => 'nullable|string|max:30',
            'interest_type' => 'required|in:venta,alquiler',
            'property_type' => 'required',
            'source'        => 'nullable|string|max:100',
            'lead_stage_id' => 'required|exists:lead_stages,id',
        ]);

        $companyId = $this->companyId();

        $lead = Lead::create(array_merge($request->except('_token'), [
            'company_id'       => $companyId,
            'last_activity_at' => now(),
        ]));

        $lead->logActivity('system', "Lead creado.");

        // Trigger Flujo 1: dispatch con delay de 1 hora
        ProcessLeadNewAlert::dispatch($lead->id, $companyId)->delay(now()->addHour());

        return redirect()->route('leads.show', $lead)->with('success', 'Lead creado exitosamente.');
    }

    public function show(Lead $lead)
    {
        $this->authorizeCompany($lead);
        $lead->load('stage', 'agent', 'property', 'activities.user', 'tasks.assignedTo');
        $agents     = Agent::where('company_id', $this->companyId())->where('active', true)->get();
        $stages     = LeadStage::where('company_id', $this->companyId())->active()->get();
        $properties = Property::where('company_id', $this->companyId())->get();
        return view('leads.show', compact('lead', 'agents', 'stages', 'properties'));
    }

    public function edit(Lead $lead)
    {
        $this->authorizeCompany($lead);
        $lead->load('stage', 'agent', 'property');
        $stages     = LeadStage::where('company_id', $this->companyId())->active()->get();
        $agents     = Agent::where('company_id', $this->companyId())->where('active', true)->get();
        $properties = Property::where('company_id', $this->companyId())->get();
        return view('leads.edit', compact('lead', 'stages', 'agents', 'properties'));
    }

    public function update(Request $request, Lead $lead)
    {
        $this->authorizeCompany($lead);

        $oldStageId = $lead->lead_stage_id;

        $lead->update($request->except(['_token', '_method']));

        // Detectar cambio de etapa
        if ($oldStageId !== $lead->fresh()->lead_stage_id) {
            $oldStage = LeadStage::find($oldStageId);
            $newStage = $lead->fresh()->stage;

            $lead->logActivity('stage_change', "Etapa cambiada de '{$oldStage->name}' a '{$newStage->name}'.", auth()->id(), [
                'from_stage' => $oldStage->name,
                'to_stage'   => $newStage->name,
            ]);

            // Trigger Flujo 2: Si la nueva etapa es "visita_realizada"
            if ($newStage->slug === 'visita_realizada') {
                ProcessVisitFollowup::dispatch($lead->id, $lead->company_id)->delay(now()->addHours(24));
            }

            // Si es cerrado
            if ($newStage->is_closed) {
                $lead->update(['closed_at' => now()]);
            }
        }

        return redirect()->route('leads.show', $lead)->with('success', 'Lead actualizado.');
    }

    public function updateStage(Request $request, Lead $lead)
    {
        $this->authorizeCompany($lead);

        $request->validate(['stage_id' => 'required|exists:lead_stages,id']);

        $oldStage = $lead->stage;
        $newStage = LeadStage::find($request->stage_id);

        $lead->update(['lead_stage_id' => $newStage->id]);
        $lead->logActivity('stage_change', "Etapa cambiada de '{$oldStage->name}' a '{$newStage->name}'.", auth()->id(), [
            'from_stage' => $oldStage->name,
            'to_stage'   => $newStage->name,
        ]);

        if ($newStage->slug === 'visita_realizada') {
            ProcessVisitFollowup::dispatch($lead->id, $lead->company_id)->delay(now()->addHours(24));
        }

        if ($newStage->is_closed) {
            $lead->update(['closed_at' => now()]);
        }

        return response()->json(['success' => true, 'stage' => $newStage]);
    }

    public function addNote(Request $request, Lead $lead)
    {
        $this->authorizeCompany($lead);
        $request->validate(['note' => 'required|string|max:2000']);
        $lead->logActivity('note', $request->note, auth()->id());
        return back()->with('success', 'Nota añadida.');
    }

    public function destroy(Lead $lead)
    {
        $this->authorizeCompany($lead);
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead eliminado.');
    }

    private function authorizeCompany(Lead $lead): void
    {
        abort_if($lead->company_id !== $this->companyId(), 403);
    }
}
