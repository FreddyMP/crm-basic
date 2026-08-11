<?php

namespace App\Http\Controllers;

use App\Models\AutomationFlow;
use App\Models\AutomationLog;
use Illuminate\Http\Request;

class AutomationController extends Controller
{
    private function companyId(): int
    {
        return auth()->user()->company_id;
    }

    public function index()
    {
        $flows = AutomationFlow::where('company_id', $this->companyId())->get();
        return view('automations.index', compact('flows'));
    }

    public function show(AutomationFlow $automation)
    {
        abort_if($automation->company_id !== $this->companyId(), 403);
        
        $logs = AutomationLog::where('automation_flow_id', $automation->id)
            ->with('lead')
            ->orderByDesc('created_at')
            ->paginate(15);
            
        return view('automations.show', compact('automation', 'logs'));
    }

    public function toggle(AutomationFlow $automation)
    {
        abort_if($automation->company_id !== $this->companyId(), 403);
        
        $automation->update(['active' => !$automation->active]);
        
        return back()->with('success', 'Estado de la automatización actualizado.');
    }
}
