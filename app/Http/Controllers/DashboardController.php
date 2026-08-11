<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Task;
use App\Models\Agent;
use App\Models\Property;
use App\Models\LeadStage;
use App\Models\LeadActivity;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->company_id;

        // KPIs principales
        $totalLeads       = Lead::forCompany($companyId)->count();
        $leadsThisMonth   = Lead::forCompany($companyId)->whereMonth('created_at', now()->month)->count();
        $leadsNewStage    = Lead::forCompany($companyId)->whereHas('stage', fn($q) => $q->where('slug', 'nuevo_lead'))->count();
        $leadsNegotiating = Lead::forCompany($companyId)->whereHas('stage', fn($q) => $q->where('slug', 'negociando'))->count();
        $leadsWon         = Lead::forCompany($companyId)->whereHas('stage', fn($q) => $q->where('is_won', true))->count();
        $leadsLost        = Lead::forCompany($companyId)->whereHas('stage', fn($q) => $q->where('slug', 'cerrado_perdido'))->count();
        $leadsOpen        = Lead::forCompany($companyId)->open()->count();
        $coldLeads        = Lead::forCompany($companyId)->cold(15)->count();

        // Tareas pendientes del usuario o del día
        $myTasks = Task::where('assigned_to', auth()->id())
            ->pending()
            ->with('lead')
            ->orderBy('due_date')
            ->take(10)
            ->get();

        $overdueTasksCount = Task::where('company_id', $companyId)->overdue()->count();

        // Pipeline por etapas
        $stages = LeadStage::where('company_id', $companyId)
            ->active()
            ->withCount(['leads' => fn($q) => $q->where('company_id', $companyId)])
            ->get();

        // Leads por agente (top 5)
        $leadsByAgent = Agent::where('company_id', $companyId)
            ->withCount(['leads' => fn($q) => $q->where('company_id', $companyId)])
            ->orderByDesc('leads_count')
            ->take(5)
            ->get();

        // Leads por tipo de propiedad
        $leadsByPropertyType = Lead::forCompany($companyId)
            ->selectRaw('property_type, count(*) as total')
            ->groupBy('property_type')
            ->pluck('total', 'property_type');

        // Leads por mes (últimos 6 meses)
        $leadsPerMonth = Lead::forCompany($companyId)
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, count(*) as total')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        // Actividad reciente
        $recentActivity = LeadActivity::whereHas('lead', fn($q) => $q->forCompany($companyId))
            ->with('lead', 'user')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Leads recientes
        $recentLeads = Lead::forCompany($companyId)
            ->with('stage', 'agent')
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        // Tasa de conversión
        $conversionRate = $totalLeads > 0 ? round(($leadsWon / $totalLeads) * 100, 1) : 0;

        return view('dashboard', compact(
            'totalLeads', 'leadsThisMonth', 'leadsNewStage', 'leadsNegotiating',
            'leadsWon', 'leadsLost', 'leadsOpen', 'coldLeads',
            'myTasks', 'overdueTasksCount', 'stages', 'leadsByAgent',
            'leadsByPropertyType', 'leadsPerMonth', 'recentActivity',
            'recentLeads', 'conversionRate'
        ));
    }
}
