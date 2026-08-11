<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    private function companyId(): int
    {
        return auth()->user()->company_id;
    }

    public function index()
    {
        $agents = Agent::where('company_id', $this->companyId())
            ->withCount('leads')
            ->with('user')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('agents.index', compact('agents'));
    }

    public function create()
    {
        $users = User::where('company_id', $this->companyId())
            ->whereDoesntHave('agent')
            ->get();
        return view('agents.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:100',
            'email'           => 'nullable|email|max:150',
            'phone'           => 'nullable|string|max:30',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        Agent::create(array_merge($request->except('_token'), [
            'company_id' => $this->companyId(),
            'active'     => true,
        ]));

        return redirect()->route('agents.index')->with('success', 'Agente creado exitosamente.');
    }

    public function show(Agent $agent)
    {
        abort_if($agent->company_id !== $this->companyId(), 403);

        $agent->load('leads.stage', 'user');

        $stats = [
            'total_leads'  => $agent->leads()->count(),
            'open_leads'   => $agent->leads()->open()->count(),
            'won_leads'    => $agent->leads()->whereHas('stage', fn($q) => $q->where('is_won', true))->count(),
            'lost_leads'   => $agent->leads()->whereHas('stage', fn($q) => $q->where('slug', 'cerrado_perdido'))->count(),
        ];

        $stats['conversion_rate'] = $stats['total_leads'] > 0
            ? round(($stats['won_leads'] / $stats['total_leads']) * 100, 1) : 0;

        $recentLeads = $agent->leads()->with('stage')->orderByDesc('updated_at')->take(10)->get();

        return view('agents.show', compact('agent', 'stats', 'recentLeads'));
    }

    public function edit(Agent $agent)
    {
        abort_if($agent->company_id !== $this->companyId(), 403);
        $users = User::where('company_id', $this->companyId())->get();
        return view('agents.edit', compact('agent', 'users'));
    }

    public function update(Request $request, Agent $agent)
    {
        abort_if($agent->company_id !== $this->companyId(), 403);

        $request->validate([
            'name'            => 'required|string|max:100',
            'email'           => 'nullable|email|max:150',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        $agent->update($request->except(['_token', '_method']));

        return redirect()->route('agents.show', $agent)->with('success', 'Agente actualizado.');
    }

    public function destroy(Agent $agent)
    {
        abort_if($agent->company_id !== $this->companyId(), 403);
        $agent->delete();
        return redirect()->route('agents.index')->with('success', 'Agente eliminado.');
    }

    public function toggleActive(Agent $agent)
    {
        abort_if($agent->company_id !== $this->companyId(), 403);
        $agent->update(['active' => !$agent->active]);
        return back()->with('success', 'Estado del agente actualizado.');
    }
}
